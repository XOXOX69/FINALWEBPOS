<?php

use App\Http\Controllers\CfdAdvertisementController;
use Illuminate\Support\Facades\Route;

// All CFD routes are public for now (can add auth later for production)
// Specific routes must come BEFORE parameterized routes
Route::get('/active', [CfdAdvertisementController::class, 'getActive']);
Route::post('/update-order', [CfdAdvertisementController::class, 'updateOrder']);

// Parameterized routes
Route::get('/', [CfdAdvertisementController::class, 'index']);
Route::post('/', [CfdAdvertisementController::class, 'store']);
Route::get('/{id}', [CfdAdvertisementController::class, 'show'])->where('id', '[0-9]+');
Route::post('/{id}', [CfdAdvertisementController::class, 'update'])->where('id', '[0-9]+');
Route::patch('/{id}/toggle', [CfdAdvertisementController::class, 'toggleActive'])->where('id', '[0-9]+');
Route::delete('/{id}', [CfdAdvertisementController::class, 'destroy'])->where('id', '[0-9]+');
