<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Order Penjualan</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }

        h3 {
            text-align: center;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            margin-top: 0;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
        }

        th {
            background-color: #f0f0f0;
            text-align: center;
        }
    </style>
</head>
<body>

<h3>LAPORAN ORDER PENJUALAN</h3>
<p>Dicetak: {{ now()->format('d M Y H:i') }}</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Order</th>
            <th>Kasir</th>
            <th>Pelanggan</th>
            <th>Total</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @forelse($orders as $i => $o)
        <tr>
            <td align="center">{{ $i + 1 }}</td>
            <td>{{ $o->order_code ?? '-' }}</td>
            <td>{{ $o->user->nama ?? $o->user->name ?? '-' }}</td>
            <td>{{ $o->pelanggan->nama ?? '-' }}</td>
            <td align="right">
                Rp {{ number_format($o->total, 0, ',', '.') }}
            </td>
            <td align="center">
                {{ $o->created_at->format('d/m/Y H:i') }}
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" align="center">
                Tidak ada data order
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>
