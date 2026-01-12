<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

abstract class CrudController extends Controller
{
    protected Model $model;
    protected array $fields = [];
    protected array $rules = [];
    protected string $viewPath;
    protected string $routeName;
    protected array $roles = []; // Roles yang diperbolehkan, misal ['admin', 'kasir']

    // =========================
    // CHECK ROLE
    // =========================
    protected function authorizeRole()
    {
        if (!empty($this->roles) && !in_array(Auth::user()->role, $this->roles)) {
            abort(403, 'Akses tidak diperbolehkan.');
        }
    }

    // =========================
    // INDEX
    // =========================
    public function index()
    {
        $this->authorizeRole();

        $items = $this->model->latest()->get();
        $variableName = strtolower($this->getVariableName());

        return view(
            $this->viewPath . '.index',
            [$variableName => $items]
        );
    }

    // =========================
    // CREATE
    // =========================
    public function create()
    {
        $this->authorizeRole();
        return view($this->viewPath . '.create');
    }

    // =========================
    // STORE
    // =========================
    public function store(Request $request)
    {
        $this->authorizeRole();

        $data = $request->validate($this->rules);
        $data = $this->handlePassword($data);

        $this->model->create($data);

        return redirect()->route($this->routeName . '.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        $this->authorizeRole();

        $item = $this->model->findOrFail($id);

        return view($this->viewPath . '.edit', [
            $this->getSingleVariableName() => $item
        ]);
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $this->authorizeRole();

        $item = $this->model->findOrFail($id);

        $rules = $this->rules;
        if (isset($rules['email'])) {
            $rules['email'] .= ',' . $id;
        }

        $data = $request->validate($rules);
        $data = $this->handlePassword($data);

        $item->update($data);

        return redirect()->route($this->routeName . '.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        $this->authorizeRole();

        $this->model->findOrFail($id)->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }

    // =========================
    // HELPER
    // =========================
    protected function handlePassword(array $data): array
    {
        if (isset($data['password']) && $data['password']) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return $data;
    }

    protected function getVariableName(): string
    {
        return str()->plural(
            class_basename($this->model)
        );
    }

    protected function getSingleVariableName(): string
    {
        return strtolower(
            class_basename($this->model)
        );
    }
}
