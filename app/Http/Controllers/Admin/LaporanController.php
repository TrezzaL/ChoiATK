<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kasbon;
use App\Models\Order;
use App\Models\Product;
use App\Models\RekapKonter;
use App\Models\StoreSetting;
use App\Models\TitipKerupuk;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Bangun seluruh data laporan keuangan gabungan & statistik produk
     * berdasarkan rentang tanggal yang dipilih.
     */
    private function buildReportData(Request $request): array
    {
        $preset = $request->input('preset', '30_hari');
        $now = Carbon::now('Asia/Jakarta');

        if ($request->filled('dari') && $request->filled('sampai')) {
            $preset = 'custom';
            $start = Carbon::parse($request->input('dari'), 'Asia/Jakarta')->startOfDay();
            $end   = Carbon::parse($request->input('sampai'), 'Asia/Jakarta')->endOfDay();
        } else {
            switch ($preset) {
                case 'hari_ini':
                    $start = $now->copy()->startOfDay();
                    $end   = $now->copy()->endOfDay();
                    break;
                case '7_hari':
                    $start = $now->copy()->subDays(6)->startOfDay();
                    $end   = $now->copy()->endOfDay();
                    break;
                case 'bulan_ini':
                    $start = $now->copy()->startOfMonth()->startOfDay();
                    $end   = $now->copy()->endOfDay();
                    break;
                default:
                    $preset = '30_hari';
                    $start = $now->copy()->subDays(29)->startOfDay();
                    $end   = $now->copy()->endOfDay();
                    break;
            }
        }

        $dariStr = $start->toDateString();
        $sampaiStr = $end->toDateString();
        $periodeLabel = $start->format('d M Y') . ' – ' . $end->format('d M Y');

        // ── 1. Data Order Toko dalam Rentang Tanggal ─────────────────────────
        $allOrdersRange = Order::with('product.category')
            ->whereBetween('created_at', [$start, $end])
            ->get();

        $ordersSelesai = $allOrdersRange->where('status', 'selesai');

        $totalOrderSelesai = $ordersSelesai->groupBy(fn (Order $o) => $o->groupKey())->count();
        $totalOrderPending = $allOrdersRange->where('status', 'menunggu konfirmasi')->groupBy(fn (Order $o) => $o->groupKey())->count();
        $totalOrderDitolak = $allOrdersRange->where('status', 'ditolak')->groupBy(fn (Order $o) => $o->groupKey())->count();

        // Hitung Omzet, Modal & Laba Order Toko per Divisi
        $calcOrderDivisi = function (string $divisi) use ($ordersSelesai): array {
            $rows = $ordersSelesai->filter(fn (Order $o) => ($o->product?->category?->divisi ?? 'atk') === $divisi);
            $omzet = (int) $rows->sum('total_harga');
            $modal = (int) $rows->sum(function (Order $o) {
                $modalSatuan = (int) ($o->harga_modal_satuan > 0 ? $o->harga_modal_satuan : ($o->product->harga_modal ?? 0));
                return $modalSatuan * (int) $o->jumlah;
            });

            return [
                'omzet' => $omzet,
                'modal' => $modal,
                'laba'  => $omzet - $modal,
                'qty'   => (int) $rows->sum('jumlah'),
            ];
        };

        $divisiAtk          = $calcOrderDivisi('atk');
        $divisiKerupukEcer  = $calcOrderDivisi('kerupuk');
        $divisiKonterProduk = $calcOrderDivisi('konter');

        // ── 2. Data Titip Warung Kerupuk (Batujajar - Cimahi) ────────────────
        $titipRange = TitipKerupuk::whereBetween('tanggal_kunjungan', [$dariStr, $sampaiStr])->get();
        $titipOmzet = (int) $titipRange->sum('total_tagihan');
        $titipModal = (int) $titipRange->sum(fn (TitipKerupuk $t) => $t->totalModal());
        $divisiKerupukTitip = [
            'omzet' => $titipOmzet,
            'modal' => $titipModal,
            'laba'  => $titipOmzet - $titipModal,
            'qty'   => (int) $titipRange->sum('jumlah_laku'),
        ];

        // ── 3. Data Rekap Harian Konter (Sagara Mobile & EDC) ────────────────
        $rekapKonterRange = RekapKonter::whereBetween('tanggal', [$dariStr, $sampaiStr])->get();
        $labaSagara = (int) $rekapKonterRange->where('sumber', 'sagara_mobile')->sum('total_laba_admin');
        $labaEdc    = (int) $rekapKonterRange->where('sumber', 'edc')->sum('total_laba_admin');
        $labaKonterLain = (int) $rekapKonterRange->where('sumber', 'lainnya')->sum('total_laba_admin');
        $totalLabaRekapKonter = $labaSagara + $labaEdc + $labaKonterLain;

        // Gabungkan Konter (Voucher Fisik Toko + Rekap Laba Sagara/EDC)
        $divisiKonterTotal = [
            'omzet'        => $divisiKonterProduk['omzet'] + $totalLabaRekapKonter,
            'modal'        => $divisiKonterProduk['modal'],
            'laba'         => $divisiKonterProduk['laba'] + $totalLabaRekapKonter,
            'laba_sagara'  => $labaSagara,
            'laba_edc'     => $labaEdc,
            'omzet_produk' => $divisiKonterProduk['omzet'],
        ];

        // ── 4. Total Keuangan Gabungan Semua Divisi ──────────────────────────
        $totalPendapatan = $divisiAtk['omzet']
            + $divisiKerupukEcer['omzet']
            + $divisiKerupukTitip['omzet']
            + $divisiKonterTotal['omzet'];

        $totalModal = $divisiAtk['modal']
            + $divisiKerupukEcer['modal']
            + $divisiKerupukTitip['modal']
            + $divisiKonterTotal['modal'];

        $totalLabaBersih = $totalPendapatan - $totalModal;

        // ── 5. Arus Uang: Cash (Laci) vs Transfer (Rekening) vs Piutang Aktif ─
        $kasbonLunasRange = Kasbon::where('status', 'lunas')
            ->whereBetween('tanggal_lunas', [$start, $end])
            ->get();

        $totalCash = (int) $ordersSelesai->where('metode_bayar', 'cash')->sum('total_harga')
            + (int) $titipRange->where('status_bayar', 'lunas')->where('metode_bayar', 'cash')->sum('total_tagihan')
            + (int) $rekapKonterRange->where('metode_terima', 'cash')->sum('total_laba_admin')
            + (int) $kasbonLunasRange->where('metode_pelunasan', 'cash')->sum('nominal');

        $totalTransfer = (int) $ordersSelesai->where('metode_bayar', 'transfer')->sum('total_harga')
            + (int) $titipRange->where('status_bayar', 'lunas')->where('metode_bayar', 'transfer')->sum('total_tagihan')
            + (int) $rekapKonterRange->where('metode_terima', 'transfer')->sum('total_laba_admin')
            + (int) $kasbonLunasRange->where('metode_pelunasan', 'transfer')->sum('nominal');

        // Total piutang aktif saat ini (keseluruhan yang belum dibayar)
        $piutangOrder  = (int) Order::where('status', 'selesai')->where('metode_bayar', 'hutang')->sum('total_harga');
        $piutangWarung = (int) TitipKerupuk::where('status_bayar', 'belum_lunas')->sum('total_tagihan');
        $piutangKasbon = (int) Kasbon::where('status', 'belum_lunas')->sum('nominal');
        $totalPiutangAktif = $piutangOrder + $piutangWarung + $piutangKasbon;

        // ── 6. Performa Produk Toko (Terlaris, Kurang Laku, Belum Diorder) ───
        $terlaris = Product::with('category')
            ->select('products.*')
            ->leftJoin('orders', function ($join) use ($start, $end) {
                $join->on('orders.product_id', '=', 'products.id')
                    ->where('orders.status', '=', 'selesai')
                    ->whereBetween('orders.created_at', [$start, $end]);
            })
            ->selectRaw('COALESCE(SUM(orders.jumlah), 0) as total_terjual')
            ->selectRaw('COUNT(orders.id) as orders_count')
            ->groupBy('products.id')
            ->orderByDesc('total_terjual')
            ->take(10)
            ->get();

        $jarangDibeli = Product::with('category')
            ->select('products.*')
            ->join('orders', function ($join) use ($start, $end) {
                $join->on('orders.product_id', '=', 'products.id')
                    ->where('orders.status', '=', 'selesai')
                    ->whereBetween('orders.created_at', [$start, $end]);
            })
            ->selectRaw('COALESCE(SUM(orders.jumlah), 0) as total_terjual')
            ->selectRaw('COUNT(orders.id) as orders_count')
            ->groupBy('products.id')
            ->orderBy('total_terjual', 'asc')
            ->take(10)
            ->get();

        $belumDiorder = Product::where('tipe_produk', 'fisik')
            ->where('is_aktif', true)
            ->whereDoesntHave('orders', function ($q) use ($start, $end) {
                $q->where('status', 'selesai')
                    ->whereBetween('created_at', [$start, $end]);
            })
            ->with('category')
            ->get();

        return [
            'preset'              => $preset,
            'dari'                => $dariStr,
            'sampai'              => $sampaiStr,
            'periodeLabel'        => $periodeLabel,
            'totalPendapatan'     => $totalPendapatan,
            'totalModal'          => $totalModal,
            'totalLabaBersih'     => $totalLabaBersih,
            'totalCash'           => $totalCash,
            'totalTransfer'       => $totalTransfer,
            'totalPiutangAktif'   => $totalPiutangAktif,
            'piutangDetail'       => [
                'order'  => $piutangOrder,
                'warung' => $piutangWarung,
                'kasbon' => $piutangKasbon,
            ],
            'divisiAtk'           => $divisiAtk,
            'divisiKerupukEcer'   => $divisiKerupukEcer,
            'divisiKerupukTitip'  => $divisiKerupukTitip,
            'divisiKonterTotal'   => $divisiKonterTotal,
            'totalOrderSelesai'   => $totalOrderSelesai,
            'totalOrderPending'   => $totalOrderPending,
            'totalOrderDitolak'   => $totalOrderDitolak,
            'terlaris'            => $terlaris,
            'jarangDibeli'        => $jarangDibeli,
            'belumDiorder'        => $belumDiorder,
            'namaToko'            => StoreSetting::current()->nama_toko ?? 'Rizal Cell',
        ];
    }

    public function index(Request $request)
    {
        $data = $this->buildReportData($request);

        return view('admin.laporan', $data);
    }

    public function exportPdf(Request $request)
    {
        $data = $this->buildReportData($request);

        $pdf = Pdf::loadView('admin.laporan-pdf', $data)->setPaper('a4', 'portrait');
        $filename = 'laporan-rizal-cell-' . $data['dari'] . '-sd-' . $data['sampai'] . '.pdf';

        return $pdf->download($filename);
    }
}
