<?php

namespace App\Services\StoreOwnerServices;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Store;
use App\Models\StoreProduct;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ProductService
{
    // Fetch all products
    // Fetch all products

    public function getAllProducts($store_admin, $storeId)
    {
        // Check if the authenticated user owns the store
        $store = Store::where('id', $storeId)
            ->where('store_admin_id', $store_admin->id) // Assuming 'admin_id' is the column representing store ownership
            ->firstOrFail(); // If no store is found or the user is not the owner, this will throw a 404

        // Base URL for default images
        $defaultImageUrl = asset('storage/default_product.png'); // Adjust path as needed

        // Retrieve products associated with the specific store
        return StoreProduct::with([
            'product' => function ($query) {
                $query->with([
                    'category',
                    'variants' => function ($variantQuery) {
                        $variantQuery->with('productVariant');
                    }
                ]);
            }
        ])
            ->where('store_id', $storeId)
            ->get()
            // Transform the result to a more readable format
            ->map(function ($storeProduct) use ($storeId, $defaultImageUrl) {  // Use the $storeId and default image URL inside the closure
                // Retrieve the first product image or fallback to the default image
                $productImageUrl = $storeProduct->product->getFirstMediaUrl('store_' . $storeId . '_products', 'thumb') ?: $defaultImageUrl;
                $orderItemsCount = \App\Models\OrderItem::where('product_id', $storeProduct->product->id)
                    ->where('store_id', $storeId)
                    ->count();
                return [
                    'id' => $storeProduct->product->id,
                    'name' => $storeProduct->product->name,
                    'category' => $storeProduct->product->category->name,
                    'store_specific_price' => $storeProduct->price,
                    'store_specific_quantity' => $storeProduct->quantity,
                    'description' => $storeProduct->description,
                    'product_image' => $productImageUrl,  // Add product image or default image here
                    'order_items_count' => $orderItemsCount,  // Add the count of order items for this product

                ];
            });
    }

    // Fetch a specific product by ID
    public function getProductById($store_admin, $id, $storeId)
    {
        // Check if the authenticated user owns the store
        $store = Store::where('id', $storeId)
            ->where('store_admin_id', $store_admin->id)
            ->firstOrFail(); // Ensure the store belongs to the authenticated admin

        // Base URL for default images
        $defaultImageUrl = asset('storage/default_product.png'); // Adjust path as needed

        // Retrieve the product associated with the specific store and ID
        $storeProduct = StoreProduct::with([
            'product' => function ($query) {
                $query->with([
                    'category',
                    'variants' => function ($variantQuery) {
                        $variantQuery->with('productVariant');
                    }
                ]);
            }
        ])
            ->where('store_id', $storeId)
            ->where('product_id', $id)
            ->firstOrFail();  // Ensure a single product is returned or fail

        // Retrieve the first product image or fallback to the default image
        $productImageUrl = $storeProduct->product->getFirstMediaUrl('store_' . $storeId . '_products', 'thumb') ?: $defaultImageUrl;

        // Count the number of order items for this product in the store
        $orderItemsCount = \App\Models\OrderItem::where('product_id', $id)
            ->where('store_id', $storeId)
            ->count();

        // Transform the result to a more readable format
        return [
            'id' => $storeProduct->product->id,
            'name' => $storeProduct->product->name,
            'category' => $storeProduct->product->category->name,
            'store_specific_price' => $storeProduct->price,
            'store_specific_quantity' => $storeProduct->quantity,
            'description' => $storeProduct->description,
            'product_image' => $productImageUrl,  // Add product image or default image here
            'order_items_count' => $orderItemsCount,  // Add the count of order items for this product
        ];
    }



    public function createProduct($store_admin, $data)
    {
        return DB::transaction(function () use ($store_admin, $data) {
            // Check if product already exists
            $existingProduct = Product::where('name', $data['name'])->first();

            // Prepare store and pivot data
            $store = Store::where('id', $data['store_id'])
                ->where('store_admin_id', $store_admin->id) // Assuming 'admin_id' is the column representing store ownership
                ->firstOrFail(); // If no store is found or the user is not the owner, this will throw a 404

            $pivotData = [
                'description' => $data['store_product_description'] ?? null,
                'price' => $data['store_product_price'] ?? null,
                'quantity' => $data['store_product_quantity'] ?? null,
            ];

            if ($existingProduct) {
                // Attach product to store if not already attached, or update pivot data
                $existingProduct->stores()->syncWithoutDetaching([
                    $store->id => $pivotData
                ]);

                // Handle image upload
                $this->handleProductImage($existingProduct, $data, $store);

                // Handle variants if provided
                $this->handleProductVariants($existingProduct, $data, $store);

                // Return product with pivot details
                return $this->returnProductWithPivotDetails($existingProduct, $store->id);
            }

            // Create new product
            $productData = [
                'name' => $data['name'],
                'category_id' => $data['category_id'],
            ];
            $product = Product::create($productData);

            // Associate with store
            $product->stores()->attach($store->id, $pivotData);

            // Handle image upload
            $this->handleProductImage($product, $data, $store);

            // Handle variants if provided
            $this->handleProductVariants($product, $data, $store);

            // Return product with pivot details
            return $this->returnProductWithPivotDetails($product, $store->id);
        });
    }
    protected function returnProductWithPivotDetails($product, $storeId)
    {
        // Base URL for default images
        $defaultImageUrl = asset('storage/default_product.png'); // Adjust path as needed

        // Load the pivot details for the product related to the specific store
        $productWithPivot = $product->load(['stores' => function ($query) use ($storeId) {
            $query->where('store_id', $storeId);
        }]);

        // Get the pivot information from the loaded relationship
        $pivotDetails = $productWithPivot->stores->first()->pivot;

        // Retrieve the first product image or fallback to the default image
        $productImageUrl = $productWithPivot->getFirstMediaUrl('store_' . $storeId . '_products', 'thumb') ?: $defaultImageUrl;
        // Count the number of order items for this product in the store
        $orderItemsCount = \App\Models\OrderItem::where('product_id', $productWithPivot->id)
            ->where('store_id', $storeId)
            ->count();

        return [
            'product_id' => $productWithPivot->id,
            'name' => $productWithPivot->name,
            'category_id' => $productWithPivot->category_id,
            'product_image' => $productImageUrl, // Add product image or default image here
            'pivot_details' => [
                'store_id' => $storeId,
                'description' => $pivotDetails->description,
                'price' => $pivotDetails->price,
                'quantity' => $pivotDetails->quantity,
                'order_items_count' => $orderItemsCount,  // Add the count of order items for this product
            ],
        ];
    }


    // Update an existing product and its association with a store
    public function updateProduct($store_admin, $id, $data)
    {
        return DB::transaction(function () use ($store_admin, $id, $data) {
            // Find the product by its ID
            $product = Product::findOrFail($id);

            // Handle image update via Spatie Media Library (if provided)
            if (isset($data['image']) && isset($data['store_id'])) {
                $store = Store::findOrFail($data['store_id']);
                $storeCollectionName = 'store_' . $store->id . '_products';

                // Update image in the store-specific collection
                if ($product->hasMedia($storeCollectionName)) {
                    $product->clearMediaCollection($storeCollectionName);
                }
                $product->addMedia($data['image'])->toMediaCollection($storeCollectionName);
            }

            // Ensure that the store exists and the admin is the owner
            $store = Store::where('id', $data['store_id'])
                ->where('store_admin_id', $store_admin->id) // Assuming 'admin_id' is the column representing store ownership
                ->firstOrFail(); // Throws 404 if no store is found or the user is not the owner

            // Check if the product is already associated with the store
            $existingStoreProduct = $store->products()->where('product_id', $product->id)->first();

            // Define pivot data to be updated
            $pivotData = [
                'description' => $data['store_product_description'] ?? null,
                'price' => $data['store_product_price'] ?? null,
                'quantity' => $data['store_product_quantity'] ?? null,
            ];

            if ($existingStoreProduct) {
                // Update pivot data if the product already exists in the store
                $store->products()->updateExistingPivot($product->id, $pivotData);
            }

            // Handle product variants if provided
            if (isset($data['variants'])) {
                $this->handleProductVariants($product, $data, $store);
            }

            // Return product with updated pivot details
            return $this->returnProductWithPivotDetails($product, $store->id);
        });
    }


    // Delete a product
    public function deleteProduct($store_admin, $productId, $store_id)
    {
        return DB::transaction(function () use ($store_admin, $productId, $store_id) {

            $product = Product::findOrFail($productId);

            // Find the store by its ID and check if the admin owns the store
            $store = Store::where('id', $store_id)
                ->where('store_admin_id', $store_admin->id) // Ensure admin is the owner
                ->firstOrFail(); // Throws 404 if store is not found or the user is not the owner

            // Check if the product is associated with the store
            $storeProduct = $store->products()->where('product_id', $product->id)->first();
            if ($storeProduct) {
                // Remove the product from the store's pivot table (detach the product)
                $store->products()->detach($product->id);

                // clear media related to the product for this specific store
                $product->clearMediaCollection('store_' . $store->id . '_products');

                // Return success message or details if needed
                return response()->json(['message' => 'Product removed from store successfully.'], 200);
            } else {
                return response()->json(['error' => 'Product not found in the store.'], 404);
            }
        });
    }

    // Search products by name, description, or category
    public function searchProducts($query)
    {
        return Product::with('category', 'variants', 'media')
            ->where('name', 'like', '%' . $query . '%')
            ->orWhere('description', 'like', '%' . $query . '%')
            ->orWhereHas('category', function ($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%');
            })
            ->get();
    }
    public function autocompleteProducts($query)
    {
        return Product::where('name', 'LIKE', '%' . $query . '%')
            ->take(5)
            ->get();
    }
    private function handleProductImage($product, $request, $store)
    {
        if ($request->hasFile('image')) {
            $storeCollectionName = 'store_' . $store->id . '_products';
            $product->addMediaFromRequest('image')->toMediaCollection($storeCollectionName);
        }
    }



    private function handleProductVariants($product, $data, $store)

    {

        // Check if variants are provided

        if (!isset($data['variants']) || !is_array($data['variants'])) {

            return;
        }


        // Get the store product pivot record

        $storeProduct = $product->stores()

            ->where('store_id', $store->id)

            ->first();


        // Process each variant

        foreach ($data['variants'] as $variantData) {

            // Create variant if not exists

            $variant = ProductVariant::firstOrCreate([

                'product_id' => $product->id,

                'variant_name' => $variantData['variant_name'] ?? 'default',

                'variant_value' => $variantData['variant_value'] ?? 'default',

            ], [

                'price' => $variantData['price'] ?? null,

            ]);


            // Attach variant to store product with store-specific details

            $storeProduct->variants()->attach($variant, [

                'variant_price' => $variantData['variant_price'] ?? $variant->price,

                'variant_quantity' => $variantData['variant_quantity'] ?? 0,

                'store_id' => $store->id,

                'product_id' => $product->id,

            ]);
        }
    }
}
