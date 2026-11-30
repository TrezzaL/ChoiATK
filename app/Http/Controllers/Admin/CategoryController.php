<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::with('products')->withCount('products');

        if ($request->filled('divisi') && in_array($request->divisi, array_keys(Category::DIVISI_OPTIONS))) {
            $query->where('divisi', $request->divisi);
        }

        $categories = $query->latest()->get();

        return view('admin.category.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required|string|max:100|unique:categories,nama',
            'divisi'    => 'required|in:atk,kerupuk,konter',
            'deskripsi' => 'nullable|string|max:255',
        ]);

        Category::create($request->only('nama', 'divisi', 'deskripsi'));

        return redirect()->route('admin.category.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        $category->loadCount('products');

        return view('admin.category.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'nama'      => 'required|string|max:100|unique:categories,nama,' . $category->id,
            'divisi'    => 'required|in:atk,kerupuk,konter',
            'deskripsi' => 'nullable|string|max:255',
        ]);

        $category->update($request->only('nama', 'divisi', 'deskripsi'));

        return redirect()->route('admin.category.index')->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->count() > 0) {
            return redirect()->route('admin.category.index')
                ->with('error', 'Kategori tidak bisa dihapus karena masih ada produk di dalamnya!');
        }

        $category->delete();

        return redirect()->route('admin.category.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
