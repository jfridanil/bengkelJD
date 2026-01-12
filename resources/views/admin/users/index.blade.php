@extends('layouts.admin')

@section('main_content')
<div class="container-fluid px-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-semibold mb-0">User Management</h5>
            <small class="text-muted">Kelola data pengguna sistem</small>
        </div>
        <a href="{{ route('admin.users.create') }}"
           class="btn btn-primary btn-sm px-3">
            <i class="fas fa-plus me-1"></i> Tambah User
        </a>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- CARD TABLE --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light small text-uppercase">
                        <tr>
                            <th style="width:60px">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Tanggal Dibuat</th>
                            <th style="width:140px" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td class="text-muted">
                                {{ $loop->iteration }}
                            </td>
                            <td class="fw-semibold">
                                {{ $user->name }}
                            </td>
                            <td class="text-muted">
                                {{ $user->email }}
                            </td>
                            <td class="text-muted">
                                {{ optional($user->created_at)->format('d M Y') }}
                            </td>
                            <td class="text-center">

                                <a href="{{ route('admin.users.edit',$user) }}"
                                   class="btn btn-outline-secondary btn-sm me-1">
                                    <i class="fas fa-pen"></i>
                                </a>

                                <form action="{{ route('admin.users.destroy',$user) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Hapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>

                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Data user belum tersedia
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
