<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenerbitController;

Route::get('/api/penerbits', function () {
    return response()->json(
        \App\Models\Penerbit::all()
    );
});

// Login dan Logout
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/', function () {
        return redirect()->route('penerbit.index');
    });

    // Admin dan User boleh melihat data
    Route::get('/penerbit', [PenerbitController::class, 'index'])
        ->name('penerbit.index');

    // Khusus Admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('penerbit', PenerbitController::class)
            ->except(['index', 'show']);
    });
});
