@extends('layouts.admin')

@section('main_content')
<div class="container-fluid px-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="mb-0 fw-semibold">Order Management</h5>
            <small class="text-muted">
                Daftar seluruh transaksi penjualan yang tercatat di sistem
            </small>
        </div>
        {{-- <a href="{{ route('admin.orders.create') }}" class="btn btn-primary btn-sm px-3">
            <i class="fas fa-plus me-1"></i> Order Baru
        </a> --}}
        <a href="{{ route('admin.orders.export.pdf') }}"
            class="btn btn-danger btn-sm px-3">
            Export PDF
        </a>

    </div>

    @if(session('success'))
        <div class="alert alert-success small">
            <i class="fas fa-check-circle me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase small">
                    <tr>
                        <th style="width:60px">No</th>
                        <th>Order Code</th>
                        <th>Kasir</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Tanggal</th>
                        <th class="text-center" style="width:140px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td class="text-muted">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">
                            {{ $order->order_code ?? '—' }}
                        </td>
                        <td>{{ $order->user->name ?? '-' }}</td>
                        <td>{{ $order->pelanggan->nama ?? '—' }}</td>
                        <td>
                            <span class="badge bg-success-subtle text-success fw-semibold">
                                Rp {{ number_format($order->total) }}
                            </span>
                        </td>
                        <td>
                            <div class="small">
                                {{ $order->created_at->format('d M Y') }}<br>
                                <span class="text-muted">
                                    {{ $order->created_at->format('H:i') }}
                                </span>
                            </div>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.orders.show', $order->id) }}"
                               class="btn btn-outline-info btn-sm me-1"
                               title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>

                            <form action="{{ route('admin.orders.destroy', $order->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus order ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm"
                                        title="Hapus Order">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Tidak ada data order
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
