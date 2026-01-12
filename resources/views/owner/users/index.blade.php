@extends('layouts.admin')

@section('main_content')
<div class="container-fluid px-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="fas fa-users text-primary me-2"></i>User Management
            </h4>
            <small class="text-muted">
                Kelola akun pengguna sistem dengan aman
            </small>
        </div>

        <button class="btn btn-primary btn-sm shadow-sm"
                data-bs-toggle="modal"
                data-bs-target="#addUserModal">
            <i class="fas fa-user-plus me-1"></i> Tambah User
        </button>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small shadow-sm">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- CARD TABLE --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-uppercase text-muted small">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Dibuat</th>
                            <th class="text-center" width="130">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td class="text-muted">{{ $loop->iteration }}</td>

                            <td class="fw-semibold">
                                <i class="fas fa-user-circle text-secondary me-1"></i>
                                {{ $user->name }}
                            </td>

                            <td class="text-muted">
                                <i class="fas fa-envelope me-1"></i>{{ $user->email }}
                            </td>

                            <td>
                                @if($user->role === 'admin')
                                    <span>
                                        <i class="fas fa-shield-alt me-1"></i>Admin
                                    </span>
                                @else
                                    <span>
                                        <i class="fas fa-cash-register me-1"></i>Kasir
                                    </span>
                                @endif
                            </td>

                            <td class="text-muted">
                                <i class="fas fa-calendar-alt me-1"></i>
                                {{ $user->created_at->format('d M Y') }}
                            </td>

                            <td class="text-center">

                                {{-- EDIT --}}
                                <button class="btn btn-outline-secondary btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editUserModal{{ $user->id }}"
                                        title="Edit User">
                                    <i class="fas fa-pen"></i>
                                </button>

                                {{-- DELETE --}}
                                <form action="{{ route('owner.users.destroy', $user) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Hapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm" title="Hapus User">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>

                            </td>
                        </tr>

                        {{-- MODAL EDIT --}}
                        <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">

                                    <form method="POST" action="{{ route('owner.users.update', $user) }}">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header bg-light">
                                            <h5 class="modal-title">
                                                <i class="fas fa-user-edit text-primary me-2"></i>Edit User
                                            </h5>
                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">

                                            <div class="mb-3">
                                                <label class="form-label">Nama</label>
                                                <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">
                                                    Password <small class="text-muted">(opsional)</small>
                                                </label>
                                                <input type="password" name="password" class="form-control">
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Role</label>
                                                <select name="role" class="form-select">
                                                    <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
                                                    <option value="kasir" {{ $user->role=='kasir'?'selected':'' }}>Kasir</option>
                                                </select>
                                            </div>

                                        </div>

                                        <div class="modal-footer">
                                            <button class="btn btn-primary">
                                                <i class="fas fa-save me-1"></i>Update
                                            </button>
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">
                                                Batal
                                            </button>
                                        </div>

                                    </form>

                                </div>
                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="fas fa-info-circle me-2"></i>Data user belum tersedia
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH USER --}}
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <form method="POST" action="{{ route('owner.users.store') }}">
                @csrf

                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="fas fa-user-plus text-primary me-2"></i>Tambah User
                    </h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input class="form-control mb-3" name="name" placeholder="Nama Lengkap" required>
                    <input class="form-control mb-3" name="email" placeholder="Email" required>
                    <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
                    <select class="form-select" name="role">
                        <option value="admin">Admin</option>
                        <option value="kasir">Kasir</option>
                    </select>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Simpan
                    </button>
                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
