@extends('adminlte::page')

@section('title', 'Edit Service Kendaraan')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h1 class="m-0 text-dark">Edit Service Kendaraan</h1>
    <small class="text-muted">Manajemen Service</small>
</div>
@stop

@section('content')
<div class="container-fluid px-3">

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <h6 class="mb-0 fw-semibold text-primary">
                <i class="fas fa-tools me-1"></i> Informasi Service
            </h6>
        </div>

        <div class="card-body">

            {{-- Error Validation --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.services.update', $service->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">

                    {{-- Kendaraan --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Kendaraan <span class="text-danger">*</span>
                        </label>
                        <select name="kendaraan_id" class="form-control" required>
                            <option value="">-- Pilih Kendaraan --</option>
                            @foreach ($kendaraans as $kendaraan)
                                <option value="{{ $kendaraan->id }}"
                                    {{ $service->kendaraan_id == $kendaraan->id ? 'selected' : '' }}>
                                    {{ $kendaraan->nomor_polisi ?? '-' }} - {{ $kendaraan->nama ?? 'Kendaraan' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Jenis Service (WAJIB ADA) --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Jenis Service <span class="text-danger">*</span>
                        </label>
                        <select name="service_type_id" class="form-control" required>
                            <option value="">-- Pilih Jenis Service --</option>
                            @foreach ($serviceTypes as $type)
                                <option value="{{ $type->id }}"
                                    {{ $service->service_type_id == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="row">

                    {{-- Tanggal Service --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Tanggal Service <span class="text-danger">*</span>
                        </label>
                        <input type="date"
                               name="service_date"
                               class="form-control"
                               value="{{ \Carbon\Carbon::parse($service->service_date)->format('Y-m-d') }}"
                               required>
                    </div>

                    {{-- Status --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Status <span class="text-danger">*</span>
                        </label>
                        <select name="status" class="form-control" required>
                            <option value="pending" {{ $service->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="process" {{ $service->status == 'process' ? 'selected' : '' }}>Process</option>
                            <option value="complete" {{ $service->status == 'complete' ? 'selected' : '' }}>Complete</option>
                        </select>
                    </div>

                </div>

                {{-- Keluhan --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Keluhan <span class="text-danger">*</span>
                    </label>
                    <textarea name="complaint"
                              class="form-control"
                              rows="3"
                              required>{{ $service->complaint }}</textarea>
                </div>

                {{-- Biaya (readonly karena di-set dari service type) --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Biaya (Rp)
                    </label>
                    <input type="number"
                           class="form-control"
                           value="{{ $service->cost }}"
                           readonly>
                </div>

                {{-- Action --}}
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Service
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@stop
