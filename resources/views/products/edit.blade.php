@extends('adminlte::page')

@section('title', 'Edit Produk')

@section('content_header')
<h1>Edit Produk</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Kategori</label>
                <select name="category_id" class="form-control">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ $product->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Supplier</label>
                <select name="supplier_id" class="form-control">
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}"
                            {{ $product->supplier_id == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->nama_supplier }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text"
                       name="nama_produk"
                       class="form-control"
                       value="{{ $product->nama_produk }}">
            </div>

            <div class="mb-3">
                <label>Stok</label>
                <input type="number"
                       name="stok"
                       class="form-control"
                       value="{{ $product->stok }}">
            </div>

            <div class="mb-3">
                <label>Harga Beli</label>
                <input type="number"
                       name="harga_beli"
                       class="form-control"
                       value="{{ $product->harga_beli }}">
            </div>

            <div class="mb-3">
                <label>Harga Jual</label>
                <input type="number"
                       name="harga_jual"
                       class="form-control"
                       value="{{ $product->harga_jual }}">
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ $product->deskripsi }}</textarea>
            </div>

            <button type="submit" class="btn btn-success">
                Update
            </button>

            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop