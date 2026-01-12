<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\PelangganController;
use App\Models\Pelanggan;
use App\Models\Service;

Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;

        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'kasir' => redirect()->route('kasir.dashboard'),
            'owner' => redirect()->route('owner.dashboard'),
            default => abort(403),
        };
    }

    return view('landing');
});
/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('dashboard');


    // ORDERS CRUD
    Route::resource('orders', OrderController::class);

    // SERVICES CRUD
    Route::resource('services', ServiceController::class);
    
    // SPAREPARTS CRUD
    Route::resource('spareparts', SparepartController::class);
    
    // PELANGGANS CRUD
    Route::resource('pelanggans', PelangganController::class);

    Route::get('services/export/pdf',[ServiceController::class, 'exportPdf'])->name('services.export.pdf');
    Route::get('orders/export/pdf',[OrderController::class, 'exportPdf'])->name('orders.export.pdf');
    Route::get('spareparts/export/pdf',[SparepartController::class, 'exportPdf'])->name('spareparts.export.pdf');


    });

/*
|--------------------------------------------------------------------------
| Kasir
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:kasir'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {
    Route::get('/dashboard', [KasirController::class, 'dashboard'])->name('dashboard');

    Route::get('/kasir/service/export/pdf',[ServiceController::class, 'exportPdf'])->name('kasir.service.export.pdf');
    // ORDERS
    Route::get('transaksi', [OrderController::class, 'index'])->name('transaksi.index');
    Route::get('transaksi/create', [OrderController::class, 'create'])->name('transaksi.create');
    Route::post('transaksi', [OrderController::class, 'store'])->name('transaksi.store');
    Route::get('transaksi/{id}', [OrderController::class, 'show'])->name('transaksi.show');

    //SERVICE
    Route::get('service', [ServiceController::class, 'index'])->name('service.index');
    Route::get('service/create', [ServiceController::class, 'create'])->name('service.create');
    Route::post('service', [ServiceController::class, 'store'])->name('service.store');
    Route::get('service/{id}', [ServiceController::class, 'show'])->name('service.show');

});

/*
|--------------------------------------------------------------------------
| Owner
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
    
    Route::get('/dashboard', [OwnerController::class, 'dashboard'])
        ->name('dashboard');

    // USERS CRUD
    Route::resource('users', UserController::class);
});

require __DIR__.'/auth.php';
