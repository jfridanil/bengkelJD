@extends('layouts.admin')

@section('main_content')
<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-semibold mb-0">Kasir Dashboard</h4>
            <small class="text-muted">Point of Sales Overview</small>
        </div>
        <i class="fas fa-cash-register fa-2x text-secondary"></i>
    </div>

    {{-- STAT CARDS --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small text-uppercase">
                            Transaksi Hari Ini
                        </div>
                        <div class="fs-4 fw-semibold">
                            0
                        </div>
                    </div>
                    <i class="fas fa-receipt fs-4 text-secondary"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small text-uppercase">
                            Pendapatan
                        </div>
                        <div class="fs-4 fw-semibold">
                            Rp 0
                        </div>
                    </div>
                    <i class="fas fa-wallet fs-4 text-secondary"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small text-uppercase">
                            Cash
                        </div>
                        <div class="fs-4 fw-semibold">
                            Rp 0
                        </div>
                    </div>
                    <i class="fas fa-money-bill-wave fs-4 text-secondary"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small text-uppercase">
                            Non Cash
                        </div>
                        <div class="fs-4 fw-semibold">
                            Rp 0
                        </div>
                    </div>
                    <i class="fas fa-credit-card fs-4 text-secondary"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- MAIN CONTENT --}}
    <div class="row g-3">

        {{-- FORM --}}
        <div class="col-xl-8 col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">
                    <i class="fas fa-shopping-cart me-2"></i>Input Transaksi
                </div>

                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label small text-muted">
                                Nama Pelanggan
                            </label>
                            <input type="text" class="form-control" placeholder="Nama pelanggan">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small text-muted">
                                No Kendaraan
                            </label>
                            <input type="text" class="form-control" placeholder="B 1234 XYZ">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small text-muted">
                                Layanan
                            </label>
                            <select class="form-select">
                                <option selected disabled>Pilih layanan</option>
                                <option>Cuci Mobil</option>
                                <option>Servis Ringan</option>
                                <option>Ganti Oli</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small text-muted">
                                Metode Pembayaran
                            </label>
                            <select class="form-select">
                                <option selected disabled>Pilih metode</option>
                                <option>Cash</option>
                                <option>QRIS</option>
                                <option>Transfer</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label small text-muted">
                                Catatan
                            </label>
                            <textarea class="form-control" rows="2" placeholder="Catatan tambahan"></textarea>
                        </div>

                    </div>
                </div>

                <div class="card-footer bg-white text-end">
                    <button class="btn btn-outline-secondary btn-sm">
                        Reset
                    </button>
                    <button class="btn btn-primary btn-sm">
                        Proses Transaksi
                    </button>
                </div>
            </div>
        </div>

        {{-- SUMMARY --}}
        <div class="col-xl-4 col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">
                    <i class="fas fa-info-circle me-2"></i>Ringkasan
                </div>

                <div class="card-body">
                    <table class="table table-sm mb-0">
                        <tr>
                            <td class="text-muted">Subtotal</td>
                            <td class="text-end fw-semibold">Rp 0</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Diskon</td>
                            <td class="text-end fw-semibold">Rp 0</td>
                        </tr>
                        <tr class="border-top">
                            <td class="fw-semibold">Total</td>
                            <td class="text-end fw-semibold fs-5">Rp 0</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
