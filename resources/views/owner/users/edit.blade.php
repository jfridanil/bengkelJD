@extends('layouts.admin')

@section('main_content')
<div class="container-fluid px-4">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Edit User</h4>
        <small class="text-muted">Perbarui data pengguna sesuai kebutuhan</small>
    </div>

    {{-- CARD FORM --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show small">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('owner.users.update', $user) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama</label>
                    <input name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input name="email" value="{{ old('email', $user->email) }}" class="form-control" type="email" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Password <small class="text-muted">(opsional)</small></label>
                    <input name="password" type="password" class="form-control" placeholder="Isi jika ingin mengganti password">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="kasir" {{ $user->role === 'kasir' ? 'selected' : '' }}>Kasir</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary d-flex align-items-center">
                        <i class="fas fa-save me-2"></i> Update
                    </button>
                    <a href="{{ route('owner.users.index') }}" class="btn btn-secondary d-flex align-items-center">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
