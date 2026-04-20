<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VulnerableController;

Route::get('/', [VulnerableController::class, 'index']);
Route::get('/search', [VulnerableController::class, 'search']);
Route::get('/profile', [VulnerableController::class, 'profile']);
Route::get('/shop', [VulnerableController::class, 'shop']);
Route::post('/checkout', [VulnerableController::class, 'checkout']);

Route::get('/members', [VulnerableController::class, 'members']);
Route::post('/members/update', [VulnerableController::class, 'updateBio']);