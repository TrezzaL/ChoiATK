<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Gabungkan 3 query statistik produk menjadi 1 query tunggal agar hemat roundtrip DB
        $produkStats = Product::selectRaw("
            SUM(CASE WHEN is_aktif = 1 THEN 1 ELSE 0 END) as total_aktif,
            SUM(CASE WHEN tipe_produk = 'fisik' AND stok <= stok_minimum THEN 1 ELSE 0 END) as stok_menipis,
            SUM(CASE WHEN tipe_produk = 'fisik' AND stok = 0 THEN 1 ELSE 0 END) as stok_habis
        ")->first();

        $totalProduk = (int) ($produkStats->total_aktif ?? 0);
        $stokMenipis = (int) ($produkStats->stok_menipis ?? 0);
        $stokHabis   = (int) ($produkStats->stok_habis ?? 0);

        $orderPending = Order::where('status', 'menunggu konfirmasi')
            ->select(DB::raw("COALESCE(kode_transaksi, CONCAT(COALESCE(user_id, 0), '_', DATE_FORMAT(created_at, '%Y-%m-%d %H:%i'))) as grp"))
            ->distinct()
            ->count();

        $orderTerbaru = Order::with('user', 'product')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'stokMenipis',
            'orderPending',
            'orderTerbaru',
            'stokHabis'
        ));
    }
}
