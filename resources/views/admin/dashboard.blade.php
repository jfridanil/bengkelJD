@php
/** @var \Illuminate\Support\Collection|\App\Models\Order[] $lastOrders */
/** @var \Illuminate\Support\Collection|\App\Models\Service[] $lastServices */
/** @var int $userCount */
/** @var int $orderCount */
/** @var int $serviceCount */
/** @var int $pendingCount */
@endphp

@extends('layouts.admin')

@section('main_content')

<style>
.calendar {
    display: flex;
    flex-direction: column;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}
.calendar-header {
    font-size: 1rem;
}
.calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 4px;
}
.day-name {
    font-weight: 600;
    color: #6c757d;
}
.day {
    padding: 8px 0;
    background-color: #f8f9fa;
    border-radius: 4px;
}
.day:hover {
    background-color: #e2e6ea;
    cursor: pointer;
}
</style>
<div class="container-fluid px-4 py-3">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-semibold mb-1">Admin Dashboard</h4>
        <small class="text-muted">System Overview</small>
    </div>

    {{-- METRIC CARDS --}}
    <div class="row g-3 mb-4">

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

        <div class="col-xl-3 col-md-6">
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
        </div>

    </div>

    {{-- MAIN CONTENT --}}
    <div class="row g-3">

        {{-- SYSTEM ACTIVITY CHART --}}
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

        {{-- QUICK INFO --}}
        <div class="col-xl-4 col-lg-12">
            <div class="card admin-panel h-100 shadow-sm">
                <div class="card-header bg-white fw-semibold d-flex align-items-center">
                    <i class="fas fa-calendar-alt me-2 text-secondary"></i> Kalender
                </div>
                <div class="card-body">
                    <div class="calendar text-center">
                        <div class="calendar-header mb-2">
                            <strong id="calendar-month">Desember 2025</strong>
                        </div>
                        <div class="calendar-grid">
                            <div class="day-name">Ming</div>
                            <div class="day-name">Sen</div>
                            <div class="day-name">Sel</div>
                            <div class="day-name">Rab</div>
                            <div class="day-name">Kam</div>
                            <div class="day-name">Jum</div>
                            <div class="day-name">Sab</div>

                            {{-- Contoh tanggal 1-31 --}}
                            @for ($i = 1; $i <= 31; $i++)
                                <div class="day">{{ $i }}</div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>

    {{-- 5 TRANSAKSI TERAKHIR --}}
    @php
        $lastOrders = $lastOrders ?? collect();
        $lastServices = $lastServices ?? collect();
    @endphp
    <div class="row g-3 mt-4">

        <div class="col-lg-6">
            <div class="card admin-panel">
                <div class="card-header bg-white fw-semibold">
                    <i class="fas fa-shopping-cart me-2 text-secondary"></i> 5 Pembelian Terakhir
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>No</th>
                                    <th>Invoice</th>
                                    <th>Pelanggan</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lastOrders as $index => $order)
                                <tr class="text-center">
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ sprintf('%06d', $order->id) }}</td>
                                    <td>{{ $order->pelanggan->nama ?? 'Umum' }}</td>
                                    <td class="text-end">Rp {{ number_format($order->total,0,',','.') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-3 text-muted">Belum ada transaksi</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card admin-panel">
                <div class="card-header bg-white fw-semibold">
                    <i class="fas fa-tools me-2 text-secondary"></i> 5 Service Terakhir
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>No</th>
                                    <th>Service</th>
                                    <th>Kasir</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lastServices as $index => $service)
                                <tr class="text-center">
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $service->complaint ?? '-' }}</td>
                                    <td>{{ $service->user->name ?? '-' }}</td>
                                    <td>{{ $service->created_at?->format('d M Y') ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-3 text-muted">Belum ada service</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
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
        labels: ['Orders', 'Services', 'Pending'],
        datasets: [{
            label: 'Jumlah',
            data: @json([$orderCount ?? 0, $serviceCount ?? 0, $pendingCount ?? 0]),
            backgroundColor: ['#475569','#0e9266ff','#92400e']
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
});
</script>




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
</style>
@endsection
