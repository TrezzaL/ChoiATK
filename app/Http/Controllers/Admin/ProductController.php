<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Search nama produk
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        // Filter divisi (atk / kerupuk / konter)
        if ($request->filled('divisi') && in_array($request->divisi, array_keys(Category::DIVISI_OPTIONS))) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('divisi', $request->divisi);
            });
        }

        // Filter stok (hanya untuk produk fisik)
        if ($request->filled('filter')) {
            if ($request->filter == 'habis') {
                $query->where('tipe_produk', 'fisik')->where('stok', 0);
            } elseif ($request->filter == 'menipis') {
                $query->where('tipe_produk', 'fisik')
                    ->where('stok', '>', 0)
                    ->whereColumn('stok', '<=', 'stok_minimum');
            }
        }

        $products = $query->latest()->get();

        // Card statistik (khusus produk fisik)
        $stokHabis = Product::where('tipe_produk', 'fisik')->where('stok', 0)->count();

        $stokMenipis = Product::where('tipe_produk', 'fisik')
            ->where('stok', '>', 0)
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->count();

        return view('admin.product.index', compact(
            'products',
            'stokHabis',
            'stokMenipis'
        ));
    }

    public function create()
    {
        $categories = Category::orderBy('divisi')->orderBy('nama')->get();

        return view('admin.product.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $isLayanan = $request->input('tipe_produk') === 'layanan_konter';

        $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'nama'         => 'required|string|max:255',
            'deskripsi'    => 'nullable|string',
            'harga'        => 'required|integer|min:0',
            'harga_modal'  => 'nullable|integer|min:0',
            'tipe_produk'  => 'required|in:fisik,layanan_konter',
            'satuan'       => 'required|string|max:30',
            'stok'         => $isLayanan ? 'nullable|integer|min:0' : 'required|integer|min:0',
            'stok_minimum' => $isLayanan ? 'nullable|integer|min:0' : 'required|integer|min:0',
            'foto'         => 'nullable|image|max:2048',
            'foto_url'     => 'nullable|url|max:2000',
        ]);

        $data = $request->only([
            'category_id',
            'nama',
            'deskripsi',
            'harga',
            'satuan',
            'tipe_produk',
        ]);

        $data['harga_modal']  = (int) $request->input('harga_modal', 0);
        $data['stok']         = $isLayanan ? 0 : (int) $request->input('stok', 0);
        $data['stok_minimum'] = $isLayanan ? 0 : (int) $request->input('stok_minimum', 5);

        if ($request->hasFile('foto')) {
            if (env('CLOUDINARY_URL')) {
                $upload = cloudinary()->uploadApi()->upload($request->file('foto')->getRealPath(), [
                    'folder' => 'rizal_cell/products',
                ]);
                $data['foto'] = $upload['secure_url'];
            } else {
                $data['foto'] = $request->file('foto')->store('products', 'public');
            }
        } elseif ($request->filled('foto_url')) {
            $data['foto'] = trim($request->input('foto_url'));
        }

        Product::create($data);

        return redirect()->route('admin.product.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('divisi')->orderBy('nama')->get();

        return view('admin.product.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $isLayanan = $request->input('tipe_produk') === 'layanan_konter';

        $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'nama'         => 'required|string|max:255|unique:products,nama,' . $product->id,
            'deskripsi'    => 'nullable|string|max:500',
            'harga'        => 'required|integer|min:0',
            'harga_modal'  => 'nullable|integer|min:0',
            'tipe_produk'  => 'required|in:fisik,layanan_konter',
            'satuan'       => 'required|string|max:30',
            'stok'         => $isLayanan ? 'nullable|integer|min:0' : 'required|integer|min:0',
            'stok_minimum' => $isLayanan ? 'nullable|integer|min:0' : 'required|integer|min:0',
            'foto'         => 'nullable|image|max:2048',
            'foto_url'     => 'nullable|url|max:2000',
        ]);

        $data = $request->only([
            'category_id',
            'nama',
            'deskripsi',
            'harga',
            'satuan',
            'tipe_produk',
        ]);

        $data['harga_modal']  = (int) $request->input('harga_modal', 0);
        $data['stok']         = $isLayanan ? 0 : (int) $request->input('stok', 0);
        $data['stok_minimum'] = $isLayanan ? 0 : (int) $request->input('stok_minimum', 5);

        if ($request->hasFile('foto')) {
            $this->deleteFoto($product->foto);

            if (env('CLOUDINARY_URL')) {
                $upload = cloudinary()->uploadApi()->upload($request->file('foto')->getRealPath(), [
                    'folder' => 'rizal_cell/products',
                ]);
                $data['foto'] = $upload['secure_url'];
            } else {
                $data['foto'] = $request->file('foto')->store('products', 'public');
            }
        } elseif ($request->filled('foto_url')) {
            $newUrl = trim($request->input('foto_url'));
            if ($newUrl !== $product->foto) {
                $this->deleteFoto($product->foto);
                $data['foto'] = $newUrl;
            }
        }

        $data['is_aktif'] = $request->has('is_aktif');

        $product->update($data);

        return redirect()->route('admin.product.index')->with('success', 'Produk berhasil diupdate!');
    }

    public function restok(Request $request, Product $product)
    {
        if ($product->isLayananKonter()) {
            return back()->with('error', 'Produk tipe Layanan Konter tidak menggunakan stok fisik.');
        }

        $validated = $request->validate([
            'tambah_stok' => 'required|integer|min:1|max:100000',
        ], [
            'tambah_stok.required' => 'Jumlah tambahan stok wajib diisi.',
            'tambah_stok.min'      => 'Minimal tambah 1 stok.',
        ]);

        $qty = (int) $validated['tambah_stok'];
        $product->increment('stok', $qty);
        $product->refresh();

        $satuan = $product->satuan ?? 'pcs';

        return back()->with(
            'success',
            "Stok \"{$product->nama}\" ditambah +{$qty} {$satuan} (total sekarang: {$product->stok} {$satuan})."
        );
    }

    public function destroy(Product $product)
    {
        $this->deleteFoto($product->foto);

        $product->delete();

        return redirect()->route('admin.product.index')->with('success', 'Produk berhasil dihapus!');
    }

    private function deleteFoto(?string $fotoPath): void
    {
        if (!$fotoPath) {
            return;
        }

        if (str_contains($fotoPath, 'cloudinary.com')) {
            if (preg_match('/upload\/(?:v\d+\/)?([^\.]+)/', $fotoPath, $matches)) {
                try {
                    cloudinary()->uploadApi()->destroy($matches[1]);
                } catch (\Throwable $e) {
                    Log::warning('Gagal menghapus foto Cloudinary: ' . $e->getMessage());
                }
            }
        } elseif (!str_starts_with($fotoPath, 'http://') && !str_starts_with($fotoPath, 'https://')) {
            Storage::disk('public')->delete($fotoPath);
        }
    }
}
