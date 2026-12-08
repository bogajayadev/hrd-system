<?php

use App\Http\Controllers\EmployeePageController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Info aplikasi
Route::get('/', fn () => response()->json([
    'message' => 'Employee Management System',
    'status' => 'success',
]));

// Cek koneksi database
Route::get('/db-check', fn () => response()->json([
    'database' => 'connected',
    'result' => DB::scalar('SELECT 1'),
]));

// Halaman admin karyawan
Route::controller(EmployeePageController::class)
    ->prefix('employees')
    ->name('employees.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/create', 'store')->name('store');
        Route::get('/{employee}/edit', 'edit')->whereNumber('employee')->name('edit');
        Route::put('/{employee}', 'update')->whereNumber('employee')->name('update');
        Route::delete('/{employee}', 'destroy')->whereNumber('employee')->name('destroy');
    });
