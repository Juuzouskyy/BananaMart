<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>

    <style>

        body{
            font-family:Arial;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table,th,td{
            border:1px solid black;
        }

        th,td{
            padding:8px;
        }

        h2{
            text-align:center;
        }

    </style>

</head>

<body>

<h2>Laporan Penjualan BananaMart</h2>

<table>

<tr>

<th>No</th>

<th>Tanggal</th>

<th>Total</th>

</tr>

@foreach($sales as $sale)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $sale->tanggal }}</td>

<td>Rp {{ number_format($sale->total) }}</td>

</tr>

@endforeach

</table>

</body>

</html>