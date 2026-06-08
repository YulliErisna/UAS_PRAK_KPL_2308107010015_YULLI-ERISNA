<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\InventoryController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned the "api" middleware group. Make something great!
|
*/

/*
|--------------------------------------------------------------------------
| Health Check Endpoint
|--------------------------------------------------------------------------
*/
Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'Inventory API is running!',
        'version' => '1.0.0',
        'timestamp' => now()->toISOString(),
    ], 200);
});

/*
|--------------------------------------------------------------------------
| Inventory CRUD Endpoints
|--------------------------------------------------------------------------
|
| POST   /api/inventories         -> store   (Tambah data)
| GET    /api/inventories         -> index   (Lihat semua data)
| GET    /api/inventories/{id}    -> show    (Lihat detail data)
| PUT    /api/inventories/{id}    -> update  (Update data)
| DELETE /api/inventories/{id}    -> destroy (Hapus data)
|
*/
Route::apiResource('inventories', InventoryController::class);

/*
|--------------------------------------------------------------------------
| Fallback Route for 404 API
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'Endpoint tidak ditemukan. Periksa URL dan metode HTTP yang digunakan.',
    ], 404);
});
