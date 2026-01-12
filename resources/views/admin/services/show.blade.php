@extends('layouts.admin')

@section('title', 'Detail Service Kendaraan')

@section('main_content')
<div class="container-fluid px-4">

    {{-- ================= HEADER BENGKEL ================= --}}
    <div class="text-center mb-4">
        <img src="{{ asset('vendor/adminlte/dist/img/logo1.png') }}" alt="Logo Bengkel" style="height:80px;">
        <h4 class="mb-0 fw-bold">Bengkel Jaya</h4>
        <small class="text-muted">
            Jl. Contoh No.123, Jakarta | Telp: 0812-3456-7890
        </small>
        <hr>
    </div>

    {{-- ================= INFO SERVICE ================= --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <p class="mb-1">
                <strong>No Service :</strong>
                SV-{{ str_pad($service->id, 6, '0', STR_PAD_LEFT) }}
            </p>
            <p class="mb-1">
                <strong>Tanggal :</strong>
                {{ $service->created_at->format('d M Y') }}
            </p>
            <p class="mb-0">
                <strong>Jam :</strong>
                {{ $service->created_at->format('H:i') }}
            </p>
        </div>

        <div class="col-md-6 text-md-end">
            <p class="mb-1">
                <strong>Kasir :</strong>
                {{ $service->user->name ?? '-' }}
            </p>
            <p class="mb-1">
                <strong>Status :</strong>
                <span class="badge bg-{{ 
                    $service->status === 'complete' ? 'success' :
                    ($service->status === 'process' ? 'warning' : 'secondary')
                }}">
                    {{ ucfirst($service->status) }}
                </span>
            </p>
        </div>
    </div>

    {{-- ================= INFO KENDARAAN ================= --}}
    <div class="card mb-4">
        <div class="card-header fw-semibold">
            Informasi Kendaraan
        </div>
        <div class="card-body">
            <table class="table table-sm table-borderless mb-0">
                <tr>
                    <td width="160">Plat Nomor</td>
                    <td width="10">:</td>
                    <td class="fw-semibold">
                        {{ $service->kendaraan->plate_number ?? '-' }}
                    </td>
                </tr>
                <tr>
                    <td>Merk / Tipe</td>
                    <td>:</td>
                    <td>
                        {{ $service->kendaraan->brand ?? '-' }}
                        {{ $service->kendaraan->type ?? '' }}
                    </td>
                </tr>
            </table>
        </div>
    </div>

    {{-- ================= TABEL SERVICE ================= --}}
    <div class="card mb-3">
        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead class="table-light text-center">
                    <tr>
                        <th width="50">No</th>
                        <th>Jenis Service</th>
                        <th width="180">Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center">1</td>
                        <td>
                            {{ $service->serviceType->name ?? '-' }}
                            <br>
                            <small class="text-muted">
                                {{ $service->serviceType->description ?? '' }}
                            </small>
                        </td>
                        <td class="text-end">
                            Rp {{ number_format($service->cost, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
                <tfoot class="fw-bold">
                    <tr>
                        <td colspan="2" class="text-end">Total</td>
                        <td class="text-end">
                            Rp {{ number_format($service->cost, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- ================= KELUHAN ================= --}}
    <div class="card mb-4">
        <div class="card-header fw-semibold">
            Keluhan Pelanggan
        </div>
        <div class="card-body">
            {{ $service->complaint }}
        </div>
    </div>

    {{-- ================= FOOTER ================= --}}
    <div class="text-center mt-4">
        <p class="mb-1">Terima kasih atas kepercayaan Anda.</p>
        <small class="text-muted">
            Nota service ini sah tanpa tanda tangan.
        </small>
    </div>

    {{-- ================= ACTION ================= --}}
    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('admin.services.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

        <button onclick="window.print()"
                class="btn btn-primary">
            Cetak Nota
        </button>
    </div>

</div>

{{-- ================= PRINT STYLE ================= --}}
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
        display: none !important;
    }
}
</style>
@endsection
