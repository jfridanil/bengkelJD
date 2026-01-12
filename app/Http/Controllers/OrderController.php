<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Sparepart;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    // ======================
    // INDEX
    // ======================
    public function index()
    {
        $user = Auth::user();

        if($user->role == 'kasir'){
            $orders = Order::where('user_id', $user->id)->latest()->get();
            return view ('kasir.transaksi.index', compact('orders'));
        }

        $orders = Order::with('user')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    // ======================
    // CREATE
    // ======================
    public function create()
    {
        $sparepart = Sparepart::orderBy('nama')->get();
        $pelanggan = Pelanggan::orderBy('nama')->get();

        return Auth::user()->role == 'kasir'
            ? view('kasir.transaksi.create', compact('sparepart','pelanggan'))
            : view('admin.orders.create', compact('sparepart','pelanggan'));
    }

    // ======================
    // STORE
    // ======================
    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id'   => 'required|exists:pelanggan,id',
            'sparepart_id.*' => 'required|exists:sparepart,id',
            'qty.*'          => 'required|integer|min:1',
        ]);

        $role = Auth::user()->role;


        DB::beginTransaction();

        try {
            // Buat order
            $order = Order::create([
                'order_code'   => 'ORD-' . now()->format('YmdHis'),
                'user_id'      => Auth::id(),
                'pelanggan_id' => $request->pelanggan_id,
                'total'        => 0,
                'status'       => 'pending',
            ]);

            $total = 0;

            foreach ($request->sparepart_id as $i => $sparepartId) {
                $sparepart = Sparepart::findOrFail($sparepartId);
                $qty = $request->qty[$i];

                if ($qty > $sparepart->stok) {
                    return back()->withErrors('Stok tidak mencukupi');
                }

                $subtotal = $qty * $sparepart->harga;
                $total += $subtotal;

                OrderItem::create([
                    'order_id'     => $order->id,
                    'sparepart_id' => $sparepartId,
                    'qty'          => $qty,
                    'harga'        => $sparepart->harga,
                    'subtotal'     => $subtotal,
                ]);

                $sparepart->decrement('stok', $qty);
            }

            $order->update(['total' => $total]);

            DB::commit();

            // Redirect ke halaman detail order untuk cetak struk
            if ($role == 'kasir') {
                return redirect()->route('kasir.transaksi.show', $order->id)
                                ->with('success', 'Transaksi berhasil. Silakan cetak struk.');
            } else {
                return redirect()->route('admin.orders.show', $order->id)
                                ->with('success', 'Order berhasil dibuat');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors($e->getMessage());
        }
    }

    // ======================
    // EDIT
    // ======================
    public function edit($id)
    {
        $order = Order::with('items.sparepart')->findOrFail($id);
        $sparepart = Sparepart::orderBy('nama')->get();

        return view('admin.orders.edit', compact('order', 'sparepart'));
    }

    // ======================
    // UPDATE
    // ======================
    public function update(Request $request, $id)
    {
        $request->validate([
            'sparepart_id.*' => 'required|exists:sparepart,id',
            'qty.*'          => 'required|integer|min:1',
        ]);

        $order = Order::with('items.sparepart')->findOrFail($id);

        // BALIKIN STOK LAMA
        foreach ($order->items as $item) {
            $item->sparepart->increment('stok', $item->qty);
        }

        // HAPUS ITEM LAMA
        $order->items()->delete();

        $total = 0;

        foreach ($request->sparepart_id as $i => $sparepartId) {
            $sparepart = Sparepart::findOrFail($sparepartId);
            $qty = $request->qty[$i];

            if ($qty > $sparepart->stok) {
                return back()->withErrors('Stok sparepart tidak mencukupi');
            }

            $subtotal = $qty * $sparepart->harga;
            $total += $subtotal;

            OrderItem::create([
                'order_id'     => $order->id,
                'sparepart_id' => $sparepartId,
                'qty'          => $qty,
                'harga'        => $sparepart->harga,
                'subtotal'     => $subtotal,
            ]);

            $sparepart->decrement('stok', $qty);
        }

        $order->update(['total' => $total]);

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order berhasil diperbarui');
    }

    // ======================
    // SHOW
    // ======================
    public function show($id)
    {
        $order = Order::with('items.sparepart', 'user', 'pelanggan')->findOrFail($id);

        if(Auth::user()->role == 'kasir'){
            return view('kasir.transaksi.show', compact('order'));
        } 

        return view('admin.orders.show', compact('order'));
    }

    public function destroy($id)
    {
        $order = Order::with('items.sparepart')->findOrFail($id);

        // balikin stok
        foreach ($order->items as $item) {
            $item->sparepart->increment('stok', $item->qty);
        }

        // hapus item & order
        $order->items()->delete();
        $order->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order berhasil dihapus');
    }


    public function exportPdf()
    {
        $orders = Order::with([
            'user',
            'pelanggan'
        ])
        ->orderBy('created_at', 'desc')
        ->get();

        $pdf = Pdf::loadView('admin.orders.pdf', [
            'orders' => $orders
        ])->setPaper('A4', 'landscape');

        return $pdf->download('laporan-order-penjualan.pdf');
    }

}
