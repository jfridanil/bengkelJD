<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\Service;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Hitung statistik
        $userCount = User::count();
        $orderCount = Order::count();
        $serviceCount = Service::count();
        $pendingCount = Order::where('status', 'pending')->count();

        // Ambil 5 pembelian terakhir beserta data pelanggan
        $lastOrders = Order::with('pelanggan')
                            ->orderBy('created_at', 'desc')
                            ->take(5)
                            ->get();

        // Ambil 5 service terakhir beserta data user/kasir
        $lastServices = Service::with('user')
                               ->orderBy('created_at', 'desc')
                               ->take(5)
                               ->get();

        return view('admin.dashboard', compact(
            'userCount',
            'orderCount',
            'serviceCount',
            'pendingCount',
            'lastOrders',
            'lastServices'
        ));
    }
}
