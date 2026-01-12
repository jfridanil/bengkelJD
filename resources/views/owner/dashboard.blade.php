@extends('layouts.admin')

@section('main_content')
<div class="container-fluid px-4 py-3">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-semibold mb-1">Owner Dashboard</h4>
            <small class="text-muted">System & Sales Overview</small>
        </div>
        <div class="icon-box">
            <i class="fas fa-tachometer-alt"></i>
        </div>
    </div>

    {{-- METRIC CARDS --}}
    <div class="row g-3 mb-4">

        {{-- Total Users --}}
        <div class="col-xl-3 col-md-6">
            <div class="card admin-metric h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="metric-label">Total Users</div>
                        <div class="metric-value">{{ number_format($userCount ?? 0) }}</div>
                    </div>
                    <div class="metric-icon text-slate"><i class="fas fa-users"></i></div>
                </div>
                <div class="metric-accent accent-slate"></div>
            </div>
        </div>

        {{-- Total Orders --}}
        <div class="col-xl-3 col-md-6">
            <div class="card admin-metric h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="metric-label">Total Orders</div>
                        <div class="metric-value">{{ number_format($orderCount ?? 0) }}</div>
                    </div>
                    <div class="metric-icon text-steel"><i class="fas fa-shopping-cart"></i></div>
                </div>
                <div class="metric-accent accent-steel"></div>
            </div>
        </div>

        {{-- Total Services --}}
        <div class="col-xl-3 col-md-6">
            <div class="card admin-metric h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="metric-label">Total Services</div>
                        <div class="metric-value">{{ number_format($serviceCount ?? 0) }}</div>
                    </div>
                    <div class="metric-icon text-success"><i class="fas fa-tools"></i></div>
                </div>
                <div class="metric-accent accent-success"></div>
            </div>
        </div>

        {{-- Pending Orders --}}
        {{-- <div class="col-xl-3 col-md-6">
            <div class="card admin-metric h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="metric-label">Pending Orders</div>
                        <div class="metric-value">{{ number_format($pendingCount ?? 0) }}</div>
                    </div>
                    <div class="metric-icon text-amber"><i class="fas fa-clock"></i></div>
                </div>
                <div class="metric-accent accent-amber"></div>
            </div>
        </div> --}}

        {{-- Transaksi Hari Ini --}}
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Transaksi Hari Ini</div>
                        <div class="fs-5 fw-semibold">{{ $totalTransaksiHariIni }}</div>
                    </div>
                    <div class="stat-icon bg-primary text-white"><i class="fas fa-receipt"></i></div>
                </div>
            </div>
        </div>

        {{-- Pendapatan Hari Ini --}}
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Pendapatan Hari Ini</div>
                        <div class="fs-5 fw-semibold">Rp {{ number_format($totalPendapatan,0,',','.') }}</div>
                    </div>
                    <div class="stat-icon bg-success text-white"><i class="fas fa-wallet"></i></div>
                </div>
            </div>
        </div>

    </div>

    {{-- CHART --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-8 col-lg-12">
            <div class="card admin-panel h-100">
                <div class="card-header bg-white fw-semibold">
                    <i class="fas fa-chart-line me-2 text-secondary"></i> Ringkasan Aktivitas
                </div>
                <div class="card-body">
                    <canvas id="activityChart" height="120"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- 5 TRANSAKSI TERAKHIR --}}
    <div class="row g-3 mt-4">
        <div class="col-lg-6">
            <div class="card admin-panel">
                <div class="card-header bg-white fw-semibold">
                    <i class="fas fa-shopping-cart me-2 text-secondary"></i> 5 Pembelian Terakhir
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0 text-center">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Invoice</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lastOrders as $index => $order)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ sprintf('%06d', $order->id) }}</td>
                                <td>{{ $order->pelanggan->nama ?? 'Umum' }}</td>
                                <td class="text-end">Rp {{ number_format($order->total,0,',','.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada transaksi</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card admin-panel">
                <div class="card-header bg-white fw-semibold">
                    <i class="fas fa-tools me-2 text-secondary"></i> 5 Service Terakhir
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0 text-center">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Service</th>
                                <th>Kasir</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lastServices as $index => $service)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $service->complaint ?? '-' }}</td>
                                <td>{{ $service->user->name ?? '-' }}</td>
                                <td>{{ $service->created_at?->format('d M Y') ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada service</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- TRANSAKSI HARI INI --}}
    <div class="row g-3 mt-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">
                    <i class="fas fa-wrench me-2 text-secondary"></i> Service Hari Ini
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-sm mb-0 table-hover align-middle">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th>Waktu</th>
                                <th>Kendaraan</th>
                                <th>Layanan</th>
                                <th class="text-end">Biaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($todayServices as $s)
                            <tr>
                                <td>{{ $s->created_at->format('H:i') }}</td>
                                <td>{{ $s->kendaraan->plate_number ?? '-' }}</td>
                                <td>{{ $s->serviceType->name ?? '-' }}</td>
                                <td class="text-end">Rp {{ number_format($s->cost,0,',','.') }}</td>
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

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">
                    <i class="fas fa-shopping-cart me-2 text-secondary"></i> Order Hari Ini
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-sm mb-0 table-hover align-middle">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th>Waktu</th>
                                <th>Order Code</th>
                                <th>Pelanggan</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($todayOrders as $o)
                            <tr>
                                <td>{{ $o->created_at->format('H:i') }}</td>
                                <td>{{ $o->order_code ?? '-' }}</td>
                                <td>{{ $o->pelanggan->nama ?? '-' }}</td>
                                <td class="text-end">Rp {{ number_format($o->total,0,',','.') }}</td>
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

{{-- ChartJS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('activityChart').getContext('2d');
const activityChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Orders', 'Services', 'Pending Orders', 'Transaksi Hari Ini', 'Pendapatan Hari Ini'],
        datasets: [{
            label: 'Jumlah',
            data: @json($chartData),
            backgroundColor: ['#475569','#0e9266ff','#92400e','#0d6efd','#198754']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: { mode: 'index', intersect: false }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
    }       );
</script>

{{-- STYLE DASHBOARD --}}
<style>
.admin-metric { border:1px solid #e5e7eb; border-radius:14px; box-shadow:0 6px 18px rgba(0,0,0,.04); position:relative; overflow:hidden; min-height:120px; }
.metric-label { font-size:12px; text-transform:uppercase; color:#6b7280; margin-bottom:6px; }
.metric-value { font-size:32px; font-weight:600; color:#111827; }
.metric-icon { width:52px; height:52px; border-radius:12px; background:#f3f4f6; display:flex; align-items:center; justify-content:center; font-size:22px; }
.metric-accent { position:absolute; left:0; top:0; width:4px; height:100%; }
.admin-panel { border:1px solid #e5e7eb; border-radius:14px; box-shadow:0 6px 18px rgba(0,0,0,.04); }
.text-slate { color: #334155; }
.text-steel { color: #475569; }
.text-amber { color: #92400e; }
.text-success { color: #0e9266ff; }

.icon-box {
    width: 42px; height: 42px; display:flex; align-items:center; justify-content:center;
    background:#f8f9fa; border-radius:8px; color:#6c757d;
}

.stat-card { min-height: 110px; }
.stat-icon { width: 44px; height: 44px; border-radius: 8px; display:flex; align-items:center; justify-content:center; font-size: 18px; }
.stat-icon.bg-primary { background-color:#0d6efd;color:#fff; }
.stat-icon.bg-success { background-color:#198754;color:#fff; }
.table-hover tbody tr:hover { background-color: #f1f5f9; }
</style>
@endsection
