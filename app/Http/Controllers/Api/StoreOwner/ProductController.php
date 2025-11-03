<?php

/**

 * ProductController

 *

 * This controller handles product-related operations for store owners.

 *

 * @package App\Http\Controllers

 */

namespace App\Http\Controllers\Api\StoreOwner;

use App\Http\Controllers\Controller;
use App\Services\StoreOwnerServices\ProductService;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;

use Illuminate\Validation\ValidationException;


class ProductController extends Controller

{

    private $productService;


    /**

     * Create a new controller instance.

     *

     * @param ProductService $productService

     */

    public function __construct(ProductService $productService)

    {

        $this->productService = $productService;
    }


    /**

     * Display a listing of the products.

     *

     * @return \Illuminate\Http\Response

     */

    // ProductController.php


    public function index(Request $request)

    {

        try {
            $storeAdmin = $request->user();
            $storeId = $request->input('store_id');

            $products = $this->productService->getAllProducts($storeAdmin, $storeId);

            return response()->json($products, 200);
        } catch (\Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function show(Request $request)
    {

        try {
            $storeAdmin = $request->user();
            $productId = $request->input('product_id');
            $storeId = $request->input('store_id');

            $product = $this->productService->getProductById($storeAdmin, $productId, $storeId);

            return response()->json($product, 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['error' => 'Product not found'], 404);
        } catch (\Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function store(Request $request)

    {

        try {
            $storeAdmin = $request->user();
            // Updated validation to include optional variants

            $validator = Validator::make($request->all(), [

                'name' => 'required|string|max:255',

                'category_id' => 'required|exists:categories,id',

                'store_id' => 'required|exists:stores,id',

                'store_product_description' => 'nullable|string',

                'store_product_price' => 'nullable|numeric|min:0',

                'store_product_quantity' => 'nullable|integer|min:0',

                'image' => 'nullable|file|image',

                'variants' => 'nullable|array',

                'variants.*.variant_name' => 'string',

                'variants.*.variant_value' => 'string',

                'variants.*.variant_price' => 'nullable|numeric|min:0',

                'variants.*.variant_quantity' => 'nullable|integer|min:0'

            ]);
            if ($validator->fails()) {

                throw new ValidationException($validator);
            }


            $product = $this->productService->createProduct($storeAdmin, $request);


            return response()->json($product, 201);
        } catch (ValidationException $e) {

            return response()->json(['error' => $e->validator->getMessageBag()], 422);
        } catch (\Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function update(Request $request)
    {
        try {
            $storeAdmin = $request->user();
            // Similar validation to store method, but include productId
            $validator = Validator::make($request->all(), [
                'product_id' => 'required|exists:products,id',
                'store_id' => 'required|exists:stores,id',
                'store_product_description' => 'nullable|string',
                'store_product_price' => 'nullable|numeric|min:0',
                'store_product_quantity' => 'nullable|integer|min:0',
                'image' => 'nullable|file|image',
                'variants' => 'nullable|array',
                'variants.*.variant_name' => 'string',
                'variants.*.variant_value' => 'string',
                'variants.*.variant_price' => 'nullable|numeric|min:0',
                'variants.*.variant_quantity' => 'nullable|integer|min:0'
            ]);

            if ($validator->fails()) {
                throw new ValidationException($validator);
            }

            $productId = $request->input('product_id');
            $product = $this->productService->updateProduct($storeAdmin, $productId, $request->all());

            return response()->json($product, 200);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->validator->getMessageBag()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }



    public function destroy(Request $request)

    {
        $storeAdmin = $request->user();

        try {
            $productId = $request->input('product_id');
            $storeId = $request->input('store_id');
            $this->productService->deleteProduct($storeAdmin, $productId, $storeId);

            return response()->json(['message' => 'Product deleted successfully'], 200);
        } catch (\Exception $e) {
            dd($e);

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function search(Request $request)

    {

        try {

            $query = $request->input('query');

            $products = $this->productService->searchProducts($query);

            return response()->json($products, 200);
        } catch (\Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function autocomplete(Request $request)

    {

        try {

            $query = $request->input('query');

            $products = $this->productService->autocompleteProducts($query);

            return response()->json($products, 200);
        } catch (\Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
