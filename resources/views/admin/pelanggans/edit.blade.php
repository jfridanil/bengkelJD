@extends('layouts.admin')

@section('main_content')
<div class="container-fluid px-4">

    <h5 class="mb-3 fw-semibold">Edit Pelanggan</h5>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="POST"
                  action="{{ route('admin.pelanggans.update', $pelanggan) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Pelanggan</label>
                    <input
                        name="nama"
                        value="{{ old('nama', $pelanggan->nama) }}"
                        class="form-control @error('nama') is-invalid @enderror"
                        required
                    >
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email (Opsional)</label>
                    <input
                        name="email"
                        type="email"
                        value="{{ old('email', $pelanggan->email) }}"
                        class="form-control @error('email') is-invalid @enderror"
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">No. Telepon</label>
                    <input
                        name="telepon"
                        value="{{ old('telepon', $pelanggan->telepon) }}"
                        class="form-control @error('telepon') is-invalid @enderror"
                        required
                    >
                    @error('telepon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea
                        name="alamat"
                        rows="3"
                        class="form-control @error('alamat') is-invalid @enderror"
                    >{{ old('alamat', $pelanggan->alamat) }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update
                    </button>

                    <a href="{{ route('admin.pelanggans.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
