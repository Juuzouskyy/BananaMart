@extends('adminlte::page')

@section('title','Laporan Penjualan')

@section('content_header')
<h1>Laporan Penjualan</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <a href="{{ route('laporan.penjualan.pdf') }}" class="btn btn-danger mb-3">
            <i class="fas fa-file-pdf"></i> Cetak PDF
        </a>

        <table class="table table-bordered">

            <thead>

            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Total</th>
            </tr>

            </thead>

            <tbody>

            @foreach($sales as $sale)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $sale->tanggal }}</td>

                <td>Rp {{ number_format($sale->total) }}</td>

            </tr>

            @endforeach

            </tbody>

        </table>

    </div>
</div>

@stop