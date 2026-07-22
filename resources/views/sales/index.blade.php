@extends('adminlte::page')

@section('title', 'Data Penjualan')

@section('content_header')
<h1>Data Penjualan</h1>
@stop

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('sales.create') }}" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> Tambah Penjualan
</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Total</th>
        </tr>
    </thead>

    <tbody>

    @forelse($sales as $sale)

    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $sale->tanggal }}</td>
        <td>Rp {{ number_format($sale->total) }}</td>
    </tr>

    @empty

    <tr>
        <td colspan="3" class="text-center">
            Belum ada data penjualan
        </td>
    </tr>

    @endforelse

    </tbody>

</table>

@stop