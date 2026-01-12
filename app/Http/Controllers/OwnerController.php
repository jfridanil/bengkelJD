<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\Service;
use Carbon\Carbon;

class OwnerController extends Controller
{
    public function dashboard()
    {
        $today = Carbon::today();

        // ===================== ADMIN METRICS =====================
        $userCount = User::count();
        $orderCount = Order::count();
        $serviceCount = Service::count();
        $pendingCount = Order::where('status', 'pending')->count();

        // 5 pembelian terakhir
        $lastOrders = Order::with('pelanggan')
                            ->orderBy('created_at', 'desc')
                            ->take(5)
                            ->get();

        // 5 service terakhir
        $lastServices = Service::with('user')
                               ->orderBy('created_at', 'desc')
                               ->take(5)
                               ->get();

        // ===================== KASIR METRICS =====================
        $todayOrders = Order::with(['user','pelanggan'])
                            ->whereDate('created_at', $today)
                            ->get();
        $todayServices = Service::with(['kendaraan','serviceType','user'])
                                ->whereDate('created_at', $today)
                                ->get();

        $totalTransaksiHariIni = $todayOrders->count() + $todayServices->count();
        $totalPendapatan = $todayOrders->sum('total') + $todayServices->sum('cost');

        // ===================== CHART DATA =====================
        $chartData = [
            $orderCount ?? 0,
            $serviceCount ?? 0,
            $pendingCount ?? 0,
            $totalTransaksiHariIni ?? 0,
            $totalPendapatan ?? 0,
        ];

        return view('owner.dashboard', compact(
            'userCount',
            'orderCount',
            'serviceCount',
            'pendingCount',
            'lastOrders',
            'lastServices',
            'todayOrders',
            'todayServices',
            'totalTransaksiHariIni',
            'totalPendapatan',
            'chartData' // sekarang sudah ada
        ));
    }
}
