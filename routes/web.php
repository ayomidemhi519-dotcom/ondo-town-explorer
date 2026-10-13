<?php

use App\Http\Controllers\PlaceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/places', [PlaceController::class, 'index']);
Route::get('/places/create', [PlaceController::class, 'create']);
Route::post('/places', [PlaceController::class, 'store']);

Route::delete('/places/{id}', [PlaceController::class, 'destroy']);


Route::get('/places/{id}/edit', [PlaceController::class, 'edit']);
Route::put('/places/{id}', [PlaceController::class, 'update']);


Route::get('/admin/login', [AdminController::class, 'login']);
Route::post('/admin/login', [AdminController::class, 'authenticate']);

Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [PlaceController::class, 'dashboard']);
    Route::post('/admin/logout', [AdminController::class, 'logout']);
});
