<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RekapKonter;
use Illuminate\Http\Request;

class RekapKonterController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', now('Asia/Jakarta')->format('Y-m'));
        $sumber = $request->input('sumber');

        $query = RekapKonter::orderByDesc('tanggal')->orderByDesc('id');

        if ($bulan && preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            [$tahun, $bln] = explode('-', $bulan);
            $query->whereYear('tanggal', $tahun)->whereMonth('tanggal', $bln);
        }

        if ($sumber && in_array($sumber, array_keys(RekapKonter::SUMBER_OPTIONS))) {
            $query->where('sumber', $sumber);
        }

        $rekaps = $query->get();

        // Statistik bulan terpilih
        $bulanQuery = RekapKonter::query();
        if ($bulan && preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            [$tahun, $bln] = explode('-', $bulan);
            $bulanQuery->whereYear('tanggal', $tahun)->whereMonth('tanggal', $bln);
        }
        $allBulan = $bulanQuery->get();

        $totalLabaBulan = (int) $allBulan->sum('total_laba_admin');
        $labaSagara = (int) $allBulan->where('sumber', 'sagara_mobile')->sum('total_laba_admin');
        $labaEdc = (int) $allBulan->where('sumber', 'edc')->sum('total_laba_admin');

        // Saldo akhir terbaru masing-masing mesin/aplikasi
        $saldoSagaraTerakhir = RekapKonter::where('sumber', 'sagara_mobile')
            ->whereNotNull('saldo_akhir')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->first();

        $saldoEdcTerakhir = RekapKonter::where('sumber', 'edc')
            ->whereNotNull('saldo_akhir')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->first();

        return view('admin.rekap-konter.index', compact(
            'rekaps',
            'bulan',
            'sumber',
            'totalLabaBulan',
            'labaSagara',
            'labaEdc',
            'saldoSagaraTerakhir',
            'saldoEdcTerakhir'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal'          => 'required|date',
            'sumber'           => 'required|in:sagara_mobile,edc,lainnya',
            'total_laba_admin' => 'required|integer|min:0',
            'metode_terima'    => 'required|in:cash,transfer',
            'jumlah_transaksi' => 'nullable|integer|min:0',
            'saldo_akhir'      => 'nullable|integer|min:0',
            'catatan'          => 'nullable|string|max:500',
        ]);

        RekapKonter::create($validated);

        $sumberLabel = RekapKonter::SUMBER_OPTIONS[$validated['sumber']] ?? 'Konter';

        return redirect()
            ->route('admin.rekap_konter.index')
            ->with('success', "Rekap harian {$sumberLabel} berhasil disimpan (Laba/Admin Rp " . number_format($validated['total_laba_admin'], 0, ',', '.') . ').');
    }

    public function destroy(RekapKonter $rekap)
    {
        $rekap->delete();

        return back()->with('success', 'Data rekap konter berhasil dihapus.');
    }
}
