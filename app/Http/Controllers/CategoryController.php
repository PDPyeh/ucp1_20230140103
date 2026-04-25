<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * INDEX - Menampilkan daftar semua kategori
     * Menampilkan: ID, Nama Kategori, Total Product, dan Action buttons
     */
    public function index()
    {
        // Mengambil semua kategori dan mengurutkan berdasarkan nama
        // dengan eager loading relasi products untuk efisiensi query
        $categories = Kategori::with('products')->orderBy('name')->get();

        // Menampilkan view dengan data kategori
        return view('category.index', compact('categories'));
    }

    /**
     * CREATE - Menampilkan form untuk membuat kategori baru
     * Biasanya dihandle via modal, tapi kami sediakan view juga
     */
    public function create()
    {
        // Menampilkan form create kategori
        return view('category.create');
    }

    /**
     * STORE - Menyimpan kategori baru ke database
     * Menerima data dari form create/modal
     */
    public function store(Request $request)
    {
        // Validasi input dari user
        // name: required (wajib diisi), unique (tidak boleh duplikat), max 255 karakter
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:kategori,name',
        ]);

        // Membuat record kategori baru dengan data yang sudah divalidasi
        Kategori::create($validated);

        // Redirect ke halaman kategori dengan pesan sukses
        return redirect()->route('category.index')->with('success', 'Category created successfully.');
    }

    /**
     * EDIT - Menampilkan form untuk mengedit kategori
     */
    public function edit(Kategori $kategori)
    {
        // Menampilkan view edit dengan data kategori yang dipilih
        return view('category.edit', compact('kategori'));
    }

    /**
     * UPDATE - Menyimpan perubahan kategori ke database
     */
    public function update(Request $request, Kategori $kategori)
    {
        // Validasi input, pastikan name unik kecuali untuk kategori yang sedang diedit
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:kategori,name,' . $kategori->id,
        ]);

        // Memperbarui data kategori dengan data yang sudah divalidasi
        $kategori->update($validated);

        // Redirect ke halaman kategori dengan pesan sukses
        return redirect()->route('category.index')->with('success', 'Category updated successfully.');
    }

    /**
     * DESTROY - Menghapus kategori dari database
     * Note: Jika ada produk dengan kategori ini, akan dihapus otomatis (cascade delete)
     */
    public function destroy(Kategori $kategori)
    {
        // Simpan nama kategori untuk pesan sukses
        $categoryName = $kategori->name;

        // Menghapus kategori
        // Jika ada produk yang mereferensi kategori ini, semuanya akan otomatis dihapus
        // karena di migration kami set onDelete('cascade')
        $kategori->delete();

        // Redirect ke halaman kategori dengan pesan sukses
        return redirect()->route('category.index')->with('success', "Category '{$categoryName}' deleted successfully.");
    }
}
