@extends('adminlte::page')

@section('title','Edit Kategori')

@section('content_header')
<h1>Edit Kategori</h1>
@stop

@section('content')

<div class="card">
<div class="card-body">

<form action="{{ route('categories.update',$category->id) }}"
      method="POST">

@csrf
@method('PUT')

<div class="form-group">

<label>Nama Kategori</label>

<input
type="text"
name="nama_kategori"
class="form-control"
value="{{ $category->nama_kategori }}"
required>

</div>

<div class="form-group mt-3">

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control"
rows="4">{{ $category->deskripsi }}</textarea>

</div>

<button class="btn btn-success mt-3">
Update
</button>

<a href="{{ route('categories.index') }}"
class="btn btn-secondary mt-3">
Kembali
</a>

</form>

</div>
</div>

@stop