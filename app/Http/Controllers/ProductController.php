<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Supplier;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
    $search = $request->search;

    $products = Product::with(['category', 'supplier'])
        ->when($search, function ($query) use ($search) {
            $query->where('nama_produk', 'like', '%' . $search . '%');
        })
        ->get();

    return view('products.index', compact('products', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    $categories = Category::all();
    $suppliers = Supplier::all();

    return view('products.create', compact('categories', 'suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $request->validate([
        'category_id' => 'required',
        'supplier_id' => 'required',
        'nama_produk' => 'required',
        'stok' => 'required|integer',
        'harga_beli' => 'required|integer',
        'harga_jual' => 'required|integer',
        'deskripsi' => 'nullable',
    ]);

    Product::create($request->all());

    return redirect()->route('products.index')
        ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit(Product $product)
   {
    $categories = Category::all();
    $suppliers = Supplier::all();

    return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
    $request->validate([
        'category_id' => 'required',
        'supplier_id' => 'required',
        'nama_produk' => 'required',
        'stok' => 'required|integer',
        'harga_beli' => 'required|integer',
        'harga_jual' => 'required|integer',
        'deskripsi' => 'nullable',
    ]);

    $product->update($request->all());

    return redirect()->route('products.index')
        ->with('success', 'Produk berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
    $product->delete();

    return redirect()->route('products.index')
        ->with('success', 'Produk berhasil dihapus.');
    }
}
