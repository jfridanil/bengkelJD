@extends('layouts.admin')

@section('title', 'Transaksi')

@section('main_content')
<div class="container-fluid px-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="mb-4">
        <h5 class="fw-semibold mb-0">Transaksi Penjualan Sparepart</h5>
        <small class="text-muted">Input transaksi oleh kasir</small>
    </div>

    <form method="POST" action="{{ route('kasir.transaksi.store') }}">
        @csrf

        <div class="card shadow-sm border-0">
            <div class="card-body">

                {{-- ================= PELANGGAN ================= --}}
                <div class="mb-4 position-relative">
                    <label class="form-label fw-semibold">Pelanggan</label>

                    <input type="text"
                           name="pelanggan_nama"
                           class="form-control form-control-sm pelanggan-input"
                           placeholder="Ketik nama pelanggan"
                           autocomplete="off"
                           required>

                    <input type="hidden" name="pelanggan_id" class="pelanggan-id">

                    <div class="dropdown-menu pelanggan-suggest w-100 shadow-sm"></div>
                </div>

                {{-- ================= TABEL TRANSAKSI ================= --}}
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th>Sparepart</th>
                                <th>Stok</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                                <th width="50">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="order-items">
                            <tr>
                                <td class="position-relative">
                                    <input type="text"
                                           name="sparepart_nama[]"
                                           class="form-control form-control-sm sparepart-input"
                                           placeholder="Ketik sparepart"
                                           autocomplete="off"
                                           required>

                                    <input type="hidden" name="sparepart_id[]" class="sparepart-id">

                                    <div class="dropdown-menu sparepart-suggest w-100 shadow-sm"></div>
                                </td>

                                <td class="stok text-center small text-muted">—</td>

                                <td>
                                    <input type="number"
                                           name="qty[]"
                                           class="form-control form-control-sm qty-input"
                                           min="1"
                                           required>
                                </td>

                                <td class="harga text-end small text-muted">—</td>
                                <td class="subtotal text-end small text-muted">—</td>

                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-danger remove-row">&times;</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="add-row">
                        Tambah Item
                    </button>
                </div>

                {{-- ================= RINGKASAN ================= --}}
                <div class="mt-4">
                    <h6>Ringkasan Transaksi</h6>
                    <table class="table table-sm table-bordered w-50">
                        <tr>
                            <th>Total Item</th>
                            <td id="total-item">0</td>
                        </tr>
                        <tr>
                            <th>Total Harga</th>
                            <td id="total-harga">Rp 0</td>
                        </tr>
                    </table>
                </div>

                {{-- ================= NOTA ================= --}}
                <div class="mt-4" id="nota-preview" style="display:none;border:1px dashed #ccc;padding:15px;background:#f9f9f9;">
                    <table class="table table-sm table-borderless" id="nota-items"></table>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total Item:</strong> <span id="nota-total-item">0</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <strong>Total Harga:</strong> <span id="nota-total-harga">Rp 0</span>
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-primary btn-sm px-4">Simpan Transaksi</button>
                </div>

            </div>
        </div>
    </form>
</div>

{{-- ================= SCRIPT ================= --}}
<script>
const pelanggan = [
@foreach($pelanggan as $p)
{ id:"{{ $p->id }}", nama:"{{ $p->nama }}" },
@endforeach
];

const spareparts = [
@foreach($sparepart as $s)
{ id:"{{ $s->id }}", nama:"{{ $s->nama }}", stok:{{ $s->stok }}, harga:{{ $s->harga }} },
@endforeach
];

/* ===== PELANGGAN ===== */
document.addEventListener('input', e => {
    if(!e.target.classList.contains('pelanggan-input')) return;

    const input = e.target;
    const box = document.querySelector('.pelanggan-suggest');
    box.innerHTML = '';

    const key = input.value.toLowerCase();
    if(!key){ box.classList.remove('show'); return; }

    pelanggan.filter(p => p.nama.toLowerCase().includes(key)).forEach(p => {
        const item = document.createElement('button');
        item.type = 'button';
        item.className = 'dropdown-item small';
        item.textContent = p.nama;
        item.onclick = () => {
            input.value = p.nama;
            document.querySelector('.pelanggan-id').value = p.id;
            box.classList.remove('show');
        };
        box.appendChild(item);
    });

    box.classList.add('show');
});

/* ===== SPAREPART ===== */
document.addEventListener('input', e => {
    if(!e.target.classList.contains('sparepart-input')) return;

    const input = e.target;
    const row = input.closest('tr');
    const box = row.querySelector('.sparepart-suggest');
    box.innerHTML = '';

    const key = input.value.toLowerCase();
    if(!key){ box.classList.remove('show'); return; }

    spareparts.filter(s => s.nama.toLowerCase().includes(key)).forEach(s => {
        const item = document.createElement('button');
        item.type = 'button';
        item.className = 'dropdown-item small d-flex justify-content-between';
        item.innerHTML = `<span>${s.nama}</span><span class="text-muted">Stok ${s.stok}</span>`;
        item.onclick = () => {
            input.value = s.nama;
            row.querySelector('.sparepart-id').value = s.id;
            row.querySelector('.stok').textContent = s.stok;
            row.dataset.harga = s.harga;
            row.querySelector('.harga').textContent =
                'Rp ' + s.harga.toLocaleString('id-ID');
            box.classList.remove('show');
            updateRow(row);
        };
        box.appendChild(item);
    });

    box.classList.add('show');
});

/* ===== GLOBAL ===== */
document.addEventListener('click', e => {
    if(!e.target.closest('.position-relative')){
        document.querySelectorAll('.dropdown-menu').forEach(d => d.classList.remove('show'));
    }
});

document.getElementById('add-row').onclick = () => {
    const row = document.querySelector('#order-items tr').cloneNode(true);
    row.querySelectorAll('input').forEach(i => i.value = '');
    row.querySelectorAll('.stok,.harga,.subtotal').forEach(e => e.textContent='—');
    document.getElementById('order-items').appendChild(row);
};

document.addEventListener('click', e => {
    if(e.target.classList.contains('remove-row')){
        const rows = document.querySelectorAll('#order-items tr');
        if(rows.length > 1) e.target.closest('tr').remove();
        updateSummary(); updateNota();
    }
});

document.addEventListener('input', e => {
    if(e.target.classList.contains('qty-input')){
        updateRow(e.target.closest('tr'));
    }
});

function updateRow(row){
    const harga = parseInt(row.dataset.harga || 0);
    const qty = parseInt(row.querySelector('.qty-input').value || 0);
    const subtotal = harga * qty;

    row.querySelector('.subtotal').textContent =
        subtotal ? 'Rp ' + subtotal.toLocaleString('id-ID') : '—';

    updateSummary();
    updateNota();
}

function updateSummary(){
    let totalItem=0, totalHarga=0;
    document.querySelectorAll('#order-items tr').forEach(r=>{
        const qty=parseInt(r.querySelector('.qty-input').value||0);
        const sub=parseInt((r.querySelector('.subtotal').textContent||'').replace(/\D/g,''))||0;
        totalItem+=qty; totalHarga+=sub;
    });
    document.getElementById('total-item').textContent=totalItem;
    document.getElementById('total-harga').textContent='Rp '+totalHarga.toLocaleString('id-ID');
}

function updateNota(){
    const nota=document.getElementById('nota-items');
    nota.innerHTML='';
    let ti=0, th=0;
    document.querySelectorAll('#order-items tr').forEach((r,i)=>{
        const nama=r.querySelector('.sparepart-input').value;
        const qty=parseInt(r.querySelector('.qty-input').value||0);
        const sub=parseInt((r.querySelector('.subtotal').textContent||'').replace(/\D/g,''))||0;
        if(nama && qty){
            nota.innerHTML+=`
            <tr>
                <td>${i+1}. ${nama}</td>
                <td>${qty}</td>
                <td class="text-end">Rp ${sub.toLocaleString('id-ID')}</td>
            </tr>`;
            ti+=qty; th+=sub;
        }
    });
    document.getElementById('nota-total-item').textContent=ti;
    document.getElementById('nota-total-harga').textContent='Rp '+th.toLocaleString('id-ID');
    document.getElementById('nota-preview').style.display=ti?'block':'none';
}
</script>

<style>
.dropdown-menu{
    max-height:220px;
    overflow:auto;
}
.dropdown-item:hover{
    background:#e9f2ff;
}
</style>
@stop
