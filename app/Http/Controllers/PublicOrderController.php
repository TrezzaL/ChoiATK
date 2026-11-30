<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use App\Notifications\OrderBaruNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicOrderController extends Controller
{
    public function store(Request $request)
    {
        $setting = StoreSetting::current();

        if (!$setting->is_toko_buka) {
            return response()->json([
                'success' => false,
                'message' => $setting->pesan_tutup ?: 'Mohon maaf, toko sedang tutup sementara.',
            ], 422);
        }

        $validated = $request->validate([
            'nama_pembeli'       => 'required|string|max:100',
            'no_hp_pembeli'      => 'required|string|max:30',
            'tipe_penyerahan'    => 'required|in:ambil,antar',
            'area_perumahan'     => 'required_if:tipe_penyerahan,antar|nullable|string|max:100',
            'alamat_antar'       => 'required_if:tipe_penyerahan,antar|nullable|string|max:255',
            'metode_bayar'       => 'required|in:cash,transfer',
            'catatan'            => 'nullable|string|max:500',
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1|max:999',
        ], [
            'nama_pembeli.required'      => 'Nama pemesan wajib diisi.',
            'no_hp_pembeli.required'     => 'Nomor WhatsApp wajib diisi.',
            'area_perumahan.required_if' => 'Pilih area perumahan untuk layanan antar.',
            'alamat_antar.required_if'   => 'Isi Blok / Nomor Rumah untuk layanan antar.',
        ]);

        if ($validated['tipe_penyerahan'] === 'antar' && !$setting->is_antar_aktif) {
            return response()->json([
                'success' => false,
                'message' => $setting->pesan_antar_nonaktif ?: 'Layanan antar sedang dinonaktifkan sementara. Silakan pilih Ambil di Toko.',
            ], 422);
        }

        try {
            $result = DB::transaction(function () use ($validated, $setting) {
                $resolvedItems = [];
                $grandTotal = 0;

                foreach ($validated['items'] as $row) {
                    $product = Product::where('is_aktif', true)->lockForUpdate()->find($row['product_id']);
                    if (!$product) {
                        throw new \RuntimeException('Salah satu produk tidak tersedia lagi.');
                    }

                    $qty = (int) $row['quantity'];
                    if (!$product->isLayananKonter() && $product->stok < $qty) {
                        throw new \RuntimeException("Stok {$product->nama} tidak mencukupi (tersisa {$product->stok} {$product->satuan}).");
                    }

                    $subtotal = $product->harga * $qty;
                    $grandTotal += $subtotal;

                    $resolvedItems[] = [
                        'product'  => $product,
                        'qty'      => $qty,
                        'subtotal' => $subtotal,
                    ];
                }

                if ($validated['tipe_penyerahan'] === 'antar' && $grandTotal < $setting->min_belanja_antar) {
                    throw new \RuntimeException(
                        'Minimal belanja untuk layanan antar adalah ' . $setting->minBelanjaFormatted() .
                        '. Total belanjaan Anda baru Rp ' . number_format($grandTotal, 0, ',', '.') . '.'
                    );
                }

                $kodeTransaksi = Order::generateKodeTransaksi();
                $orderPertama = null;

                $catatanRingkas = $validated['tipe_penyerahan'] === 'antar'
                    ? '[ORDER WA - ANTAR] ' . $validated['area_perumahan'] . ' — ' . $validated['alamat_antar'] . ($validated['catatan'] ? ' | Catatan: ' . $validated['catatan'] : '')
                    : '[ORDER WA - AMBIL DI TOKO]' . ($validated['catatan'] ? ' ' . $validated['catatan'] : '');

                foreach ($resolvedItems as $item) {
                    /** @var Product $product */
                    $product = $item['product'];

                    $order = Order::create([
                        'kode_transaksi'     => $kodeTransaksi,
                        'sumber_order'       => 'wa_publik',
                        'user_id'            => auth()->id(),
                        'nama_pembeli'       => $validated['nama_pembeli'],
                        'no_hp_pembeli'      => $validated['no_hp_pembeli'],
                        'product_id'         => $product->id,
                        'jumlah'             => $item['qty'],
                        'total_harga'        => $item['subtotal'],
                        'harga_modal_satuan' => (int) ($product->harga_modal ?? 0),
                        'status'             => 'menunggu konfirmasi',
                        'catatan'            => $catatanRingkas,
                        'metode_bayar'       => $validated['metode_bayar'],
                        'tipe_penyerahan'    => $validated['tipe_penyerahan'],
                        'area_perumahan'     => $validated['tipe_penyerahan'] === 'antar' ? $validated['area_perumahan'] : null,
                        'alamat_antar'       => $validated['tipe_penyerahan'] === 'antar' ? $validated['alamat_antar'] : null,
                    ]);

                    if (!$orderPertama) {
                        $orderPertama = $order;
                    }

                    if (!$product->isLayananKonter()) {
                        $product->decrement('stok', $item['qty']);
                    }
                }

                if ($orderPertama) {
                    $admin = User::where('role', 'admin')->first();
                    if ($admin) {
                        $admin->notify(new OrderBaruNotification($orderPertama));
                    }
                }

                return [
                    'kode_transaksi' => $kodeTransaksi,
                    'items'          => $resolvedItems,
                    'grand_total'    => $grandTotal,
                ];
            });
        } catch (\RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        // Susun pesan WhatsApp rapi
        $lines = [
            "Halo *{$setting->nama_toko}*, saya mau pesan:",
            "Kode Pesanan: *{$result['kode_transaksi']}*",
            '',
        ];

        foreach ($result['items'] as $idx => $item) {
            $no = $idx + 1;
            $satuan = $item['product']->satuan ?? 'pcs';
            $sub = number_format($item['subtotal'], 0, ',', '.');
            $lines[] = "{$no}. {$item['product']->nama} ({$item['qty']} {$satuan}) — Rp {$sub}";
        }

        $totalFmt = number_format($result['grand_total'], 0, ',', '.');
        $lines[] = '';
        $lines[] = "*Total: Rp {$totalFmt}*";
        $lines[] = "Nama: {$validated['nama_pembeli']}";
        $lines[] = "No. WA: {$validated['no_hp_pembeli']}";

        if ($validated['tipe_penyerahan'] === 'antar') {
            $statusAntar = $setting->statusAntarSaatIni();
            $lines[] = "Pengiriman: *Antar ke Rumah* ({$validated['area_perumahan']}, {$validated['alamat_antar']})";
            $lines[] = "Info Jadwal: {$statusAntar['badge']}";
        } else {
            $lines[] = 'Pengiriman: *Ambil Sendiri di Toko*';
        }

        $bayarLabel = $validated['metode_bayar'] === 'transfer' ? 'Transfer' : 'Cash / Tunai';
        $lines[] = "Pembayaran: *{$bayarLabel}*";

        if (!empty($validated['catatan'])) {
            $lines[] = "Catatan: {$validated['catatan']}";
        }

        $waNumber = $setting->whatsappClean() ?: '6281213192110';
        $whatsappUrl = 'https://wa.me/' . $waNumber . '?text=' . urlencode(implode("\n", $lines));

        return response()->json([
            'success'        => true,
            'kode_transaksi' => $result['kode_transaksi'],
            'whatsapp_url'   => $whatsappUrl,
            'message'        => 'Pesanan berhasil dicatat ke sistem toko! Mengarahkan ke WhatsApp...',
        ]);
    }
}
