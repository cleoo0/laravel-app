<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegisterController;

// basic routing
Route::get('/', function () {
    return 'Halaman utama aplikasi Laravel';
});

// route group controller
Route::controller(HomeController::class)->group(function () {
    Route::get('/home', 'index');
});

// prefix route
Route::prefix('/user')->group(function () {
    // query parameter
    Route::get('/', function (Request $request) {
        $nama = $request->query('nama');
        if ($nama) {
            return 'Route dengan prefix user dengan query parameter nama ' . $nama;
        }
        return 'Route dengan prefix user';
    });

    // path parameter
    Route::get('/{user_name}', function ($user_name) {
        return 'Route dengan prefix user dengan nama user ' . $user_name;
    });
});

// Challenge Praktikum - Route Group Auth Register
Route::prefix('/auth')->group(function () {
    Route::controller(RegisterController::class)->group(function () {
        Route::get('/register', 'index');
        Route::post('/register', 'processRegister');
    });
});
