@extends('adminlte::page')

@section('title', 'Data Pembelian')

@section('content_header')
<h1>Data Pembelian</h1>
@stop

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('purchases.create') }}" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> Tambah Pembelian
</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Supplier</th>
            <th>Total</th>
        </tr>
    </thead>

    <tbody>

    @forelse($purchases as $purchase)

    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $purchase->tanggal }}</td>
        <td>{{ $purchase->supplier->nama_supplier }}</td>
        <td>Rp {{ number_format($purchase->total) }}</td>
    </tr>

    @empty

    <tr>
        <td colspan="4" class="text-center">
            Belum ada data pembelian
        </td>
    </tr>

    @endforelse

    </tbody>

</table>

@stop