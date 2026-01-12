@extends('layouts.admin')

@section('main_content')
<div class="container-fluid px-4 py-3">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-semibold mb-1">Kasir Dashboard</h4>
            <small class="text-muted">Point of Sales Overview</small>
        </div>
        <div class="icon-box">
            <i class="fas fa-cash-register"></i>
        </div>
    </div>

    {{-- STAT CARDS --}}
    <div class="row g-3 mb-4">
        @php
            $cards = [
                ['title'=>'Transaksi Hari Ini','value'=>$totalTransaksi,'icon'=>'fa-receipt','color'=>'primary'],
                ['title'=>'Pendapatan Hari Ini','value'=>'Rp '.number_format($totalPendapatan,0,',','.'),'icon'=>'fa-wallet','color'=>'success'],
                ['title'=>'Total Service','value'=>$serviceHariIni->count(),'icon'=>'fa-wrench','color'=>'warning'],
                ['title'=>'Total Order','value'=>$orderHariIni->count(),'icon'=>'fa-shopping-cart','color'=>'info'],
                ['title'=>'Service Pending','value'=>$serviceHariIni->where('status','pending')->count(),'icon'=>'fa-hourglass-half','color'=>'secondary'],
                ['title'=>'Order Terbesar','value'=>'Rp '.number_format(optional($orderHariIni->sortByDesc('total')->first())->total ?? 0,0,',','.'),'icon'=>'fa-star','color'=>'danger'],
            ];
        @endphp

        @foreach($cards as $c)
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">{{ $c['title'] }}</div>
                        <div class="fs-5 fw-semibold">{{ $c['value'] }}</div>
                    </div>
                    <div class="stat-icon bg-{{ $c['color'] }} text-white">
                        <i class="fas {{ $c['icon'] }}"></i>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- TRANSAKSI SERVICE HARI INI --}}
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">
                    <i class="fas fa-wrench me-2 text-secondary"></i>
                    Service Hari Ini
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-sm mb-0 table-hover align-middle">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th width="100">Waktu</th>
                                <th>Kendaraan</th>
                                <th>Layanan</th>
                                <th class="text-end">Biaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($serviceHariIni as $s)
                            <tr>
                                <td>{{ $s->created_at->format('H:i') }}</td>
                                <td>{{ $s->kendaraan->plate_number ?? '-' }}</td>
                                <td>{{ $s->serviceType->name ?? '-' }}</td>
                                <td class="text-end">
                                    Rp {{ number_format($s->cost,0,',','.') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada service hari ini</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- TRANSAKSI ORDER HARI INI --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">
                    <i class="fas fa-shopping-cart me-2 text-secondary"></i>
                    Order Hari Ini
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-sm mb-0 table-hover align-middle">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th width="100">Waktu</th>
                                <th>Order Code</th>
                                <th>Pelanggan</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orderHariIni as $o)
                            <tr>
                                <td>{{ $o->created_at->format('H:i') }}</td>
                                <td>{{ $o->order_code ?? '-' }}</td>
                                <td>{{ $o->pelanggan->nama ?? '-' }}</td>
                                <td class="text-end">
                                    Rp {{ number_format($o->total,0,',','.') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada order hari ini</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- STYLE KHUSUS DASHBOARD --}}
<style>
.icon-box {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
    border-radius: 8px;
    color: #6c757d;
}

.stat-card {
    min-height: 110px;
}

.stat-icon {
    width: 44px;
    height: 44px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

.stat-icon.bg-primary { background-color:#0d6efd;color:#fff; }
.stat-icon.bg-success { background-color:#198754;color:#fff; }
.stat-icon.bg-warning { background-color:#ffc107;color:#000; }
.stat-icon.bg-info { background-color:#0dcaf0;color:#fff; }
.stat-icon.bg-secondary { background-color:#6c757d;color:#fff; }
.stat-icon.bg-danger { background-color:#dc3545;color:#fff; }

.table-hover tbody tr:hover { background-color: #f1f5f9; }
</style>
@endsection
