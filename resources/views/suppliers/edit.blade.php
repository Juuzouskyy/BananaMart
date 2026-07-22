@extends('adminlte::page')

@section('title', 'Tambah Supplier')

@section('content_header')
<h1>Tambah Supplier</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Supplier</label>
                <input type="text" name="nama_supplier" class="form-control" requiredvalue="{{ $supplier->nama_supplier }}">
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control">{{ $supplier->alamat }}</textarea>
            </div>

            <div class="mb-3">
                <label>No HP</label>
                <input type="text" name="no_hp" class="form-control" required value="{{ $supplier->no_hp }}">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ $supplier->email }}">
            </div>

            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

@stop