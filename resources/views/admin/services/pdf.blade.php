<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Service Kendaraan</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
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
            background: #f2f2f2;
            text-align: center;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>

<h3 style="text-align:center;">LAPORAN SERVICE KENDARAAN</h3>
<p style="text-align:center;">
    Dicetak: {{ now()->format('d M Y H:i') }}
</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Kendaraan</th>
            <th>Jenis Service</th>
            <th>Biaya</th>
            <th>Status</th>
            <th>Kasir</th>
        </tr>
    </thead>
    <tbody>
        @foreach($services as $i => $service)
        <tr>
            <td class="text-center">{{ $i + 1 }}</td>
            <td class="text-center">
                {{ $service->created_at->format('d M Y') }}
            </td>
            <td>
                {{ $service->kendaraan->plate_number ?? '-' }}<br>
                <small>
                    {{ $service->kendaraan->brand ?? '' }}
                    {{ $service->kendaraan->type ?? '' }}
                </small>
            </td>
            <td>
                {{ $service->serviceType->name ?? '-' }}
            </td>
            <td class="text-right">
                Rp {{ number_format($service->cost, 0, ',', '.') }}
            </td>
            <td class="text-center">
                {{ ucfirst($service->status) }}
            </td>
            <td>
                {{ $service->user->name ?? '-' }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
