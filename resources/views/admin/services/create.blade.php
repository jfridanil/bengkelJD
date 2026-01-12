@extends('layouts.admin')

@section('title', 'Tambah Service Kendaraan')

@section('main_content')
<div class="container-fluid px-4">

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="mb-4">
    <h5 class="fw-semibold mb-0">Tambah Service Kendaraan</h5>
    <small class="text-muted">Input service kendaraan oleh admin</small>
</div>

<form method="POST" action="{{ route('admin.services.store') }}">
@csrf

<div class="card shadow-sm border-0">
<div class="card-body">

{{-- ================= KENDARAAN ================= --}}
<div class="mb-4">
    <label class="form-label fw-semibold">Kendaraan</label>
    <select name="kendaraan_id" class="form-select form-select-sm" required>
        <option value="">Pilih Kendaraan</option>
        @foreach($kendaraans as $k)
            <option value="{{ $k->id }}">
                {{ $k->plate_number }} - {{ $k->brand }} {{ $k->type }}
            </option>
        @endforeach
    </select>
</div>

{{-- ================= SERVICE ================= --}}
<div class="mb-4">
<table class="table table-bordered align-middle mb-0">
<thead class="table-light small text-uppercase">
<tr>
    <th>Jenis Service</th>
    <th width="150">Biaya</th>
    <th width="70" class="text-center">Aksi</th>
</tr>
</thead>

<tbody id="service-items">

<tr class="service-row">
<td>
    <select name="service_type_id[]"
            class="form-select form-select-sm service-select"
            required>
        <option value="">Pilih Service</option>

        @foreach($serviceTypes as $s)
            <option value="{{ $s->id }}"
                data-harga="{{ $s->default_cost }}"
                data-keluhan="{{ $s->description }}">
                {{ $s->name }}
            </option>
        @endforeach
    </select>
</td>

<td class="harga text-end text-muted small">—</td>

<td class="text-center">
    <button type="button"
            class="btn btn-sm btn-outline-danger remove-row"
            disabled>
        &times;
    </button>
</td>
</tr>

</tbody>
</table>

<button type="button"
        id="add-row"
        class="btn btn-sm btn-outline-primary mt-2">
    + Tambah Service
</button>
</div>

{{-- ================= RINGKASAN ================= --}}
<div class="mt-4">
<h6 class="fw-semibold">Ringkasan</h6>
<table class="table table-sm table-bordered w-50">
<tr>
    <th>Total Service</th>
    <td id="total-item">0</td>
</tr>
<tr>
    <th>Total Biaya</th>
    <td id="total-harga">Rp 0</td>
</tr>
</table>
</div>

{{-- ================= DETAIL / KELUHAN ================= --}}
<div class="mb-3">
<label class="form-label fw-semibold">Detail Service</label>
<textarea name="complaint"
          id="complaint"
          class="form-control form-control-sm"
          rows="4"
          placeholder="Detail service akan terisi otomatis, bisa diedit manual"
          required></textarea>
</div>

{{-- ================= STATUS ================= --}}
<div class="mb-4">
<label class="form-label fw-semibold">Status Service</label>
<select name="status" class="form-select form-select-sm" required>
    <option value="pending">Pending</option>
    <option value="process">Process</option>
    <option value="complete">Complete</option>
</select>
</div>

<div class="text-end">
<button type="submit" class="btn btn-primary btn-sm px-4">
    Simpan Service
</button>
</div>

</div>
</div>
</form>
</div>

{{-- ================= SCRIPT ================= --}}
<script>
function updateSummary() {
    let totalItem = 0;
    let totalHarga = 0;
    let keluhan = [];

    document.querySelectorAll('.service-row').forEach(row => {
        const select = row.querySelector('.service-select');
        const hargaEl = row.querySelector('.harga');

        if (!select || !select.value) {
            hargaEl.textContent = '—';
            return;
        }

        const opt = select.selectedOptions[0];
        const harga = parseInt(opt.dataset.harga || 0);
        const teks  = opt.dataset.keluhan || opt.textContent;

        totalItem++;
        totalHarga += harga;

        hargaEl.textContent = 'Rp ' + harga.toLocaleString('id-ID');
        keluhan.push(totalItem + '. ' + teks);
    });

    document.getElementById('total-item').textContent = totalItem;
    document.getElementById('total-harga').textContent =
        'Rp ' + totalHarga.toLocaleString('id-ID');

    document.getElementById('complaint').value = keluhan.join('\n');
}

// onchange service
document.addEventListener('change', e => {
    if (e.target.classList.contains('service-select')) {
        updateSummary();
    }
});

// tambah baris
document.getElementById('add-row').onclick = () => {
    const tbody = document.getElementById('service-items');
    const row = tbody.querySelector('.service-row').cloneNode(true);

    row.querySelector('.service-select').value = '';
    row.querySelector('.harga').textContent = '—';
    row.querySelector('.remove-row').disabled = false;

    tbody.appendChild(row);
};

// hapus baris
document.addEventListener('click', e => {
    if (e.target.classList.contains('remove-row')) {
        e.target.closest('.service-row').remove();
        updateSummary();
    }
});
</script>

@endsection
