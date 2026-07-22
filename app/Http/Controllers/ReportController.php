<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function pembelian()
    {
        $purchases = Purchase::with('supplier')->get();

        return view('laporan.pembelian', compact('purchases'));
    }

    public function penjualan()
    {
        $sales = Sale::all();

        return view('laporan.penjualan', compact('sales'));
    }
    public function pembelianPdf()
    {
    $purchases = Purchase::with('supplier')->get();

    $pdf = Pdf::loadView('laporan.pdf_pembelian', compact('purchases'));

    return $pdf->download('laporan-pembelian.pdf');
    }
    public function penjualanPdf()
    {
    $sales = Sale::all();

    $pdf = Pdf::loadView('laporan.pdf_penjualan', compact('sales'));

    return $pdf->download('laporan-penjualan.pdf');
    }
}