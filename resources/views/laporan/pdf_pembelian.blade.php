<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pembelian</title>
    <style>
        body{
            font-family: Arial;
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
            text-align:left;
        }

        h2{
            text-align:center;
        }
    </style>
</head>
<body>

<h2>Laporan Pembelian BananaMart</h2>

<table>

<tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Supplier</th>
    <th>Total</th>
</tr>

@foreach($purchases as $purchase)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $purchase->tanggal }}</td>

<td>{{ $purchase->supplier->nama_supplier }}</td>

<td>Rp {{ number_format($purchase->total) }}</td>

</tr>

@endforeach

</table>

</body>
</html>