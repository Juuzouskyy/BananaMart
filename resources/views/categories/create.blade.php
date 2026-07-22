@extends('adminlte::page')

@section('title', 'Tambah Kategori')

@section('content_header')
<h1>Tambah Kategori</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('categories.store') }}" method="POST">

            @csrf

            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text"
                       name="nama_kategori"
                       class="form-control"
                       required>
            @error('nama_kategori')
            <small class="text-danger">{{ $message }}</small>
            @enderror
            </div>

            <div class="form-group mt-3">
                <label>Deskripsi</label>
                <textarea
                    name="deskripsi"
                    class="form-control"
                    rows="4"></textarea>
            </div>

            <button class="btn btn-success mt-3">
                Simpan
            </button>

            <a href="{{ route('categories.index') }}"
               class="btn btn-secondary mt-3">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop