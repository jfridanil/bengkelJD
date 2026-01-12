@extends('layouts.admin')

@section('main_content')
<div class="container-fluid px-4">

    {{-- Header --}}
    <div class="text-center mb-4">
        <img src="{{ asset('vendor/adminlte/dist/img/logo1.png') }}" alt="Logo Bengkel" style="height:80px;">
        <h3 class="mb-0">Bengkel Jaya</h3>
        <small>Jl. Contoh No.123, Jakarta | Telp: 0812-3456-7890</small>
        <hr>
    </div>

    {{-- Invoice Info --}}
    <div class="mb-4 d-flex justify-content-between">
        <div>
            <p><strong>Invoice :</strong> {{ sprintf('%06d', $order->id) }}</p>
            <p><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y') }}</p>
            <p><strong>Jam:</strong> {{ $order->created_at->format('H:i') }}</p>
        </div>
        <div>
            <p><strong>Kasir:</strong> {{ $order->user->name }}</p>
            <p><strong>Pelanggan:</strong> {{ $order->pelanggan->nama ?? '—' }}</p>
            @if($order->pelanggan)
            <p><strong>Email:</strong> {{ $order->pelanggan->email ?? '-' }}</p>
            <p><strong>Telp:</strong> {{ $order->pelanggan->telepon ?? '-' }}</p>
            @endif
        </div>
    </div>

    {{-- Tabel Item --}}
    <div class="card mb-3">
        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead class="table-light text-center">
                    <tr>
                        <th>No</th>
                        <th>Sparepart</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalQty = 0;
                        $totalHarga = 0;
                    @endphp
                    @foreach($order->items as $index => $item)
                        @php
                            $totalQty += $item->qty;
                            $totalHarga += $item->subtotal;
                        @endphp
                        <tr class="text-center">
                            <td>{{ $index + 1 }}</td>
                            <td class="text-start">{{ $item->sparepart->nama }}</td>
                            <td>{{ $item->qty }}</td>
                            <td>Rp {{ number_format($item->harga) }}</td>
                            <td>Rp {{ number_format($item->subtotal) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="fw-bold text-center">
                    <tr>
                        <td colspan="2">Total</td>
                        <td>{{ $totalQty }}</td>
                        <td>-</td>
                        <td>Rp {{ number_format($totalHarga) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Footer / Note --}}
    <div class="text-center mt-4">
        <p>Terima kasih atas kepercayaan Anda.</p>
        <small>Invoice ini sah tanpa tanda tangan.</small>
    </div>

    {{-- Tombol --}}
    <div class="d-flex justify-content-between mt-3">
        <a href="{{ route('kasir.transaksi.create') }}" class="btn btn-secondary">Kembali</a>
        <button onclick="window.print()" class="btn btn-primary">Cetak Invoice</button>
        <a href="{{ route('kasir.transaksi.index') }}" class="btn btn-secondary">Lihat Riwayat</a>
    </div>

</div>

{{-- CSS Print --}}
<style>
@media print {
    body * {
        visibility: hidden;
    }
    .container-fluid, .container-fluid * {
        visibility: visible;
    }
    .container-fluid {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .btn, a.btn {
        display: none;
    }
}
</style>
@endsection
