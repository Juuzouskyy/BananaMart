@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<h1>Dashboard BananaMart</h1>
@stop

@section('content')

<div class="row">

    <div class="col-lg-4 col-md-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $jumlahKategori }}</h3>
                <p>Total Kategori</p>
            </div>
            <div class="icon">
                <i class="fas fa-tags"></i>
            </div>
            <a href="{{ route('categories.index') }}" class="small-box-footer">
                Lihat Data <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $jumlahSupplier }}</h3>
                <p>Total Supplier</p>
            </div>
            <div class="icon">
                <i class="fas fa-truck"></i>
            </div>
            <a href="{{ route('suppliers.index') }}" class="small-box-footer">
                Lihat Data <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $jumlahProduk }}</h3>
                <p>Total Produk</p>
            </div>
            <div class="icon">
                <i class="fas fa-box"></i>
            </div>
            <a href="{{ route('products.index') }}" class="small-box-footer">
                Lihat Data <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3>{{ $jumlahUser }}</h3>
                <p>Total User</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <a href="{{ route('users.index') }}" class="small-box-footer">
                Lihat Data <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $jumlahPembelian }}</h3>
                <p>Total Pembelian</p>
            </div>
            <div class="icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <a href="{{ route('purchases.index') }}" class="small-box-footer">
                Lihat Data <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $jumlahPenjualan }}</h3>
                <p>Total Penjualan</p>
            </div>
            <div class="icon">
                <i class="fas fa-cash-register"></i>
            </div>
            <a href="{{ route('sales.index') }}" class="small-box-footer">
                Lihat Data <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

</div>

{{-- ================= GRAFIK ================= --}}
<div class="row">

    <div class="col-12">

        <div class="card">

            <div class="card-header bg-primary">
                <h3 class="card-title">
                    <i class="fas fa-chart-bar"></i>
                    Grafik Pembelian & Penjualan per Bulan
                </h3>
            </div>

            <div class="card-body">
                <canvas id="chartTransaksi" height="90"></canvas>
            </div>

        </div>

    </div>

</div>

{{-- ================= TABEL ================= --}}
<div class="row">

    <div class="col-md-6">

        <div class="card card-danger">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-exclamation-triangle"></i>
                    Produk Stok Menipis
                </h3>
            </div>

            <div class="card-body p-0">

                <table class="table table-striped">

                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Stok</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($stokMenipis as $produk)

                    <tr>
                        <td>{{ $produk->nama_produk }}</td>

                        <td>

                            @if($produk->stok <= 5)

                                <span class="badge badge-danger">
                                    {{ $produk->stok }}
                                </span>

                            @else

                                <span class="badge badge-warning">
                                    {{ $produk->stok }}
                                </span>

                            @endif

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="2" class="text-center">
                            Semua stok aman
                        </td>
                    </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <div class="col-md-6">

        <div class="card card-primary">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-clock"></i>
                    Pembelian Terbaru
                </h3>
            </div>

            <div class="card-body p-0">

                <table class="table table-bordered">

                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($pembelianTerbaru as $item)

                    <tr>
                        <td>{{ $item->tanggal }}</td>
                        <td>Rp {{ number_format($item->total,0,',','.') }}</td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="2" class="text-center">
                            Belum ada data
                        </td>
                    </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection

@section('js')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('chartTransaksi');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: [
            'Jan','Feb','Mar','Apr','Mei','Jun',
            'Jul','Agu','Sep','Okt','Nov','Des'
        ],

        datasets: [

            {
                label: 'Pembelian',
                backgroundColor: '#007bff',
                data: [
                    @for($i=1;$i<=12;$i++)
                        {{ $pembelian[$i] ?? 0 }},
                    @endfor
                ]
            },

            {
                label: 'Penjualan',
                backgroundColor: '#dc3545',
                data: [
                    @for($i=1;$i<=12;$i++)
                        {{ $penjualan[$i] ?? 0 }},
                    @endfor
                ]
            }

        ]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        scales: {

            y: {
                beginAtZero: true
            }

        }

    }

});

</script>

@endsection