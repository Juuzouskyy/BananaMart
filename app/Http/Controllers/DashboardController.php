<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(){
    $jumlahKategori = Category::count();
    $jumlahSupplier = Supplier::count();
    $jumlahProduk = Product::count();
    $jumlahPembelian = Purchase::count();
    $jumlahPenjualan = Sale::count();
    $jumlahUser = User::count();

    $stokMenipis = Product::where('stok', '<=', 10)
        ->orderBy('stok')
        ->get();

    $pembelianTerbaru = Purchase::latest()->take(5)->get();

    // Grafik Pembelian
    $pembelian = Purchase::selectRaw('MONTH(tanggal) as bulan, COUNT(*) as total')
        ->groupBy('bulan')
        ->pluck('total', 'bulan')
        ->toArray();

    // Grafik Penjualan
    $penjualan = Sale::selectRaw('MONTH(tanggal) as bulan, COUNT(*) as total')
        ->groupBy('bulan')
        ->pluck('total', 'bulan')
        ->toArray();

    return view('dashboard', compact(
        'jumlahKategori',
        'jumlahSupplier',
        'jumlahProduk',
        'jumlahPembelian',
        'jumlahPenjualan',
        'jumlahUser',
        'stokMenipis',
        'pembelianTerbaru',
        'pembelian',
        'penjualan'
    ));
    }
}