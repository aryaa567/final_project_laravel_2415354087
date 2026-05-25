<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CustomerController;

Route::get('/', [CustomerController::class, 'index']);

Route::post('/store-customer',
[CustomerController::class, 'store']);

Route::get('/delete-customer/{id}',
[CustomerController::class, 'destroy']);

Route::get('/active-customer/{id}',
[CustomerController::class, 'activate']);

Route::get('/deactivate-customer/{id}',
[CustomerController::class, 'deactivate']);