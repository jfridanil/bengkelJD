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

    <a href="{{ Auth::user()->role === 'kasir'
        ? route('kasir.service.create')
        : route('admin.services.create') }}"
       class="btn btn-sm btn-primary">
        + Tambah Service
    </a>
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
    <th width="120" class="text-center">Aksi</th>
</tr>
</thead>

<tbody>
@forelse($services as $i => $service)
<tr>

<td class="text-muted">{{ $i + 1 }}</td>

{{-- TANGGAL --}}
<td>
    {{ optional($service->service_date ?? $service->created_at)->format('d M Y') }}
    <br>
    <small class="text-muted">
        {{ optional($service->created_at)->format('H:i') }}
    </small>
</td>

{{-- KENDARAAN --}}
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

{{-- JENIS SERVICE --}}
<td>
    @if($service->serviceType)
        <span class="fw-semibold">
            {{ $service->serviceType->name }}
        </span>
    @else
        <span class="text-muted fst-italic">
            Tidak dipilih
        </span>
    @endif
</td>

{{-- BIAYA --}}
<td class="text-end fw-semibold">
    Rp {{ number_format($service->cost ?? 0, 0, ',', '.') }}
</td>

{{-- STATUS --}}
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

{{-- KASIR --}}
<td>
    {{ $service->user->name ?? '-' }}
</td>

{{-- AKSI --}}
<td class="text-center">
<div class="d-flex justify-content-center gap-1">

<a href="{{ Auth::user()->role === 'kasir'
        ? route('kasir.service.show', $service->id)
        : route('admin.services.show', $service->id) }}"
   class="btn btn-sm btn-info shadow-sm"
   title="Detail">
    <i class="fas fa-eye"></i>
</a>

<a href="{{ Auth::user()->role === 'kasir'
        ? route('kasir.service.show', $service->id)
        : route('admin.services.show', $service->id) }}"
   target="_blank"
   class="btn btn-sm btn-secondary shadow-sm"
   title="Cetak">
    <i class="fas fa-print"></i>
</a>

</div>
</td>

</tr>
@empty
<tr>
<td colspan="8" class="text-center text-muted py-4">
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
