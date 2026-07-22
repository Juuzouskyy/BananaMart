@extends('adminlte::page')

@section('title', 'Tambah Penjualan')

@section('content_header')
<h1>Tambah Penjualan</h1>
@stop

@section('content')

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

<div class="card">
    <div class="card-body">

        <form action="{{ route('sales.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Tanggal</label>
                <input type="date"
                       name="tanggal"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Produk</label>
                <select name="product_id"
                        class="form-control"
                        required>

                    @foreach($products as $product)

                        <option value="{{ $product->id }}">
                            {{ $product->nama_produk }}
                            (Stok : {{ $product->stok }})
                        </option>

                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label>Jumlah (Qty)</label>
                <input type="number"
                       name="qty"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Harga Jual</label>
                <input type="number"
                       name="harga"
                       class="form-control"
                       required>
            </div>

            <button type="submit"
                    class="btn btn-success">
                Simpan
            </button>

            <a href="{{ route('sales.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop