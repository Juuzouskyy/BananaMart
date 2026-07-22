@extends('adminlte::page')

@section('title','Laporan Pembelian')

@section('content_header')
<h1>Laporan Pembelian</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <a href="{{ route('laporan.pembelian.pdf') }}" class="btn btn-danger mb-3">
            <i class="fas fa-file-pdf"></i> Cetak PDF
        </a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Supplier</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>

            @foreach($purchases as $purchase)

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $purchase->tanggal }}</td>
                    <td>{{ $purchase->supplier->nama_supplier }}</td>
                    <td>Rp {{ number_format($purchase->total) }}</td>
                </tr>

            @endforeach

            </tbody>

        </table>

    </div>
</div>

@stop