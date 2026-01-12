@extends('layouts.admin')

@section('main_content')
<div class="container-fluid py-4">

    {{-- Card Form --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1 fw-bold text-secondary">
                    <i class="fas fa-cogs me-2"></i> Tambah Sparepart
                </h5>
                <small class="text-muted">Isi semua data sparepart dengan benar sebelum menyimpan.</small>
            </div>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('admin.spareparts.store') }}">
                @csrf

                {{-- NAMA --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Nama Sparepart <span class="text-danger">*</span></label>
                    <input 
                        type="text" 
                        name="nama" 
                        class="form-control @error('nama') is-invalid @enderror"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama sparepart"
                        required
                    >
                    <div class="form-text">Contoh: Kampas Rem Depan, Oli Mesin 1L</div>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- STOK & HARGA SIDE BY SIDE --}}
                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                        <input 
                            type="number" 
                            name="stok" 
                            class="form-control @error('stok') is-invalid @enderror"
                            value="{{ old('stok') }}"
                            min="0"
                            placeholder="Jumlah stok"
                            required
                        >
                        <div class="form-text">Isi jumlah unit yang tersedia</div>
                        @error('stok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Harga <span class="text-danger">*</span></label>
                        <input 
                            type="number" 
                            name="harga" 
                            class="form-control @error('harga') is-invalid @enderror"
                            value="{{ old('harga') }}"
                            min="0"
                            placeholder="Harga per unit (Rp)"
                            required
                        >
                        <div class="form-text">Harga dalam Rupiah</div>
                        @error('harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- SATUAN --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Satuan</label>
                    <input 
                        type="text" 
                        name="satuan" 
                        class="form-control @error('satuan') is-invalid @enderror"
                        value="{{ old('satuan') }}"
                        placeholder="pcs / botol / liter"
                    >
                    <div class="form-text">Opsional, tuliskan satuan barang jika ada</div>
                    @error('satuan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- BUTTON ACTION --}}
                <div class="d-flex justify-content-end gap-3 mt-4">
                    <a href="{{ route('admin.spareparts.index') }}" class="btn btn-light border" data-bs-toggle="tooltip" title="Batalkan dan kembali">
                        <i class="fas fa-times me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary" data-bs-toggle="tooltip" title="Simpan data sparepart">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

{{-- Tooltip Bootstrap --}}
@push('scripts')
<script>
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
        new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>
@endpush

@endsection
