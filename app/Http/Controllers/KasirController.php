<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Service;
use Carbon\Carbon;

class KasirController extends Controller
{
    public function dashboard()
    {
        $today = Carbon::today();

        // ================= TRANSAKSI HARI INI =================
        $todayOrders = Order::with(['user','pelanggan'])->whereDate('created_at', $today)->get();
        $todayServices = Service::with(['kendaraan','serviceType','user'])->whereDate('created_at', $today)->get();

        $totalTransaksiHariIni = $todayOrders->count() + $todayServices->count();

        // ================= PENDAPATAN =================
        $totalOrder = $todayOrders->sum('total');
        $totalService = $todayServices->sum('cost');
        $totalPendapatan = $totalOrder + $totalService;

        return view('kasir.dashboard', [
            'totalTransaksi' => $totalTransaksiHariIni,
            'totalPendapatan' => $totalPendapatan,
            'orderHariIni' => $todayOrders,
            'serviceHariIni' => $todayServices,
        ]);
    }
}
