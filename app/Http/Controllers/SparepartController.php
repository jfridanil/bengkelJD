<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use App\Http\Controllers\CrudController;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SparepartController extends CrudController
{
    public function __construct()
    {
        $this->model = new Sparepart();
        $this->fields = [
            'kode',
            'nama',
            'stok',
            'harga',
            'satuan',
        ];
        $this->rules = [
            'nama'   => 'required|string',
            'stok'   => 'required|numeric|min:0',
            'harga'  => 'required|numeric|min:0',
            'satuan' => 'nullable|string',
        ];

        $this->viewPath = 'admin.spareparts';
        $this->routeName = 'admin.spareparts';
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules);

        // otomatis kode SP
        $last = Sparepart::latest('id')->first();
        $number = $last ? ((int) substr($last->kode, 3)) +1 : 1;

        $data['kode'] ='SP-' . str_pad($number, 4, '0', STR_PAD_LEFT);
        $this->model->create($data);

        return redirect()->route($this->routeName . '.index')->with('success', 'Sparepart berhasil ditambahkan');
    }

    public function exportPdf()
    {
        $spareparts = Sparepart::orderBy('nama')->get();

        $pdf = Pdf::loadView('admin.spareparts.pdf', [
            'spareparts' => $spareparts
        ])->setPaper('A4', 'portrait');

        return $pdf->download('laporan-data-sparepart.pdf');
    }

    


}
