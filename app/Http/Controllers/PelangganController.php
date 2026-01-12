<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;

class PelangganController extends CrudController
{
    public function __construct()
    {
        $this->model = new Pelanggan();

        $this->fields = [
            'nama',
            'email',
            'telepon',
            'alamat',
        ];

        $this->rules = [
            'nama' => 'required|string|max:100',
            'email' => 'nullable|email|unique:pelanggan,email',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:255',
        ];

        $this->viewPath = 'admin.pelanggans';
        $this->routeName = 'admin.pelanggans';
    }
}
