<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInventoryRequest;
use App\Http\Requests\UpdateInventoryRequest;
use App\Http\Resources\InventoryResource;
use App\Models\Inventory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InventoryController extends Controller
{
    /**
     * GET /api/inventories
     * Menampilkan seluruh data inventaris dengan pagination opsional.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Inventory::query();

            // Filter berdasarkan kategori
            if ($request->filled('category')) {
                $query->byCategory($request->category);
            }

            // Filter berdasarkan kondisi
            if ($request->filled('condition')) {
                $query->byCondition($request->condition);
            }

            // Filter berdasarkan lokasi
            if ($request->filled('location')) {
                $query->where('location', $request->location);
            }

            // Pencarian keyword
            if ($request->filled('search')) {
                $query->search($request->search);
            }

            // Sorting
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            $allowedSorts = ['id', 'item_name', 'quantity', 'category', 'location', 'condition', 'purchase_date', 'created_at'];

            if (in_array($sortBy, $allowedSorts)) {
                $query->orderBy($sortBy, $sortOrder === 'asc' ? 'asc' : 'desc');
            }

            // Pagination
            $perPage = $request->get('per_page', 10);
            $perPage = min(max((int)$perPage, 1), 100); // Batasi antara 1-100

            $inventories = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Data inventaris berhasil diambil.',
                'data' => InventoryResource::collection($inventories->items()),
                'pagination' => [
                    'current_page' => $inventories->currentPage(),
                    'per_page' => $inventories->perPage(),
                    'total' => $inventories->total(),
                    'last_page' => $inventories->lastPage(),
                    'from' => $inventories->firstItem(),
                    'to' => $inventories->lastItem(),
                ],
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error fetching inventories: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data inventaris.',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal Server Error',
            ], 500);
        }
    }

    /**
     * POST /api/inventories
     * Menyimpan data inventaris baru.
     */
    public function store(StoreInventoryRequest $request): JsonResponse
    {
        try {
            $inventory = Inventory::create($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Data inventaris berhasil ditambahkan.',
                'data' => new InventoryResource($inventory),
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error storing inventory: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data inventaris.',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal Server Error',
            ], 500);
        }
    }

    /**
     * GET /api/inventories/{id}
     * Menampilkan detail satu data inventaris berdasarkan ID.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $inventory = Inventory::findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => 'Detail inventaris berhasil diambil.',
                'data' => new InventoryResource($inventory),
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => "Data inventaris dengan ID {$id} tidak ditemukan.",
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error fetching inventory detail: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail inventaris.',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal Server Error',
            ], 500);
        }
    }

    /**
     * PUT /api/inventories/{id}
     * Memperbarui data inventaris berdasarkan ID.
     */
    public function update(UpdateInventoryRequest $request, string $id): JsonResponse
    {
        try {
            $inventory = Inventory::findOrFail($id);
            $inventory->update($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Data inventaris berhasil diperbarui.',
                'data' => new InventoryResource($inventory->fresh()),
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => "Data inventaris dengan ID {$id} tidak ditemukan.",
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error updating inventory: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data inventaris.',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal Server Error',
            ], 500);
        }
    }

    /**
     * DELETE /api/inventories/{id}
     * Menghapus data inventaris berdasarkan ID.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $inventory = Inventory::findOrFail($id);
            $deletedData = new InventoryResource($inventory);
            $inventory->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data inventaris berhasil dihapus.',
                'data' => $deletedData,
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => "Data inventaris dengan ID {$id} tidak ditemukan.",
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error deleting inventory: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data inventaris.',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal Server Error',
            ], 500);
        }
    }
}
