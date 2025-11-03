<?php

namespace App\Services\UserServices;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class UserProductService
{
    /**
     * Get all products with pagination.
     *
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getAllProducts(int $perPage = 10)
    {
        try {
            $products = Product::with([
                'category',
                'stores' => function ($query) {
                    $query->select('stores.id', 'stores.name', 'stores.description')
                        ->withPivot(['description', 'price', 'image', 'quantity']);
                },
                'variants' => function ($query) {
                    $query->with(['stores' => function ($storeQuery) {
                        $storeQuery->withPivot(['variant_price', 'variant_quantity']);
                    }]);
                }
            ])
                ->select('id', 'name', 'category_id')
                ->paginate($perPage);

            // Transform the products to include detailed information
            $products->getCollection()->transform(function ($product) {
                // Get product images (general product images)
                $product->product_images = $product->getMedia('products')->map(function ($media) {
                    return [
                        'url' => $media->getFullUrl(),
                        'name' => $media->file_name,
                        'mime_type' => $media->mime_type,
                        'size' => $media->size
                    ];
                });

                // Enhance stores information
                $product->stores->transform(function ($store) use ($product) {
                    // Retrieve store-specific product image using dynamic media collection name
                    $storeProductImages = $product->getMedia('store_' . $store->id . '_products');

                    // Add the store-specific product image URLs to the store
                    $store->product_images = $storeProductImages->map(function ($media) {
                        return [
                            'url' => $media->getFullUrl(),
                            'name' => $media->file_name,
                            'mime_type' => $media->mime_type,
                            'size' => $media->size
                        ];
                    });

                    // Add fallback for image stored in the pivot table
                    if (!$storeProductImages->isEmpty()) {
                        $store->product_image = $storeProductImages->first()->getFullUrl();
                    } else {
                        $store->product_image = $store->pivot->image
                            ? url('storage/' . $store->pivot->image)
                            : null;
                    }

                    return $store;
                });

                // Enhance variants information
                $product->variants->transform(function ($variant) {
                    // Add store-specific variant details
                    $variant->store_details = $variant->stores->map(function ($store) {
                        return [
                            'store_id' => $store->id,
                            'store_name' => $store->name,
                            'variant_price' => $store->pivot->variant_price,
                            'variant_quantity' => $store->pivot->variant_quantity
                        ];
                    });

                    return $variant;
                });

                return $product;
            });

            return $products;
        } catch (Exception $e) {
            Log::error('Error fetching products: ' . $e->getMessage());
            throw new Exception('Unable to fetch products at this time.');
        }
    }



    /**
     * Get a specific product by ID.
     *
     * @param int $productId
     * @return Product
     */
    /**
     * Get a specific product by ID.
     *
     * @param int $productId
     * @return Product
     */
    public function getProductById(int $productId): Product
    {
        try {
            // Fetch the product with related data
            $product = Product::with([
                'category',
                'variants' => function ($query) {
                    $query->with(['stores' => function ($storeQuery) {
                        $storeQuery->withPivot(['variant_price', 'variant_quantity']);
                    }]);
                },
                'stores' => function ($query) {
                    $query->withPivot(['price', 'description', 'image', 'quantity'])
                        ->select('stores.id', 'stores.name', 'stores.description', 'stores.image');
                }
            ])
                ->findOrFail($productId);

            // Get product images
            $product->product_images = $product->getMedia('products')->map(function ($media) {
                return [
                    'url' => $media->getFullUrl(),
                    'name' => $media->file_name,
                    'mime_type' => $media->mime_type,
                    'size' => $media->size
                ];
            });

            // Enhance stores information
            $product->stores->transform(function ($store) {
                // Add store-specific product image
                $store->product_image = $store->pivot->image
                    ? url('storage/' . $store->pivot->image)
                    : null;

                return $store;
            });

            // Enhance variants information
            $product->variants->transform(function ($variant) {
                // Add store-specific variant details
                $variant->store_details = $variant->stores->map(function ($store) {
                    return [
                        'store_id' => $store->id,
                        'store_name' => $store->name,
                        'variant_price' => $store->pivot->variant_price,
                        'variant_quantity' => $store->pivot->variant_quantity
                    ];
                });

                return $variant;
            });

            return $product;
        } catch (ModelNotFoundException $e) {
            Log::warning('Product not found: ' . $productId);
            throw new ModelNotFoundException('Product not found.');
        } catch (Exception $e) {
            Log::error('Error fetching product: ' . $e->getMessage());
            throw new Exception('Unable to fetch product at this time.');
        }
    }

    /**
     * Search products by name or description.
     *
     * @param string $searchTerm
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function searchProducts(string $searchTerm, int $perPage = 10)
    {
        try {
            return Product::with('category')
                ->where('name', 'LIKE', '%' . $searchTerm . '%')
                ->paginate($perPage);
        } catch (Exception $e) {
            dd($e);
            Log::error('Error searching products: ' . $e->getMessage());
            throw new Exception('Unable to search for products at this time.');
        }
    }

    /**
     * Autocomplete product names.
     *
     * @param string $searchTerm
     * @return Collection
     */
    public function autocompleteProductNames(string $searchTerm): Collection
    {
        try {
            return Product::where('name', 'LIKE', '%' . $searchTerm . '%')
                ->select('name')
                ->limit(10)
                ->get();
        } catch (Exception $e) {
            Log::error('Error autocompleting products: ' . $e->getMessage());
            throw new Exception('Unable to autocomplete products at this time.');
        }
    }
}
