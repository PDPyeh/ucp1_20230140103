<?php

namespace App\Http\Controllers;


use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use App\Models\User;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::paginate(10);

        return view('product.index', compact('products'));
    }

    public function store(StoreProductRequest $request)
    {
        try {
            $validated = $request->validated();

            $validated['user_id'] = Auth::id();

            $product = Product::create($validated);

            Log::info('Menambah data produk', [
                'list' => $product
            ]);

            return response()->json([
                'message' => 'Produk berhasil ditambahkan!!',
                'data' => $product,
            ], 201);
        } catch (\Throwable $e) {
            Log::error('Error saat menambah product', [
                'message' => $e->getMessage(),
            ]);
        }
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

    public function show(int $id)
    {
        try {
        $product = Product::with('category')->find($id);

        if (!$product)
        {
            return response()->json([
                'message' => 'Product tidak ditemukan',
            ], 404);
        }

            return response()->json([
                'message' => 'Product retrieved successfully',
                'data' => $product
            ], 200);
        } catch (\Throwable $e) {
            Log::error('Gagal mengambil data produk', [
                'message' => $e->getMessage(),
            ]);
        }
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