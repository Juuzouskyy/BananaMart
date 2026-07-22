@extends('adminlte::page')

@section('title', 'Data Supplier')

@section('content_header')
    <h1>Data Supplier</h1>
@stop

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('suppliers.create') }}" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> Tambah Supplier
</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th width="50">No</th>
            <th>Nama Supplier</th>
            <th>Alamat</th>
            <th>No HP</th>
            <th>Email</th>
            <th width="180">Aksi</th>
        </tr>
    </thead>

    <tbody>

    @forelse($suppliers as $supplier)

        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $supplier->nama_supplier }}</td>
            <td>{{ $supplier->alamat }}</td>
            <td>{{ $supplier->no_hp }}</td>
            <td>{{ $supplier->email }}</td>

            <td>

                <a href="{{ route('suppliers.edit', $supplier->id) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('suppliers.destroy', $supplier->id) }}"
                      method="POST"
                      style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin ingin menghapus supplier ini?')">
                        Hapus
                    </button>

                </form>

            </td>

        </tr>

    @empty

        <tr>
            <td colspan="6" class="text-center">
                Belum ada data supplier
            </td>
        </tr>

    @endforelse

    </tbody>

</table>

@stop