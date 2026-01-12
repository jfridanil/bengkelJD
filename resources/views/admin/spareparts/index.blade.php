@extends('layouts.admin')

@section('main_content')
<div class="container-fluid px-4 py-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-semibold mb-0">Data Sparepart</h4>

        <div class="d-flex gap-3">
            <a href="{{ route('admin.spareparts.export.pdf') }}"
            class="btn btn-danger btn-sm px-1">
                <i class="fas fa-file-pdf me-1"></i> Export PDF
            </a>

            <a href="{{ route('admin.spareparts.create') }}"
            class="btn btn-primary btn-sm px-1">
                <i class="fas fa-plus me-1"></i> Tambah Sparepart
            </a>
        </div>
    </div>


    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Satuan</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($spareparts as $sparepart)
                    <tr>
                        <td>{{ $sparepart->kode }}</td>
                        <td>{{ $sparepart->nama }}</td>
                        <td>{{ $sparepart->stok }}</td>
                        <td class="text-success fw-semibold">
                            Rp {{ number_format($sparepart->harga,0,',','.') }}
                        </td>
                        <td>{{ $sparepart->satuan ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.spareparts.edit', $sparepart->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('admin.spareparts.destroy', $sparepart->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Data sparepart belum tersedia
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
