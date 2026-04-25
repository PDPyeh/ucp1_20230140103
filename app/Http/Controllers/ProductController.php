<?php

namespace App\Http\Controllers;


use App\Models\Product;
use App\Models\User;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::paginate(10);

        return view('product.index', compact('products'));
    }

    public function store(Request $request)
    {
        // Validasi input produk termasuk category_id
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer',
            'price' => 'required|numeric',
            'user_id' => 'required|exists:users,id',
            'category_id' => 'nullable|exists:kategori,id', // category_id boleh kosong atau harus ada di tabel kategoris
        ]);

        // Map 'quantity' dari form ke 'qty' di database (sesuai kolom di tabel)
        $validated['qty'] = $validated['quantity'];
        unset($validated['quantity']);

        // Buat product baru dengan data yang sudah divalidasi
        $product = Product::create($validated);

        return redirect()->route('product.index')->with('success', 'Product created successfully.');
    }

    public function create()
    {
        // Ambil semua user untuk dropdown Owner
        $users = User::orderBy('name')->get();
        
        // Ambil semua kategori untuk dropdown Category
        $categories = Kategori::orderBy('name')->get();

        // Kirim ke view untuk ditampilkan di form
        return view('product.create', compact('users', 'categories'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);

        return view('product.view', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Validasi input dengan tambahan category_id
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'quantity' => 'sometimes|integer',
            'price' => 'sometimes|numeric',
            'user_id' => 'sometimes|exists:users,id',
            'category_id' => 'nullable|exists:kategori,id',
        ]);

        // Jika ada 'quantity' di validated, map ke 'qty'
        if (isset($validated['quantity'])) {
            $validated['qty'] = $validated['quantity'];
            unset($validated['quantity']);
        }

        $product->update($validated);

        return redirect()->route('product.index')->with('success', 'Product updated successfully.');
    }

    public function edit(Product $product)
    {
        $users = User::orderBy('name')->get();
        
        // Tambahkan kategori untuk dropdown di edit form
        $categories = Kategori::orderBy('name')->get();

        return view('product.edit', compact('product', 'users', 'categories'));
    }

    public function delete($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return redirect()->route('product.index')->with('success', 'Product berhasil dihapus');
    }
}