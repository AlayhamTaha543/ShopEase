<?php

namespace App\Services\StoreOwnerServices;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Store;
use Illuminate\Support\Facades\DB;

class StoreService
{
    // Fetch all stores for the authenticated admin
    public function getAllStores($store_admin)
    {
        $store_admin_id = $store_admin->id;
        $defaultImageUrl = asset('storage/default_store.png');

        $stores = Store::where('store_admin_id', $store_admin_id)->get();

        $storeCounter = 1; // Initialize counter

        return $stores->mapWithKeys(function ($store) use ($defaultImageUrl, &$storeCounter) {
            // Store logo retrieval from media library or default image
            $storeLogoUrl = $store->getFirstMediaUrl('stores', 'thumb') ?: $defaultImageUrl;

            // Retrieve store orders using the existing method
            $storeOrders = $this->getStoreOrders($store->id);

            // Calculate total order value by summing individual item prices
            $totalOrderValue = $this->totalOrderValue($storeOrders);

            // Prepare the store data
            $storeData = [
                'id' => $store->id,
                'name' => $store->name,
                'description' => $store->description,
                'store_logo' => $storeLogoUrl,
                'categories_count' => $store->products()->distinct('category_id')->count('category_id'),
                'products_count' => $store->products()->count(),
                'total_orders' => $storeOrders->count(),
                'total_order_value' => $totalOrderValue,
                'orders' => $storeOrders
            ];

            // Use store number in the key
            $key = 'store_' . $storeCounter++;
            // Return the store data with the store number as the key
            return [$key => $storeData];
        });
    }



    protected function getStoreOrders($store_id)
    {
        // Retrieve orders through order items
        return OrderItem::where('store_id', $store_id)
            ->with([
                'product' => function ($productQuery) {
                    $productQuery->select('id', 'name');
                },
                'variant' => function ($variantQuery) {
                    $variantQuery->select('id', 'variant_name', 'variant_value');
                }
            ])
            ->get()
            ->groupBy('order_id')
            ->map(function ($orderItems) {
                // Get the first order item to access order details
                $firstItem = $orderItems->first();
                $order = $firstItem->order;

                return [
                    'order_id' => $order->id,
                    'user' => [
                        'id' => $order->user->id,
                        'name' => $order->user->name,
                        'email' => $order->user->email
                    ],
                    'status' => $order->status,
                    'payment_method' => $order->payment_method,
                    'created_at' => $order->created_at,
                    'items' => $orderItems->map(function ($item) {
                        return [
                            'product_id' => $item->product_id,
                            'product_name' => $item->product->name,
                            'variant_id' => $item->variant_id,
                            'variant_name' => $item->variant ? $item->variant->variant_name : null,
                            'quantity' => $item->quantity,
                            'price' => $item->price
                        ];
                    })
                ];
            });
    }
    protected function totalOrderValue($storeOrders)
    {
        return $storeOrders->flatMap(function ($order) {
            return collect($order['items'])->map(function ($item) {
                return $item['price'] * $item['quantity'];
            });
        })->sum();
    }
    // Fetch a specific store by ID for the authenticated admin
    public function getStoreById($adminId, $storeId)
    {
        // First, check if the store belongs to the admin
        $store = Store::where('id', $storeId)
            ->where('store_admin_id', $adminId)
            ->first();

        // If no store is found, throw an exception or return an error response
        if (!$store) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException(
                "Store not found or you do not have permission to access this store."
            );
        }

        $defaultImageUrl = asset('storage/default_store.png');

        // Store logo retrieval
        $storeLogoUrl = $store->getFirstMediaUrl('store_logos', 'thumb') ?: $defaultImageUrl;

        // Retrieve store orders using the existing method
        $storeOrders = $this->getStoreOrders($store->id);

        // Calculate total order value by summing individual item prices
        $totalOrderValue = $this->totalOrderValue($storeOrders);

        return [
            'id' => $store->id,
            'name' => $store->name,
            'description' => $store->description,
            'store_logo' => $storeLogoUrl,
            'categories_count' => $store->products()->distinct('category_id')->count('category_id'),
            'products_count' => $store->products()->count(),
            'total_orders' => $storeOrders->count(),
            'total_order_value' => $totalOrderValue,
            'orders' => $storeOrders
        ];
    }

    // Create a new store
    public function createStore($store_admin, $data)
    {
        return DB::transaction(function () use ($store_admin, $data) {
            // Check if store already exists for the store admin
            $existingStore = Store::where('name', $data['name'])
                ->where('store_admin_id', $store_admin)
                ->first();

            if ($existingStore) {
                // Update existing store data
                $existingStore->update([
                    'description' => $data['description'] ?? $existingStore->description,
                ]);

                // Handle image upload
                $this->handleStoreImage($existingStore, $data);

                return $this->returnStoreDetails($existingStore);
            }

            // Create new store
            $storeData = [
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'store_admin_id' => $store_admin,
            ];

            $newStore = Store::create($storeData);

            // Handle image upload
            $this->handleStoreImage($newStore, $data);
            // Return the newly created store with details
            return $this->returnStoreDetails($newStore);
        });
    }


    // Update an existing store
    public function updateStore($storeAdminId, $storeId, $data)
    {
        $defaultImageUrl = asset('storage/default_store.png');

        $store = Store::where('store_admin_id', $storeAdminId)->findOrFail($storeId);

        // Update store data
        $store->update($data);
        // Handle image update via Spatie Media Library
        if (isset($data['image'])) {
            // Remove old image if exists
            if ($store->hasMedia('image')) {
                $store->clearMediaCollection('stores');
            }

            // Add the new image
            $store->addMediaFromRequest($data['image'])->toMediaCollection('stores');
        }
        $storeLogoUrl = $store->getFirstMediaUrl('store_logos', 'thumb') ?: $defaultImageUrl;
        return ['store' => $store, 'image' => $storeLogoUrl];
    }

    // Delete a store
    public function deleteStore($adminId, $storeId)
    {
        $store = Store::where('store_admin_id', $adminId)->findOrFail($storeId);

        // Delete media related to the store
        $store->clearMediaCollection('store_images');

        // Delete the store
        return $store->delete();
    }
    public function searchStores($query)
    {
        return Store::with('products', 'admin')
            ->whereRaw("MATCH(name, description) AGAINST(? IN NATURAL LANGUAGE MODE)", [$query])
            ->get();
    }
    public function autocompleteStores($query)
    {
        return Store::where('name', 'LIKE', '%' . $query . '%')
            ->take(5)
            ->get();
    }
    private function handleStoreImage($store, $data)
    {
        if (isset($data['image'])) {
            // Add or replace store image
            $storeCollectionName = 'stores';
            $store->addMediaFromRequest('image')
                ->toMediaCollection($storeCollectionName);
            // dd($data['image'], $store);
        }
    }
    private function returnStoreDetails($store)
    {
        $defaultImageUrl = asset('storage/default_store.png'); // Adjust path as needed
        $storeImageUrl = $store->getFirstMediaUrl('stores', 'thumb') ?: $defaultImageUrl;
        return [
            'id' => $store->id,
            'name' => $store->name,
            'description' => $store->description,
            'image_url' => $storeImageUrl,  // Correctly fetches the image from 'store_images' collection
            'created_at' => $store->created_at,
            'updated_at' => $store->updated_at,
        ];
    }
}
