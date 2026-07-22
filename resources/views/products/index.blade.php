@extends('adminlte::page')

@section('title', 'Data Produk')

@section('content_header')
<h1>Data Produk</h1>
@stop

@section('content')

<div class="d-flex justify-content-between mb-3">

    <a href="{{ route('products.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Produk
    </a>

    <form action="{{ route('products.index') }}" method="GET" class="d-flex">

        <input
            type="text"
            name="search"
            class="form-control me-2"
            placeholder="Cari produk..."
            value="{{ $search ?? '' }}">

        <button class="btn btn-success">
            <i class="fas fa-search"></i>
        </button>

    </form>

</div>

<table class="table table-bordered">
<thead>
    <tr>
        <th>No</th>
        <th>Nama Produk</th>
        <th>Kategori</th>
        <th>Supplier</th>
        <th>Stok</th>
        <th>Harga Beli</th>
        <th>Harga Jual</th>
        <th width="180">Aksi</th>
    </tr>
</thead>

    <tbody>

    @forelse($products as $product)

        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $product->nama_produk }}</td>
            <td>{{ $product->category->nama_kategori }}</td>
            <td>{{ $product->supplier->nama_supplier }}</td>
            <td>@if($product->stok > 20)
                <span class="badge bg-success">
                {{ $product->stok }}</span>
                @elseif($product->stok > 10)
                <span class="badge bg-warning">
                {{ $product->stok }}</span>
                @else
                <span class="badge bg-danger">
                {{ $product->stok }}- Hampir Habis</span>
                @endif
            </td>
            <td>Rp {{ number_format($product->harga_beli) }}</td>
            <td>Rp {{ number_format($product->harga_jual) }}</td>
            <td>
                <a href="{{ route('products.edit', $product->id) }}"
                class="btn btn-warning btn-sm">
                Edit
             </a>
              <form action="{{ route('products.destroy', $product->id) }}"
              method="POST"
              style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit"
                class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin ingin menghapus produk ini?')">
                Hapus
            </button>
        </form>
    </td>
        </tr>

    @empty

        <tr>
            <td colspan="8" class="text-center">
                Belum ada data produk
            </td>
        </tr>

    @endforelse

    </tbody>

</table>

@stop