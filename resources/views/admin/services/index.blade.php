@extends('layouts.admin')

@section('title', 'Service Kendaraan')

@section('main_content')
<div class="container-fluid px-4">

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-semibold mb-0">Data Service Kendaraan</h5>
            <small class="text-muted">
                Riwayat transaksi service kendaraan
            </small>
        </div>

        <a href="{{ route('admin.services.export.pdf') }}"
           class="btn btn-sm btn-danger">
            Export PDF
        </a>


        {{-- <a href="{{ route('admin.services.create') }}"
           class="btn btn-sm btn-primary">
            + Tambah Service
        </a> --}}
    </div>

    {{-- TABLE --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase">
                        <tr>
                            <th width="40">No</th>
                            <th>Tanggal</th>
                            <th>Kendaraan</th>
                            <th>Jenis Service</th>
                            <th class="text-end">Biaya</th>
                            <th>Status</th>
                            <th>Kasir</th>
                            <th width="110" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($services as $i => $service)
                        <tr>
                            <td class="text-muted">{{ $i + 1 }}</td>

                            <td>
                                {{ $service->created_at->format('d M Y') }}
                                <br>
                                <small class="text-muted">
                                    {{ $service->created_at->format('H:i') }}
                                </small>
                            </td>

                            <td>
                                <span class="fw-semibold">
                                    {{ $service->kendaraan->plate_number ?? '-' }}
                                </span>
                                <br>
                                <small class="text-muted">
                                    {{ $service->kendaraan->brand ?? '' }}
                                    {{ $service->kendaraan->type ?? '' }}
                                </small>
                            </td>

                            <td>
                                {{ $service->serviceType->name ?? '-' }}
                            </td>

                            <td class="text-end fw-semibold">
                                Rp {{ number_format($service->cost, 0, ',', '.') }}
                            </td>

                            <td>
                                @php
                                    $badge = match($service->status){
                                        'pending'  => 'secondary',
                                        'process'  => 'warning',
                                        'complete' => 'success',
                                        default    => 'dark'
                                    };
                                @endphp

                                <span class="badge bg-{{ $badge }}">
                                    {{ ucfirst($service->status) }}
                                </span>
                            </td>

                            <td>
                                {{ $service->user->name ?? '-' }}
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('admin.services.edit', $service->id) }}"
                                       class="btn btn-sm btn-outline-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.services.show', $service->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus data service ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8"
                                class="text-center text-muted py-4">
                                Belum ada data service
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
