<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //Menampilkan semua kategori
    public function index()
    {
        $categories = Category::latest()->paginate(10); //mengambil daftar kategoru maksimal 10 per halaman
        return view('categories.index', compact('categories'));
    }

    //Menampilkan form tambah kategori
    public function create()
    {
        return view('categories.create');
    }

    //Menyimpan kategori baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        Category::create($validated);
        return redirect()->route('categories.index')->with('success','Kategori berhasil ditambahkan!');
    }

    //Menampilkan form edit kategori
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

   //Memperbarui kategori
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update($validated);
        return redirect()->route('categories.index')->with('success','Kategori berhasil diperbarui!');
    }

    //Menghapus kategori
    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return redirect()->route('categories.index')->with('error','Kategori masih digunakan oleh produk!');
        }

        $category->delete();
        return redirect()->route('categories.index')->with('success','Kategori berhasil dihapus!');
    }
}
