<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\PurchaseDetail;

class PurchaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $purchases = Purchase::with('supplier')->get();

    return view('purchases.index', compact('purchases'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    $suppliers = Supplier::all();
    $products = Product::all();

    return view('purchases.create', compact('suppliers', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $request->validate([
        'tanggal' => 'required',
        'supplier_id' => 'required',
        'product_id' => 'required',
        'qty' => 'required|integer|min:1',
        'harga' => 'required|integer|min:1',
    ]);

    $subtotal = $request->qty * $request->harga;

    $purchase = Purchase::create([
        'tanggal' => $request->tanggal,
        'supplier_id' => $request->supplier_id,
        'total' => $subtotal,
    ]);

    PurchaseDetail::create([
        'purchase_id' => $purchase->id,
        'product_id' => $request->product_id,
        'qty' => $request->qty,
        'harga' => $request->harga,
        'subtotal' => $subtotal,
    ]);

    // Tambahkan stok produk
    $product = Product::find($request->product_id);
    $product->stok += $request->qty;
    $product->save();

    return redirect()->route('purchases.index')
        ->with('success', 'Pembelian berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Purchase $purchase)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Purchase $purchase)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Purchase $purchase)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Purchase $purchase)
    {
        //
    }
}
