<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Menampilkan halaman keranjang belanja pelanggan
    public function index()
    {
        // Mengambil semua item keranjang milik user yang login beserta data produknya
        $cartItems = Cart::with('product')
                         ->where('user_id', Auth::id())
                         ->get();

        // Menghitung total belanjaan di keranjang
        $totalBelanja = $cartItems->sum(function($item) {
            return $item->product->harga * $item->quantity;
        });

        return view('pelanggan.cart.index', compact('cartItems', 'totalBelanja'));
    }

    // Menambahkan produk ke keranjang belanja
    public function store(Request $request)
    {
        // 1. Validasi proteksi login untuk response AJAX & Biasa
        if (!Auth::check()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan login terlebih dahulu.'
                ], 401);
            }
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Validasi input disamakan menjadi 'quantity'
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'nullable|integer|min:1',
        ]);

        // 3. Ambil jumlah produk secara dinamis, fallback ke 'jumlah' untuk jaga-jaga
        $qty = $request->input('quantity', $request->input('jumlah', 1));

        // 4. Cari tahu apakah produk ini sudah pernah ada di keranjang user
        $cartItem = Cart::where('user_id', Auth::id())
                        ->where('product_id', $request->product_id)
                        ->first();

        if ($cartItem) {
            // Jika sudah ada, tinggal tambahkan kuantitasnya
            $cartItem->quantity += $qty;
            $cartItem->save();
        } else {
            // JALUR BYPASS MASS-ASSIGNMENT: Menggunakan instansiasi objek manual
            $newCart = new Cart();
            $newCart->user_id = Auth::id();
            $newCart->product_id = $request->product_id;
            $newCart->quantity = $qty;
            $newCart->save();
        }

        // 5. KUNCI UTAMA SINKRONISASI AJAX
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan ke keranjang!'
            ]);
        }

        // Fallback jika diakses secara tradisional tanpa AJAX
        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    // Mengupdate jumlah produk di keranjang
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // Cari data keranjang secara MANUAL
        $cart = Cart::findOrFail($id);

        // Pengecekan tanpa strict mode
        if ($cart->user_id != Auth::id()) {
            abort(403, 'Ini bukan keranjangmu bro!');
        }

        // Update jumlah produk di keranjang
        $cart->quantity = $request->quantity;
        $cart->save();

        return redirect()->route('pelanggan.cart.index')->with('success', 'Jumlah produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        // Cari data keranjang secara MANUAL
        $cart = Cart::findOrFail($id);

        // Pengecekan
        if ($cart->user_id != Auth::id()) {
            abort(403, 'Ini bukan keranjangmu bro!');
        }

        $cart->delete();

        return redirect()->route('pelanggan.cart.index')->with('success', 'Produk berhasil dihapus dari keranjang!');
    }

    public function checkout()
    {
        // 1. Ambil semua item di keranjang milik user yang sedang login
        $cartItems = \App\Models\Cart::where('user_id', auth()->id())
            ->with('product')
            ->get();

        // 2. Jika keranjang kosong tapi maksa akses checkout, balikin ke keranjang
        if ($cartItems->isEmpty()) {
            return redirect()->route('pelanggan.cart.index')->with('error', 'Keranjang kamu kosong, tidak bisa checkout.');
        }

        // 3. Hitung total belanja keseluruhan
        $totalBelanja = $cartItems->sum(function($item) {
            return $item->product->harga * $item->quantity;
        });

        // 4. Oper data ke halaman checkout blade
        return view('pelanggan.checkout', compact('cartItems', 'totalBelanja'));
    }

    public function checkoutStore(Request $request)
    {
        $setting = \App\Models\StoreSetting::current();

        if (!$setting->is_toko_buka) {
            return redirect()->route('pelanggan.cart.index')
                ->with('error', $setting->pesan_tutup ?: 'Mohon maaf, toko sedang tutup sementara.');
        }

        // 1. Validasi request penyerahan & pembayaran (mendukung cash, transfer, hutang + perumahan & blok)
        $request->validate([
            'metode_bayar'       => 'required|in:cash,transfer,hutang',
            'metode_pengantaran' => 'required|in:ambil,diantar',
            'area_perumahan'     => 'required_if:metode_pengantaran,diantar|nullable|string|max:100',
            'alamat_antar'       => 'required_if:metode_pengantaran,diantar|nullable|string|max:255',
            'catatan'            => 'nullable|string|max:500',
        ], [
            'area_perumahan.required_if' => 'Pilih area perumahan untuk layanan antar!',
            'alamat_antar.required_if'   => 'Blok / Nomor Rumah wajib diisi jika pesanan minta diantar!',
        ]);

        if ($request->metode_pengantaran === 'diantar' && !$setting->is_antar_aktif) {
            return redirect()->route('pelanggan.cart.index')
                ->with('error', $setting->pesan_antar_nonaktif ?: 'Layanan antar sedang tidak tersedia sementara.');
        }

        $user = auth()->user();
        $cartItems = Cart::where('user_id', $user->id)->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('pelanggan.cart.index')->with('error', 'Keranjang belanja kamu kosong!');
        }

        // 2. Hitung total belanjaan keseluruhan keranjang
        $grandTotal = $cartItems->sum(function ($item) {
            return $item->product->harga * $item->quantity;
        });

        // 3. Validasi minimal belanja antar dari StoreSetting
        if ($request->metode_pengantaran === 'diantar' && $grandTotal < $setting->min_belanja_antar) {
            return redirect()->route('pelanggan.cart.index')
                ->with('error', 'Gagal Checkout! Minimal pembelian untuk layanan antar adalah ' . $setting->minBelanjaFormatted() . '. Belanjaan Anda baru Rp ' . number_format($grandTotal, 0, ',', '.'));
        }

        // Cek ketersediaan stok produk fisik
        foreach ($cartItems as $item) {
            if (!$item->product->isLayananKonter() && $item->product->stok < $item->quantity) {
                return redirect()->route('pelanggan.cart.index')
                    ->with('error', 'Gagal checkout! Stok produk ' . $item->product->nama . ' tidak mencukupi.');
            }
        }

        $kodeTransaksi = \App\Models\Order::generateKodeTransaksi();
        $orderPertama = null;

        // Simpan alamat terakhir ke profil pelanggan jika diantar
        if ($request->metode_pengantaran === 'diantar') {
            $user->update([
                'area_perumahan' => $request->area_perumahan,
                'alamat'         => $request->alamat_antar,
            ]);
        }

        foreach ($cartItems as $item) {
            if ($request->metode_pengantaran === 'diantar') {
                $catatanFinal = '[DIANTAR TOKO] ' . $request->area_perumahan . ' — ' . $request->alamat_antar
                    . ($request->catatan ? ' | Catatan: ' . $request->catatan : '');
            } else {
                $catatanFinal = '[AMBIL DI TOKO] ' . ($request->catatan ?: 'Tidak ada catatan');
            }

            $order = \App\Models\Order::create([
                'kode_transaksi'     => $kodeTransaksi,
                'sumber_order'       => 'web_pelanggan',
                'user_id'            => $user->id,
                'nama_pembeli'       => $user->name,
                'no_hp_pembeli'      => $user->phone,
                'product_id'         => $item->product_id,
                'jumlah'             => $item->quantity,
                'total_harga'        => $item->product->harga * $item->quantity,
                'harga_modal_satuan' => (int) ($item->product->harga_modal ?? 0),
                'status'             => 'menunggu konfirmasi',
                'catatan'            => $catatanFinal,
                'metode_bayar'       => $request->metode_bayar,
                'tipe_penyerahan'    => $request->metode_pengantaran === 'diantar' ? 'antar' : 'ambil',
                'area_perumahan'     => $request->metode_pengantaran === 'diantar' ? $request->area_perumahan : null,
                'alamat_antar'       => $request->metode_pengantaran === 'diantar' ? $request->alamat_antar : null,
            ]);

            if (!$orderPertama) {
                $orderPertama = $order;
            }

            if (!$item->product->isLayananKonter()) {
                $item->product->decrement('stok', $item->quantity);
            }
        }

        if ($orderPertama) {
            $admin = \App\Models\User::where('role', 'admin')->first();
            if ($admin) {
                $admin->notify(new \App\Notifications\OrderBaruNotification($orderPertama));
            }
        }

        Cart::where('user_id', $user->id)->delete();

        return redirect()->route('pelanggan.order.index')->with('success', 'Pesananmu (' . $kodeTransaksi . ') berhasil dibuat!');
    }
}
