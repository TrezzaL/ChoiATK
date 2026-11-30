<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Notifications\OrderNotification;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'semua');

        // Hitung jumlah grup pesanan aktif yang perlu diantar (untuk badge tab)
        $perluDiantarRaw = Order::where('tipe_penyerahan', 'antar')
            ->whereIn('status', ['menunggu konfirmasi', 'diproses'])
            ->with('user', 'product')
            ->orderBy('area_perumahan')
            ->orderBy('alamat_antar')
            ->latest()
            ->get();

        $perluDiantarGroups = $perluDiantarRaw->groupBy(fn ($item) => $item->groupKey());
        $jumlahPerluDiantar = $perluDiantarGroups->count();

        if ($tab === 'perlu_diantar') {
            $antrianPerArea = $perluDiantarGroups->groupBy(function ($group) {
                $first = $group->first();
                return $first->area_perumahan ?: 'Area Belum Ditentukan';
            });

            return view('admin.orders.index', [
                'orders'             => collect(),
                'tab'                => $tab,
                'jumlahPerluDiantar' => $jumlahPerluDiantar,
                'antrianPerArea'     => $antrianPerArea,
            ]);
        }

        $query = Order::with('user', 'product.category');

        if ($tab === 'wa_publik') {
            $query->where('sumber_order', 'wa_publik');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('metode_bayar')) {
            $query->where('metode_bayar', $request->metode_bayar);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $cleanSearch = str_replace('#', '', $search);

                $q->where('id', 'LIKE', "%{$cleanSearch}%")
                    ->orWhere('kode_transaksi', 'LIKE', "%{$search}%")
                    ->orWhere('nama_pembeli', 'LIKE', "%{$search}%")
                    ->orWhere('area_perumahan', 'LIKE', "%{$search}%")
                    ->orWhere('alamat_antar', 'LIKE', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'LIKE', "%{$search}%");
                    });
            });
        }

        $orders = $query
            ->latest()
            ->get()
            ->groupBy(fn ($item) => $item->created_at->format('Y-m-d'));

        return view('admin.orders.index', [
            'orders'             => $orders,
            'tab'                => $tab,
            'jumlahPerluDiantar' => $jumlahPerluDiantar,
            'antrianPerArea'     => collect(),
        ]);
    }

    public function show(Order $order)
    {
        $groupedOrders = $order->groupedItems();
        $grandTotalGroup = $groupedOrders->sum('total_harga');

        return view('admin.orders.show', compact('order', 'groupedOrders', 'grandTotalGroup'));
    }

    public function confirm(Order $order)
    {
        if ($order->status !== 'menunggu konfirmasi') {
            return back()->with('error', 'Pesanan ini sudah diproses sebelumnya.');
        }

        $group = $order->groupedItems();
        foreach ($group as $item) {
            $item->update(['status' => 'diproses']);
        }

        if ($order->user) {
            $pesanNotif = ($order->tipe_penyerahan === 'antar')
                ? 'SEDANG DIANTAR ke alamatmu! 🚚'
                : 'SIAP DIAMBIL di konter toko! 🛍️';

            $order->user->notify(new OrderNotification([
                'pesan' => 'Pesanan #' . $order->id . ' (' . $order->product->nama . ') telah disetujui dan ' . $pesanNotif,
                'url'   => route('pelanggan.order.show', $order->id),
            ]));
        }

        return back()->with('success', 'Pesanan berhasil disetujui dan sedang diproses!');
    }

    public function complete(Order $order)
    {
        $group = $order->groupedItems();
        foreach ($group as $item) {
            $item->update(['status' => 'selesai']);
        }

        if ($order->user) {
            $order->user->notify(new OrderNotification([
                'pesan' => 'Hore! Pesanan #' . $order->id . ' (' . $order->product->nama . ') telah SELESAI. Terima kasih!',
                'url'   => route('pelanggan.order.show', $order->id),
            ]));
        }

        return back()->with('success', 'Pesanan berhasil diselesaikan!');
    }

    public function reject(Request $request, Order $order)
    {
        if ($order->status !== 'menunggu konfirmasi') {
            return back()->with('error', 'Pesanan ini sudah diproses sebelumnya.');
        }

        $request->validate([
            'alasan_tolak' => 'required|string|max:255',
        ]);

        $group = $order->groupedItems();
        foreach ($group as $item) {
            if ($item->product && !$item->product->isLayananKonter()) {
                $item->product->increment('stok', $item->jumlah);
            }
            $item->update([
                'status'       => 'ditolak',
                'alasan_tolak' => $request->alasan_tolak,
            ]);
        }

        return back()->with('success', 'Pesanan telah ditolak dan stok dikembalikan.');
    }

    public function createManual()
    {
        $products = Product::with('category')
            ->where('is_aktif', true)
            ->where(function ($q) {
                $q->where('tipe_produk', 'layanan_konter')
                    ->orWhere('stok', '>', 0);
            })
            ->orderBy('nama', 'asc')
            ->get();

        $areaList = StoreSetting::current()->areaAntarList();

        return view('admin.orders.create_manual', compact('products', 'areaList'));
    }

    public function storeManual(Request $request)
    {
        $request->validate([
            'product_id'      => 'required|exists:products,id',
            'jumlah'          => 'required|integer|min:1',
            'nama_pembeli'    => 'required|string|max:100',
            'no_hp_pembeli'   => 'nullable|string|max:30',
            'metode_bayar'    => 'required|in:cash,transfer,hutang',
            'tipe_penyerahan' => 'required|in:ambil,antar',
            'area_perumahan'  => 'required_if:tipe_penyerahan,antar|nullable|string|max:100',
            'alamat_antar'    => 'required_if:tipe_penyerahan,antar|nullable|string|max:255',
            'status_awal'     => 'nullable|in:diproses,selesai',
            'catatan'         => 'nullable|string|max:500',
        ], [
            'product_id.required'        => 'Produk wajib dipilih.',
            'nama_pembeli.required'      => 'Nama pembeli wajib diisi.',
            'area_perumahan.required_if' => 'Pilih area perumahan jika barang perlu diantar.',
            'alamat_antar.required_if'   => 'Isi Blok / Nomor Rumah jika barang perlu diantar.',
        ]);

        $product = Product::findOrFail($request->product_id);

        if (!$product->isLayananKonter() && $product->stok < $request->jumlah) {
            return back()
                ->withInput()
                ->with('error', 'Stok tidak mencukupi! Sisa stok "' . $product->nama . '" saat ini: ' . $product->stok . ' ' . ($product->satuan ?? 'pcs') . '.');
        }

        $totalHarga = $product->harga * $request->jumlah;
        $statusFinal = $request->tipe_penyerahan === 'antar'
            ? ($request->input('status_awal', 'diproses'))
            : 'selesai';

        $prefixPenyerahan = $request->tipe_penyerahan === 'antar'
            ? '[OFFLINE - DIANTAR] ' . $request->area_perumahan . ' — ' . $request->alamat_antar
            : '[OFFLINE - DI KONTER]';
        $catatanFinal = trim($prefixPenyerahan . ' | Pembeli: ' . $request->nama_pembeli . ($request->catatan ? ' | ' . $request->catatan : ''));

        Order::create([
            'kode_transaksi'     => Order::generateKodeTransaksi(),
            'sumber_order'       => 'kasir_offline',
            'user_id'            => auth()->id(),
            'nama_pembeli'       => $request->nama_pembeli,
            'no_hp_pembeli'      => $request->no_hp_pembeli,
            'product_id'         => $request->product_id,
            'jumlah'             => $request->jumlah,
            'total_harga'        => $totalHarga,
            'harga_modal_satuan' => (int) ($product->harga_modal ?? 0),
            'status'             => $statusFinal,
            'catatan'            => $catatanFinal,
            'metode_bayar'       => $request->metode_bayar,
            'tipe_penyerahan'    => $request->tipe_penyerahan,
            'area_perumahan'     => $request->tipe_penyerahan === 'antar' ? $request->area_perumahan : null,
            'alamat_antar'       => $request->tipe_penyerahan === 'antar' ? $request->alamat_antar : null,
        ]);

        if (!$product->isLayananKonter()) {
            $product->decrement('stok', $request->jumlah);
        }

        $redirectParams = $statusFinal === 'diproses' ? ['tab' => 'perlu_diantar'] : [];

        return redirect()->route('admin.order.index', $redirectParams)
            ->with('success', 'Transaksi "' . $request->nama_pembeli . '" — ' . $product->nama . ' (' . $request->jumlah . ' ' . ($product->satuan ?? 'pcs') . ') berhasil dicatat!');
    }
}
