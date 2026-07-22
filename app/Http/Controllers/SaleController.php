<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SaleDetail;
use App\Models\Product;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $sales = Sale::all();

    return view('sales.index', compact('sales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    $products = Product::all();

    return view('sales.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $request->validate([
        'tanggal' => 'required',
        'product_id' => 'required',
        'qty' => 'required|integer|min:1',
        'harga' => 'required|integer|min:1',
    ]);

    $product = Product::find($request->product_id);

    if ($product->stok < $request->qty) {
        return back()->with('error', 'Stok produk tidak mencukupi.');
    }

    $subtotal = $request->qty * $request->harga;

    $sale = Sale::create([
        'tanggal' => $request->tanggal,
        'total' => $subtotal,
    ]);

    SaleDetail::create([
        'sale_id' => $sale->id,
        'product_id' => $product->id,
        'qty' => $request->qty,
        'harga' => $request->harga,
        'subtotal' => $subtotal,
    ]);

    // Kurangi stok
    $product->stok -= $request->qty;
    $product->save();

    return redirect()->route('sales.index')
        ->with('success', 'Penjualan berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sale $sale)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sale $sale)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale)
    {
        //
    }
}
