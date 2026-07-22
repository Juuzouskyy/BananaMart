@extends('adminlte::page')

@section('title', 'Data Kategori')

@section('content_header')
    <h1>Data Kategori</h1>
@stop

@section('content')
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> Tambah Kategori
</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Deskripsi</th>
            <th width="180">Aksi</th>
        </tr>
</thead>

    <tbody>

    @forelse($categories as $category)

    <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $category->nama_kategori }}</td>
            <td>{{ $category->deskripsi }}</td>
            <td>
            <a href="{{ route('categories.edit',$category->id) }}"
                class="btn btn-warning btn-sm">
                Edit
            </a>
            <form action="{{ route('categories.destroy',$category->id) }}"
                method="POST"
                style="display:inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                Hapus
            </button>
        </form>
    </td>
    </tr>

    @empty

        <tr>
            <td colspan="3" class="text-center">
                Belum ada data kategori
            </td>
        </tr>

    @endforelse

    </tbody>

</table>

@stop