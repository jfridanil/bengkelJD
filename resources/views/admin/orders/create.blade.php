@extends('layouts.admin')

@section('main_content')
<div class="container-fluid px-4">

    {{-- ================= HEADER ================= --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-semibold mb-0">Order Management</h5>
            <small class="text-muted">
                Daftar seluruh transaksi penjualan yang tercatat di sistem
            </small>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary btn-sm px-3"
                    data-bs-toggle="modal"
                    data-bs-target="#addOrderModal">
                <i class="fas fa-plus me-1"></i> Order Baru
            </button>

            <a href="{{ route('admin.orders.export.pdf') }}"
               class="btn btn-danger btn-sm px-3">
                <i class="fas fa-file-pdf me-1"></i> Export PDF
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success small">
            <i class="fas fa-check-circle me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- ================= TABLE ================= --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase small">
                    <tr>
                        <th style="width:60px">No</th>
                        <th>Order Code</th>
                        <th>Kasir</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Tanggal</th>
                        <th class="text-center" style="width:140px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td class="text-muted">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $order->order_code ?? '—' }}</td>
                        <td>{{ $order->user->name ?? '-' }}</td>
                        <td>{{ $order->pelanggan->nama ?? '—' }}</td>
                        <td>
                            <span class="badge bg-success-subtle text-success fw-semibold">
                                Rp {{ number_format($order->total) }}
                            </span>
                        </td>
                        <td>
                            <div class="small">
                                {{ $order->created_at->format('d M Y') }}<br>
                                <span class="text-muted">
                                    {{ $order->created_at->format('H:i') }}
                                </span>
                            </div>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.orders.show', $order->id) }}"
                               class="btn btn-outline-info btn-sm"
                               title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Tidak ada data order
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ================= MODAL ADD ORDER ================= --}}
<div class="modal fade" id="addOrderModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">

            <form method="POST" action="{{ route('admin.orders.store') }}">
                @csrf

                <div class="modal-header">
                    <h6 class="modal-title fw-semibold">
                        <i class="fas fa-cart-plus me-1"></i> Create Order
                    </h6>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    {{-- ORDER INFO --}}
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body">
                            <h6 class="fw-semibold mb-3">Order Information</h6>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Pelanggan</label>
                                    <input type="text"
                                           class="form-control form-control-sm pelanggan-input"
                                           list="pelanggan-list"
                                           placeholder="Ketik nama pelanggan"
                                           required>
                                    <input type="hidden" name="pelanggan_id" class="pelanggan-id">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Tanggal</label>
                                    <input type="text"
                                           class="form-control form-control-sm"
                                           value="{{ now()->format('d M Y H:i') }}"
                                           disabled>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ITEMS --}}
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h6 class="fw-semibold mb-3">Order Items</h6>

                            <table class="table table-bordered align-middle mb-0">
                                <thead class="table-light small text-uppercase">
                                    <tr>
                                        <th>Sparepart</th>
                                        <th>Stok</th>
                                        <th>Qty</th>
                                        <th>Harga</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody id="order-items">
                                    <tr>
                                        <td>
                                            <input type="text"
                                                   class="form-control form-control-sm sparepart-input"
                                                   list="sparepart-list"
                                                   required>
                                            <input type="hidden" name="sparepart_id[]" class="sparepart-id">
                                        </td>
                                        <td class="stok text-center text-muted">—</td>
                                        <td>
                                            <input type="number"
                                                   name="qty[]"
                                                   class="form-control form-control-sm qty-input"
                                                   min="1"
                                                   required>
                                        </td>
                                        <td class="harga text-end text-muted">—</td>
                                        <td class="subtotal text-end text-muted">—</td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="row mt-3">
                                <div class="col-md-6 text-muted small">
                                    Pastikan data pesanan sudah benar
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-sm table-borderless mb-0">
                                        <tr>
                                            <th class="text-end">Total Item</th>
                                            <td class="text-end" id="total-item">0</td>
                                        </tr>
                                        <tr>
                                            <th class="text-end">Total Harga</th>
                                            <td class="text-end fw-semibold" id="total-harga">Rp 0</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-outline-secondary btn-sm"
                            data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button class="btn btn-primary btn-sm px-4">
                        <i class="fas fa-save me-1"></i> Simpan Order
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- ================= DATA LIST ================= --}}
<datalist id="pelanggan-list">
@foreach($pelanggan as $p)
    <option value="{{ $p->nama }}" data-id="{{ $p->id }}"></option>
@endforeach
</datalist>

<datalist id="sparepart-list">
@foreach($sparepart as $s)
    <option value="{{ $s->nama }}"
            data-id="{{ $s->id }}"
            data-stok="{{ $s->stok }}"
            data-harga="{{ $s->harga }}">
    </option>
@endforeach
</datalist>

{{-- ================= SCRIPT (SAMA DENGAN CREATE) ================= --}}
<script>
document.addEventListener('change', function(e){

    if(e.target.classList.contains('pelanggan-input')){
        const opt = document.querySelector(`#pelanggan-list option[value="${e.target.value}"]`);
        document.querySelector('.pelanggan-id').value = opt ? opt.dataset.id : '';
    }

    if(e.target.classList.contains('sparepart-input')){
        const row = e.target.closest('tr');
        const opt = document.querySelector(`#sparepart-list option[value="${e.target.value}"]`);

        if(opt){
            row.querySelector('.sparepart-id').value = opt.dataset.id;
            row.querySelector('.stok').textContent = opt.dataset.stok;
            row.querySelector('.harga').textContent =
                'Rp ' + Number(opt.dataset.harga).toLocaleString('id-ID');
        }
    }

    if(e.target.classList.contains('qty-input')){
        updateSubtotal(e.target.closest('tr'));
    }
});

function updateSubtotal(row){
    const qty = parseInt(row.querySelector('.qty-input').value || 0);
    const harga = parseInt(row.querySelector('.harga').textContent.replace(/\D/g,'')) || 0;
    const subtotal = qty * harga;

    row.querySelector('.subtotal').textContent =
        subtotal ? 'Rp ' + subtotal.toLocaleString('id-ID') : '—';

    updateSummary();
}

function updateSummary(){
    let item = 0, total = 0;

    document.querySelectorAll('#order-items tr').forEach(row => {
        item += parseInt(row.querySelector('.qty-input').value || 0);
        total += parseInt(row.querySelector('.subtotal').textContent.replace(/\D/g,'')) || 0;
    });

    document.getElementById('total-item').textContent = item;
    document.getElementById('total-harga').textContent =
        'Rp ' + total.toLocaleString('id-ID');
}
</script>
@endsection
