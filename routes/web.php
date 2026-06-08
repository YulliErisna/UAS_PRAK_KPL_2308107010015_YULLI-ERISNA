<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'Selamat datang di Inventory API',
        'description' => 'Backend REST API untuk Inventaris Barang Laboratorium',
        'version' => '1.0.0',
        'endpoints' => [
            'health_check' => url('/api/health'),
            'inventories'  => url('/api/inventories'),
        ],
    ]);
});
