<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kasbon;
use App\Models\Order;
use App\Models\TitipKerupuk;
use Illuminate\Http\Request;

class HutangController extends Controller
{
    public function index()
    {
        // 1. Bon Belanja Toko (Orders dengan metode_bayar = hutang & status = selesai)
        $rawHutang = Order::where('metode_bayar', 'hutang')
            ->where('status', 'selesai')
            ->with('user', 'product')
            ->orderByDesc('updated_at')
            ->get();

        $daftarHutang = $rawHutang->groupBy(fn ($item) => $item->groupKey());
        $totalHutangOrder = (int) $rawHutang->sum('total_harga');

        // 2. Kasbon Cepat / Non-Produk Fisik (Pulsa, Token, Transfer EDC, dll.)
        $daftarKasbon = Kasbon::where('status', 'belum_lunas')
            ->latest()
            ->get();
        $totalKasbon = (int) $daftarKasbon->sum('nominal');

        // 3. Piutang Warung Titip Kerupuk (belum lunas)
        $daftarPiutangWarung = TitipKerupuk::where('status_bayar', 'belum_lunas')
            ->with('warungMitra')
            ->orderByDesc('tanggal_kunjungan')
            ->get();
        $totalPiutangWarung = (int) $daftarPiutangWarung->sum('total_tagihan');

        // Total Gabungan Seluruh Piutang Rizal Cell
        $grandTotalHutang = $totalHutangOrder + $totalKasbon + $totalPiutangWarung;

        return view('admin.hutang.index', compact(
            'daftarHutang',
            'daftarKasbon',
            'daftarPiutangWarung',
            'totalHutangOrder',
            'totalKasbon',
            'totalPiutangWarung',
            'grandTotalHutang'
        ));
    }

    // Lunaskan bon belanja toko (cash / transfer)
    public function lunaskan(Request $request, Order $order)
    {
        $metodePelunasan = in_array($request->input('metode_pelunasan'), ['cash', 'transfer'])
            ? $request->input('metode_pelunasan')
            : 'cash';

        $group = $order->groupedItems()->where('metode_bayar', 'hutang');

        foreach ($group as $item) {
            $item->update([
                'metode_bayar' => $metodePelunasan,
            ]);
        }

        return back()->with('success', 'Tagihan bon belanja milik ' . $order->namaPembeli() . ' berhasil dilunaskan (' . strtoupper($metodePelunasan) . ')!');
    }

    // Catat kasbon cepat baru (Konter Pulsa/Token/EDC atau manual lainnya)
    public function storeKasbon(Request $request)
    {
        $validated = $request->validate([
            'nama_orang' => 'required|string|max:100',
            'no_wa'      => 'nullable|string|max:30',
            'divisi'     => 'required|in:konter,atk,kerupuk,lainnya',
            'keterangan' => 'required|string|max:255',
            'nominal'    => 'required|integer|min:1',
        ]);

        Kasbon::create($validated + ['status' => 'belum_lunas']);

        return redirect()
            ->route('admin.hutang.index')
            ->with('success', 'Kasbon atas nama "' . $validated['nama_orang'] . '" (Rp ' . number_format($validated['nominal'], 0, ',', '.') . ') berhasil dicatat!');
    }

    // Lunaskan kasbon cepat (cash / transfer)
    public function lunaskanKasbon(Request $request, Kasbon $kasbon)
    {
        $metode = in_array($request->input('metode_pelunasan'), ['cash', 'transfer'])
            ? $request->input('metode_pelunasan')
            : 'cash';

        $kasbon->update([
            'status'           => 'lunas',
            'metode_pelunasan' => $metode,
            'tanggal_lunas'    => now(),
        ]);

        return back()->with('success', 'Kasbon milik ' . $kasbon->nama_orang . ' berhasil dilunaskan (' . strtoupper($metode) . ')!');
    }

    public function destroyKasbon(Kasbon $kasbon)
    {
        $nama = $kasbon->nama_orang;
        $kasbon->delete();

        return back()->with('success', 'Catatan kasbon milik ' . $nama . ' dihapus.');
    }
}
