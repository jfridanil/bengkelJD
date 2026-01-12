@extends('layouts.admin')

@section('main_content')
<div class="container-fluid">
    <h5 class="mb-3">Edit User</h5>

    <form method="POST" action="{{ route('admin.users.update',$user) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama</label>
            <input name="name" value="{{ $user->name }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input name="email" value="{{ $user->email }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Password (opsional)</label>
            <input name="password" type="password" class="form-control">
        </div>

        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control" required>
                <option value="admin">Admin</option>
                <option value="kasir">Kasir</option>
            </select>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

@if ($errors->any())
    <pre>{{ $errors }}</pre>
@endif
@endsection
