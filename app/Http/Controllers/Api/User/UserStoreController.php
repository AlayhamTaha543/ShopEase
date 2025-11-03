<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\StoreResource;
use App\Services\UserServices\UserStoreService;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserStoreController extends Controller
{
    protected $storeService;

    public function __construct(UserStoreService $storeService)
    {
        $this->storeService = $storeService;
    }
    // Fetch all stores
    public function allStores(Request $request): JsonResponse
    {
        $perPage = $request->input('per_page', 10);
        $stores = $this->storeService->getAllStores($perPage);

        return response()->json([
            'current_page' => $stores->currentPage(),
            'data' => StoreResource::collection($stores), // Use StoreResource to include store data
            'total' => $stores->total(),
            'per_page' => $stores->perPage(),
            'last_page' => $stores->lastPage(),
        ]);
    }

    public function storeProducts(Request $request): JsonResponse
    {
        $storeId = $request->input('store_id');
        try {
            $products = $this->storeService->getStoreProducts($storeId);
            return response()->json($products);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve products for the store',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    // Search for stores
    public function searchStores(Request $request): JsonResponse
    {
        $searchTerm = $request->input('name');
        $perPage = $request->input('per_page', 10);
        $stores = $this->storeService->searchStores($searchTerm, $perPage);
        return response()->json($stores);
    }

    // Autocomplete store names
    public function autocompleteStores(Request $request): JsonResponse
    {
        $searchTerm = $request->input('name');
        $stores = $this->storeService->autocompleteStoreNames($searchTerm);
        return response()->json($stores);
    }
}
