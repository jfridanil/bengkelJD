@extends('layouts.admin')

@section('title', 'Profile')

@section('main_content')
<div class="container-fluid px-4">

    {{-- HEADER --}}
    <div class="mb-4">
        <h5 class="fw-semibold mb-0">Profile Saya</h5>
        <small class="text-muted">Kelola informasi akun</small>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" placeholder="Nama pengguna" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" placeholder="email@example.com" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input type="password" class="form-control" placeholder="********" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" class="form-control" placeholder="********" disabled>
            </div>

            <div class="text-end">
                <button class="btn btn-secondary" disabled>
                    Simpan Perubahan
                </button>
            </div>

        </div>
    </div>

</div>
@endsection
