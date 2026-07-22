@extends('adminlte::page')

@section('title', 'Tambah Supplier')

@section('content_header')
<h1>Tambah Supplier</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('suppliers.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Nama Supplier</label>
                <input type="text" name="nama_supplier" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label>No HP</label>
                <input type="text" name="no_hp" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

@stop