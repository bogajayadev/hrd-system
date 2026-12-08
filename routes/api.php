<?php

use App\Http\Controllers\Api\EmployeeController;
use Illuminate\Support\Facades\Route;

// REST API karyawan (prefix /api otomatis)
Route::apiResource('employees', EmployeeController::class)
    ->names('api.employees') // beda nama dengan route halaman web
    ->where(['employee' => '[0-9]+']);
