<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Sparepart</title>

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

<h3>LAPORAN DATA SPAREPART</h3>
<p>Dicetak: {{ now()->format('d M Y H:i') }}</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama Sparepart</th>
            <th>Stok</th>
            <th>Harga</th>
            <th>Satuan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($spareparts as $i => $s)
        <tr>
            <td align="center">{{ $i + 1 }}</td>
            <td>{{ $s->kode }}</td>
            <td>{{ $s->nama }}</td>
            <td align="center">{{ $s->stok }}</td>
            <td align="right">
                Rp {{ number_format($s->harga, 0, ',', '.') }}
            </td>
            <td align="center">{{ $s->satuan ?? '-' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" align="center">
                Data sparepart belum tersedia
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>
