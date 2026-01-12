<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceType;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ServiceController extends Controller
{
    // ======================
    // INDEX
    // ======================
    public function index()
    {
        $user = Auth::user();

        if ($user->role == 'kasir') {
            $services = Service::with(['kendaraan','serviceType','user'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();

            return view('kasir.service.index', compact('services'));
        }

        $services = Service::with(['kendaraan','serviceType','user'])
            ->latest()
            ->get();

        return view('admin.services.index', compact('services'));
    }

    // ======================
    // CREATE
    // ======================
    public function create()
    {
        $data = [
            'kendaraans'   => Kendaraan::orderBy('plate_number')->get(),
            'serviceTypes' => ServiceType::orderBy('name')->get(),
        ];

        return Auth::user()->role == 'kasir'
            ? view('kasir.service.create', $data)
            : view('admin.services.create', $data);
    }

    // ======================
    // STORE (MULTI SERVICE)
    // ======================
    public function store(Request $request)
    {
        $request->validate([
            'kendaraan_id'      => 'required|exists:kendaraans,id',
            'service_type_id'   => 'required|array',
            'service_type_id.*' => 'exists:service_types,id',
            'complaint'         => 'required|string',
        ]);

        foreach ($request->service_type_id as $serviceTypeId) {
            $serviceType = ServiceType::findOrFail($serviceTypeId);

            Service::create([
                'kendaraan_id'    => $request->kendaraan_id,
                'service_type_id' => $serviceTypeId,
                'service_date'    => now(),
                'complaint'       => $request->complaint,
                'cost'            => $serviceType->default_cost,
                'status'          => 'pending',
                'user_id'         => Auth::id(),
            ]);
        }

        return Auth::user()->role == 'kasir'
            ? redirect()->route('kasir.service.index')->with('success','Service berhasil ditambahkan')
            : redirect()->route('admin.services.index')->with('success','Service berhasil ditambahkan');
    }

    // ======================
    // SHOW
    // ======================
    public function show($id)
    {
        $service = Service::with(['kendaraan','serviceType','user'])->findOrFail($id);

        return Auth::user()->role == 'kasir'
            ? view('kasir.service.show', compact('service'))
            : view('admin.services.show', compact('service'));
    }

    // ======================
    // EDIT
    // ======================
    public function edit($id)
    {
        $service = Service::findOrFail($id);

        $data = [
            'service'      => $service,
            'kendaraans'   => Kendaraan::orderBy('plate_number')->get(),
            'serviceTypes' => ServiceType::orderBy('name')->get(),
        ];

        return view('admin.services.edit', $data);
    }

    // ======================
    // UPDATE
    // ======================
    public function update(Request $request, $id)
    {
        $request->validate([
            'kendaraan_id'    => 'required|exists:kendaraans,id',
            'service_type_id' => 'required|exists:service_types,id',
            'complaint'       => 'required|string',
            'status'          => 'required|in:pending,process,complete',
        ]);

        $service     = Service::findOrFail($id);
        $serviceType = ServiceType::findOrFail($request->service_type_id);

        $service->update([
            'kendaraan_id'    => $request->kendaraan_id,
            'service_type_id' => $serviceType->id,
            'complaint'       => $request->complaint,
            'cost'            => $serviceType->default_cost,
            'status'          => $request->status,
        ]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service berhasil diperbarui');
    }

    // ======================
    // DELETE
    // ======================
    public function destroy($id)
    {
        Service::findOrFail($id)->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service berhasil dihapus');
    }

    // ======================
    // EXPORT PDF (ADMIN)
    // ======================
    public function exportPdf()
    {
        $services = Service::with(['kendaraan','serviceType','user'])
            ->latest()
            ->get();

        $pdf = Pdf::loadView('admin.services.pdf', compact('services'))
            ->setPaper('A4', 'landscape');

        return $pdf->download('laporan-service-kendaraan.pdf');
    }
}
