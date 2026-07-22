<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $suppliers = Supplier::all();

    return view('suppliers.index', compact('suppliers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    return view('suppliers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $request->validate([
        'nama_supplier' => 'required|max:100',
        'alamat' => 'required',
        'no_hp' => 'required',
        'email' => 'nullable|email',
    ]);

    Supplier::create([
        'nama_supplier' => $request->nama_supplier,
        'alamat' => $request->alamat,
        'no_hp' => $request->no_hp,
        'email' => $request->email,
    ]);

    return redirect()->route('suppliers.index')
        ->with('success', 'Supplier berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
    return view('suppliers.edit', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
    $request->validate([
        'nama_supplier' => 'required|max:100',
        'alamat' => 'required',
        'no_hp' => 'required',
        'email' => 'nullable|email',
    ]);

    $supplier->update([
        'nama_supplier' => $request->nama_supplier,
        'alamat' => $request->alamat,
        'no_hp' => $request->no_hp,
        'email' => $request->email,
    ]);

    return redirect()->route('suppliers.index')
        ->with('success', 'Supplier berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Supplier $supplier)
    {
    $supplier->delete();

    return redirect()->route('suppliers.index')
        ->with('success', 'Supplier berhasil dihapus.');
    }
}
