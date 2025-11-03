<?php

namespace App\Services\UserServices;

use App\Models\Store;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class UserStoreService
{
    /**
     * Get all stores with pagination.
     *
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getAllStores(int $perPage = 10)
    {
        try {
            return Store::with(['products' => function ($query) {
                $query->select('products.id', 'products.name', 'products.category_id')
                    ->withPivot(['description', 'price', 'image', 'quantity']);
            }])
                ->select('id', 'name', 'description') // Exclude 'image' field, since we use media library
                ->paginate($perPage)
                ->through(function ($store) {
                    // Retrieve store image from media library
                    $storeLogoUrl = $store->getFirstMediaUrl('stores') ?: asset('storage/default_store.png');

                    // Add the image URL to the store data
                    $store->store_logo = $storeLogoUrl;

                    return $store;
                });
        } catch (Exception $e) {
            Log::error('Error fetching stores: ' . $e->getMessage());
            throw new Exception('Unable to fetch stores at this time.');
        }
    }

    /**
     * Get products of a specific store by its ID.
     *
     * @param int $storeId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getStoreProducts(int $storeId)
    {
        try {
            // Find the store or fail
            $store = Store::findOrFail($storeId);

            // Retrieve the store's products with categories if needed
            $products = $store->products()
                ->with('category') // Include category details
                ->get()
                ->map(function ($product) {
                    // Retrieve the product image using Spatie's Media Library
                    $productImageUrl = $product->getFirstMediaUrl('products') ?: asset('storage/default_product.png');

                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'category_id' => $product->category_id,
                        'category_name' => optional($product->category)->name, // Optional category name
                        'description' => $product->pivot->description ?? '',   // Description from pivot if exists
                        'price' => $product->pivot->price ?? 0,               // Price from pivot if exists
                        'quantity' => $product->pivot->quantity ?? 0,         // Quantity from pivot if exists
                        'image' => $productImageUrl,                          // Product image
                    ];
                });

            return $products;
        } catch (ModelNotFoundException $e) {
            Log::warning('Store not found: ' . $storeId);
            throw new ModelNotFoundException('Store not found.');
        } catch (Exception $e) {
            Log::error('Error fetching store products: ' . $e->getMessage());
            throw new Exception('Unable to fetch products for the store at this time.');
        }
    }


    /**
     * Search stores by name or description.
     *
     * @param string $searchTerm
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function searchStores(string $searchTerm, int $perPage = 10)
    {
        try {
            return Store::with('products')
                ->where('name', 'LIKE', '%' . $searchTerm . '%')
                ->orWhere('description', 'LIKE', '%' . $searchTerm . '%')
                ->paginate($perPage);
        } catch (Exception $e) {
            Log::error('Error searching stores: ' . $e->getMessage());
            throw new Exception('Unable to search for stores at this time.');
        }
    }

    /**
     * Autocomplete store names.
     *
     * @param string $searchTerm
     * @return Collection
     */
    public function autocompleteStoreNames(string $searchTerm): Collection
    {
        try {
            return Store::where('name', 'LIKE', '%' . $searchTerm . '%')
                ->select('name')
                ->limit(10)
                ->get();
        } catch (Exception $e) {
            Log::error('Error autocompleting store names: ' . $e->getMessage());
            throw new Exception('Unable to autocomplete stores at this time.');
        }
    }

    /**
     * Get a specific store by ID.
     *
     * @param int $storeId
     * @return Store
     */
    public function getStoreById(int $storeId): Store
    {
        try {
            return Store::with('products')
                ->findOrFail($storeId);
        } catch (ModelNotFoundException $e) {
            Log::warning('Store not found: ' . $storeId);
            throw new ModelNotFoundException('Store not found.');
        } catch (Exception $e) {
            Log::error('Error fetching store: ' . $e->getMessage());
            throw new Exception('Unable to fetch store at this time.');
        }
    }
}
