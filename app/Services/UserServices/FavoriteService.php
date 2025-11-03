<?php

namespace App\Services\UserServices;

use App\Models\Favorite;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ShoppingCart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Store;
use App\Models\StoreProduct;
use App\Models\StoreProductVariant;
use App\Services\StockService;
use App\Services\TotalPriceCalculationService;
use Illuminate\Support\Facades\DB;

class FavoriteService
{
    protected $stockService;
    protected $totalPriceCalculationService;

    public function __construct(
        StockService $stockService,
        TotalPriceCalculationService $totalPriceCalculationService
    ) {
        $this->stockService = $stockService;
        $this->totalPriceCalculationService = $totalPriceCalculationService;
    }

    /**
     * Add product to favorites
     *
     * @param int $userId
     * @param int $productId
     * @param int $storeId
     * @param int|null $variantId
     * @return Favorite
     * @throws \Exception
     */
    public function addProductToFavorites($userId, $productId, $storeId, $variantId = null)
    {
        // Find the store product
        $storeProduct = StoreProduct::where('store_id', $storeId)
            ->where('product_id', $productId)
            ->first();

        if (!$storeProduct) {
            throw new \Exception("Product not found in the specified store.");
        }

        // Check if variant exists if provided
        if ($variantId) {
            $storeProductVariant = StoreProductVariant::where('store_product_id', $storeProduct->id)
                ->where('product_variant_id', $variantId)
                ->first();

            if (!$storeProductVariant) {
                throw new \Exception("Variant not found in the specified store product.");
            }
        }

        // Check if the product already exists in the user's favorites
        $favorite = Favorite::where('user_id', $userId)
            ->where('product_id', $productId)
            ->where('store_product_id', $storeProduct->id)
            ->when($variantId, function ($query) use ($variantId) {
                return $query->where('store_product_variant_id', $variantId);
            })
            ->first();

        if ($favorite) {
            throw new \Exception("Product is already in your favorites.");
        }

        // Create a new favorite entry
        return Favorite::create([
            'user_id' => $userId,
            'product_id' => $productId,
            'store_product_id' => $storeProduct->id,
            'store_product_variant_id' => $variantId
        ]);
    }

    /**
     * Show all favorites for a user
     *
     * @param int $userId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function showAllFavorites($userId): array
    {
        $favorites = Favorite::with([
            'product',
            'storeProductVariant',
            'storeProduct.store' // Eager load the store relationship through storeProduct
        ])
            ->where('user_id', $userId)
            ->select('id', 'user_id', 'product_id', 'store_product_id')
            ->get();

        if ($favorites->isEmpty()) {
            return [
                'items' => [],
            ];
        }

        $favorites->transform(function ($favorite) {
            // Fetch pivot details from the store_product table
            $storeProductPivot = DB::table('store_product')
                ->where('store_id', $favorite->storeProduct->store_id ?? null)
                ->where('product_id', $favorite->product_id)
                ->first();

            // Add pivot details to the favorite item
            $favorite->pivot_details = $storeProductPivot;

            // Retrieve store-specific product image using the dynamic media collection name
            if ($favorite->storeProduct) {
                $productImages = $favorite->product->getMedia('store_' . $favorite->storeProduct->store_id . '_products');

                // Assign product image from the dynamic collection or fallback to pivot image
                $favorite->product_image = !$productImages->isEmpty()
                    ? $productImages->first()->getFullUrl()
                    : ($storeProductPivot->image ? url('storage/' . $storeProductPivot->image) : null);
            } else {
                // Fallback if storeProduct is missing
                $favorite->product_image = $storeProductPivot->image
                    ? url('storage/' . $storeProductPivot->image)
                    : null;
            }

            // Add store name from the relationship
            $favorite->store_name = $favorite->storeProduct->store->name ?? null;

            return $favorite;
        });

        return [
            'items' => $favorites,
        ];
    }

    /**
     * Add item from favorites to shopping cart
     *
     * @param int $userId
     * @param int $favoriteId
     * @param int $quantity
     * @return ShoppingCart
     * @throws \Exception
     */
    public function addFromFavoriteToShoppingCart($userId, $favoriteId, $quantity = 1)
    {
        return DB::transaction(function () use ($userId, $favoriteId, $quantity) {
            // Fetch the favorite item for the user
            $favorite = Favorite::where('user_id', $userId)
                ->findOrFail($favoriteId);

            // Get the store product
            $storeProduct = $favorite->storeProduct;

            // Validate stock availability
            $this->stockService->isStockAvailable(
                $favorite->product_id,
                $storeProduct->store_id,
                $quantity,
                $favorite->store_product_variant_id
            );

            // Check if the item is already in the cart
            $cartItem = ShoppingCart::where('user_id', $userId)
                ->where('product_id', $favorite->product_id)
                ->where('store_id', $storeProduct->store_id)
                ->where('variant_id', $favorite->store_product_variant_id)
                ->first();

            // If the item exists, update the quantity
            if ($cartItem) {
                $cartItem->quantity += $quantity;
                $cartItem->save();
            } else {
                // Otherwise, create a new cart item
                $cartItem = ShoppingCart::create([
                    'user_id' => $userId,
                    'product_id' => $favorite->product_id,
                    'store_id' => $storeProduct->store_id,
                    'variant_id' => $favorite->store_product_variant_id,
                    'quantity' => $quantity,
                ]);
            }

            // Deduct stock
            $this->stockService->deductStock(
                $favorite->product_id,
                $storeProduct->store_id,
                $quantity,
                $favorite->store_product_variant_id
            );

            return $cartItem;
        });
    }

    /**
     * Add item from favorites to order
     *
     * @param int $userId
     * @param int $favoriteId
     * @param int $quantity
     * @param int|null $orderId
     * @param int|null $storeId
     * @return array
     * @throws \Exception
     */
    public function addFromFavoriteToOrder($userId, $favoriteId, $quantity, $orderId = null, $storeId = null)
    {
        return DB::transaction(function () use ($userId, $favoriteId, $quantity, $orderId, $storeId) {
            // Fetch the favorite item for the user
            $favorite = Favorite::where('user_id', $userId)
                ->findOrFail($favoriteId);

            // Get the store product
            $storeProduct = $favorite->storeProduct;

            // If no order ID is provided, create a new order
            if (!$orderId) {
                // Use the store from the favorite item if not specified
                $orderStore = $storeId
                    ? Store::findOrFail($storeId)
                    : Store::findOrFail($storeProduct->store_id);

                $order = Order::create([
                    'user_id' => $userId,
                    'store_id' => $orderStore->id,
                    'status' => 'pending', // Initial status
                    'total_price' => 0,
                    // To be set later
                ]);

                $orderId = $order->id;
            } else {
                // Find existing order
                $order = Order::where('user_id', $userId)
                    ->findOrFail($orderId);

                // Ensure the order is not already completed or canceled
                if (in_array($order->status, ['completed', 'canceled'])) {
                    throw new \Exception("Order cannot be edited.");
                }
            }

            // Validate stock availability
            $this->stockService->isStockAvailable(
                $favorite->product_id,
                $storeProduct->store_id,
                $quantity,
                $favorite->store_product_variant_id
            );

            // Determine price
            $price = $favorite->store_product_variant_id
                ? StoreProductVariant::find($favorite->store_product_variant_id)->variant_price
                : $storeProduct->price;

            // Add the product to the order
            $orderItem = OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $favorite->product_id,
                'store_id' => $storeProduct->store_id,
                'variant_id' => $favorite->store_product_variant_id,
                'quantity' => $quantity,
                'price' => $price
            ]);

            // Deduct stock
            $this->stockService->deductStock(
                $favorite->product_id,
                $storeProduct->store_id,
                $quantity,
                $favorite->store_product_variant_id
            );

            // Update order total
            $order->total_price = $this->totalPriceCalculationService->addProductToTotal(
                $order->total_price,
                $favorite->product_id,
                $storeProduct->store_id,
                $quantity,
                $favorite->store_product_variant_id
            );
            $order->save();

            return [
                'order' => $order,
                'order_item' => $orderItem
            ];
        });
    }
    /**
     * Add item from favorites to order (create new order if not exists)
     *
     * @param int $userId
     * @param array $favoriteDetails
     * @return Order
     * @throws \Exception
     */
    public function addFromFavoriteToNewOrExistingOrder(
        int $userId,
        array $favoriteDetails
    ) {
        return DB::transaction(function () use ($userId, $favoriteDetails) {
            // Validate required fields
            $this->validateFavoriteOrderDetails($favoriteDetails);

            // Find or create order
            $order = Order::where('user_id', $userId)
                ->where('store_id', $favoriteDetails['store_id'])
                ->where('status', 'pending')
                ->first();

            if (!$order) {
                // Create new order if not exists
                $order = Order::create([
                    'user_id' => $userId,
                    'store_id' => $favoriteDetails['store_id'],
                    'status' => 'pending',
                    'total_price' => 0,
                    'payment_method' => $favoriteDetails['payment_method'] ?? null
                ]);
            }

            // Process favorites to order items
            $totalPrice = 0;
            foreach ($favoriteDetails['favorites'] as $favoriteItem) {
                // Fetch the favorite item
                $favorite = Favorite::where('user_id', $userId)
                    ->findOrFail($favoriteItem['favorite_id']);

                // Validate stock and add to order
                $orderItem = $this->addFavoriteItemToOrder(
                    $order,
                    $favoriteItem['favorite_id'],
                    $favoriteItem['quantity'],
                    $userId
                );

                // Accumulate total price
                $totalPrice += $orderItem->price * $orderItem->quantity;
            }

            // Update order total price
            $order->total_price = $totalPrice;
            $order->save();

            return $order;
        });
    }

    /**
     * Add a single favorite item to order
     *
     * @param Order $order
     * @param Favorite $favorite
     * @param int $quantity
     * @return OrderItem
     * @throws \Exception
     */
    private function addFavoriteItemToOrder(
        Order $order,
        int $favoriteId,
        int $quantity,
        int $userId
    ): OrderItem {
        $favorite = Favorite::where('user_id', $userId)
            ->findOrFail($favoriteId);

        // Get the store product
        $storeProduct = $favorite->storeProduct;

        // Validate stock availability
        $this->stockService->isStockAvailable(
            $favorite->product_id,
            $storeProduct->store_id,
            $quantity,
            $favorite->store_product_variant_id
        );

        // Determine price
        $price = $favorite->store_product_variant_id
            ? StoreProductVariant::find($favorite->store_product_variant_id)->variant_price
            : $storeProduct->price;

        // Create order item
        $orderItem = OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $favorite->product_id,
            'store_id' => $storeProduct->store_id,
            'variant_id' => $favorite->store_product_variant_id,
            'quantity' => $quantity,
            'price' => $price
        ]);

        // Deduct stock
        $this->stockService->deductStock(
            $favorite->product_id,
            $storeProduct->store_id,
            $quantity,
            $favorite->store_product_variant_id
        );

        return $orderItem;
    }

    /**
     * Validate favorite order details
     *
     * @param array $details
     * @throws \Exception
     */
    private function validateFavoriteOrderDetails(array $details)
    {
        // Check required fields
        $requiredFields = ['store_id', 'favorites'];
        foreach ($requiredFields as $field) {
            if (!isset($details[$field])) {
                throw new \Exception("Missing required field: {$field}");
            }
        }

        // Validate favorites array
        if (!is_array($details['favorites']) || empty($details['favorites'])) {
            throw new \Exception("Favorites list cannot be empty");
        }

        // Validate each favorite item
        foreach ($details['favorites'] as $item) {
            if (!isset($item['favorite_id']) || !isset($item['quantity'])) {
                throw new \Exception("Each favorite item must have 'favorite_id' and 'quantity'");
            }
        }
    }
    public function removeFavorite(int $userId, int $favoriteId): void
    {
        // Find the favorite item
        $favorite = Favorite::where('user_id', $userId)
            ->findOrFail($favoriteId);

        // Delete the favorite item
        $favorite->delete();
    }
}
