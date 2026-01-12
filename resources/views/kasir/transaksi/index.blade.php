@extends('layouts.admin')

@section('main_content')
<div class="container-fluid px-4 py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0 text-secondary">Transaksi Kasir</h4>
            <small class="text-muted">Riwayat transaksi penjualan</small>
        </div>
        <a href="{{ route('kasir.transaksi.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus me-1"></i> Transaksi Baru
        </a>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th>No</th>
                            <th>Invoice</th>
                            <th>Pelanggan</th>
                            <th>Kasir</th>
                            <th class="text-end">Total</th>
                            <th>Tanggal</th>
                            <th width="140">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $index => $order)
                            <tr class="text-center">
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ sprintf('%06d', $order->id) }}</td>
                                <td>{{ $order->pelanggan->nama ?? 'Umum' }}</td>
                                <td>{{ $order->user->name }}</td>
                                <td class="text-end fw-bold">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </td>
                                <td>{{ $order->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('kasir.transaksi.show', $order->id) }}"
                                       class="btn btn-sm btn-info shadow-sm mb-1" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('kasir.transaksi.show', $order->id) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-secondary shadow-sm mb-1" title="Cetak">
                                        <i class="fas fa-print"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada transaksi
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- Optional: Custom minimal styling --}}
<style>
.table-striped > tbody > tr:nth-of-type(odd) {
    background-color: #f8f9fa;
}
.table-hover > tbody > tr:hover {
    background-color: #e9ecef;
}
</style>
@endsection
