<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Services\UserServices\UserProductService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserProductController extends Controller
{
    protected $productService;

    public function __construct(UserProductService $productService)
    {
        $this->productService = $productService;
    }

    // Fetch all products
    public function allProducts(Request $request): JsonResponse
    {
        $perPage = $request->input('per_page', 10);
        $products = $this->productService->getAllProducts($perPage);
        return response()->json($products);
    }
    public function getProductById(Request $request): JsonResponse
    {
        $productId = $request->input('product_id');
        try {
            $product = $this->productService->getProductById($productId);
            return response()->json($product);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Product not found',
                'error' => $e->getMessage(),
            ], 404);
        } catch (\Exception $e) {
            dd($e);
            return response()->json([
                'message' => 'Failed to retrieve product',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    // Search for products
    public function searchProducts(Request $request): JsonResponse
    {
        $searchTerm = $request->input('name');
        $perPage = $request->input('per_page', 10);
        $products = $this->productService->searchProducts($searchTerm, $perPage);
        return response()->json($products);
    }

    // Autocomplete product names
    public function autocompleteProducts(Request $request): JsonResponse
    {
        $searchTerm = $request->input('name');
        $products = $this->productService->autocompleteProductNames($searchTerm);
        return response()->json($products);
    }
}
