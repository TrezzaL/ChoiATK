<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $divisi = $request->divisi;

        // Ambil kategori (disaring berdasarkan divisi jika sedang dipilih)
        $categoriesQuery = Category::orderBy('divisi')->orderBy('nama');
        if ($divisi && in_array($divisi, array_keys(Category::DIVISI_OPTIONS))) {
            $categoriesQuery->where('divisi', $divisi);
        }
        $categories = $categoriesQuery->get();

        // Query produk yang aktif saja
        $query = Product::where('is_aktif', true)->with('category');

        if ($divisi && in_array($divisi, array_keys(Category::DIVISI_OPTIONS))) {
            $query->whereHas('category', function ($q) use ($divisi) {
                $q->where('divisi', $divisi);
            });
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->get();

        return view('pelanggan.katalog', compact('products', 'categories'));
    }
}
