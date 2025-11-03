<?php

namespace App\Services\UserServices;

use App\Models\ShoppingCart;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StoreProduct;
use App\Services\UserServices\ProductRatingService;
use Illuminate\Support\Facades\DB;
use App\Services\StockService;
use App\Services\TotalPriceCalculationService;

class ShoppingCartService
{
    protected $stockService;
    protected $totalPriceCalculationService;
    protected $productRatingService;

    public function __construct(
        StockService $stockService,
        TotalPriceCalculationService $totalPriceCalculationService,
        ProductRatingService $productRatingService
    ) {
        $this->stockService = $stockService;
        $this->totalPriceCalculationService = $totalPriceCalculationService;
        $this->productRatingService = $productRatingService;
    }

    /**
     * Add an item to the shopping cart
     *
     * @param int $userId
     * @param int $productId
     * @param int $storeId
     * @param int|null $variantId
     * @param int $quantity
     * @return array
     * @throws \Exception
     */
    public function addItemToCart($userId, $productId, $storeId, $quantity, $variantId = null, $userRate = null)
    {
        return DB::transaction(function () use ($userId, $productId, $storeId, $quantity, $variantId, $userRate) {
            // Fetch the product with its associated store
            $product = Product::with(['stores' => function ($query) use ($storeId) {
                $query->where('store_id', $storeId);
            }])->findOrFail($productId);

            // Retrieve store-product relationship (pivot data)
            $storeProduct = $product->stores->first();
            if (!$storeProduct) {
                throw new \Exception("Product is not available in the selected store.");
            }

            // Check stock availability
            $this->stockService->isStockAvailable($productId, $storeId, $quantity, $variantId);

            // Check if the item is already in the cart
            $existingCartItem = ShoppingCart::where('user_id', $userId)
                ->where('product_id', $productId)
                ->where('store_id', $storeId)
                ->where('variant_id', $variantId)
                ->first();

            $price = $this->calculateItemPrice($productId, $storeId, $variantId, $quantity);

            if ($existingCartItem) {
                // Update the quantity if the item already exists
                $existingCartItem->quantity += $quantity;
                $price += $existingCartItem->price;
                $existingCartItem->price = $price;
                $existingCartItem->save();
            } else {
                // Add a new item to the cart
                ShoppingCart::create([
                    'user_id' => $userId,
                    'product_id' => $productId,
                    'store_product_id' => $storeProduct->pivot->id, // Get the ID from the pivot table
                    'variant_id' => $variantId,
                    'store_id' => $storeId,
                    'quantity' => $quantity,
                    'price' => $price,
                ]);
            }

            if ($userRate) {
                $this->productRatingService->addRating($userId, $productId, $storeId, $userRate);
            }

            // Deduct stock
            $this->stockService->deductStock($productId, $storeId, $quantity, $variantId);

            // Call the getCart method to return the updated cart details
            return $this->getCart($userId);
        });
    }


    /**
     * Update cart item quantity
     *
     * @param int $userId
     * @param int $productId
     * @param int $storeId
     * @param int|null $variantId
     * @param int $quantity
     * @return array
     * @throws \Exception
     */
    public function updateCartItemQuantity(
        $userId,
        $productId,
        $storeId,
        $variantId = null,
        $quantity = 0
    ) {
        return DB::transaction(function () use ($userId, $productId, $storeId, $variantId, $quantity) {
            // Find existing cart item
            $cartItem = $this->findCartItem($userId, $productId, $storeId, $variantId);

            // Calculate quantity difference
            $quantityDifference = $quantity - $cartItem->quantity;

            // If increasing quantity, validate stock for the additional quantity
            if ($quantityDifference > 0) {
                $this->validateStockAvailability(
                    $productId,
                    $storeId,
                    $quantityDifference, // Check stock for the extra quantity
                    $variantId
                );

                // Deduct additional stock
                $this->stockService->deductStock(
                    $productId,
                    $storeId,
                    $quantityDifference,
                    $variantId
                );
            } elseif ($quantityDifference < 0) {
                // Replenish stock for the reduced quantity
                $this->stockService->replenishStock(
                    $productId,
                    $storeId,
                    abs($quantityDifference),
                    $variantId
                );
            }

            // Update cart item
            $cartItem->quantity = $quantity;
            $cartItem->price = $this->calculateItemPrice($productId, $storeId, $variantId, $quantity);

            $cartItem->save();

            return $this->getCart($userId);
        });
    }

    private function calculateItemPrice($productId, $storeId, $variantId = null, $quantity = 1)

    {

        // If variant exists, prioritize variant pricing

        if ($variantId) {

            $variantPrice = ProductVariant::where('id', $variantId)

                ->whereHas('storeProductVariants', function ($query) use ($storeId) {

                    $query->where('store_id', $storeId);
                })

                ->first()

                ->storeProductVariants()

                ->where('store_id', $storeId)

                ->value('variant_price');



            return $variantPrice * $quantity;
        }



        // For products without variants, get price from store_product pivot

        $storeProductPrice = StoreProduct::where('store_id', $storeId)

            ->where('product_id', $productId)

            ->value('price');


        return $storeProductPrice * $quantity;
    }
    /**
     * Remove item from cart
     *
     * @param int $userId
     * @param int $productId
     * @param int $storeId
     * @param int|null $variantId
     * @return array
     * @throws \Exception
     */
    public function removeItemFromCart($userId, $cartItemId, $variantId = null)
    {
        return DB::transaction(function () use ($userId, $cartItemId) {
            // Find the cart item by ID and ensure it belongs to the user
            $cartItem = ShoppingCart::where('id', $cartItemId)
                ->where('user_id', $userId)
                ->firstOrFail();

            // Replenish stock
            $this->stockService->replenishStock(
                $cartItem->product_id,
                $cartItem->store_id,
                $cartItem->quantity,
                $cartItem->variant_id
            );

            // Remove the cart item
            $cartItem->delete();

            // Return the updated cart
            return $this->getCart($userId);
        });
    }


    /**
     * Clear entire cart
     *
     * @param int $userId
     * @return array
     */
    public function clearCart($userId)
    {
        return DB::transaction(function () use ($userId) {
            $cartItems = ShoppingCart::where('user_id', $userId)->get();
            // Replenish stock for all items
            foreach ($cartItems as $cartItem) {
                $this->productRatingService->addRating(
                    $userId,
                    $cartItem->product_id,
                    $cartItem->store_id,
                    0
                );
                $this->stockService->replenishStock(
                    $cartItem->product_id,
                    $cartItem->store_id,
                    $cartItem->quantity,
                    $cartItem->variant_id
                );
            }

            // Delete cart items
            ShoppingCart::where('user_id', $userId)->delete();

            return ['items' => [], 'total_price' => 0];
        });
    }

    /**
     * Get user's cart
     *
     * @param int $userId
     * @return array
     */
    public function getCart($userId)
    {
        // Retrieve cart items for the user with the necessary relationships
        $cartItems = ShoppingCart::with([
            'product',
            'variant',
            'store',
        ])
            ->where('user_id', $userId)
            ->get();

        // Check if the cart is empty
        if ($cartItems->isEmpty()) {
            return [
                'items' => [],
                'total_price' => 0
            ];
        }

        // Calculate the total price based on cart items
        $totalPrice = $this->totalPriceCalculationService->calculateTotal(
            $cartItems->map(function ($item) {
                return [
                    'product_id' => $item->product_id,
                    'variant_id' => $item->variant_id,
                    'quantity' => $item->quantity,
                    'store_id' => $item->store_id
                ];
            })->toArray(),
            $cartItems->first()->store_id ?? null
        );

        // Transform cart items to include detailed information
        $cartItems->transform(function ($item) {
            // Fetch the pivot details (store-product relationship)
            $storeProductPivot = DB::table('store_product')
                ->where('store_id', $item->store_id)
                ->where('product_id', $item->product_id)
                ->first();

            // Add pivot details to the item
            $item->pivot_details = $storeProductPivot;

            // Handle dynamic collection name for each store
            $storeCollectionName = 'store_' . $item->store_id . '_products';

            // Retrieve product image from the specific store's collection
            $productImage = $item->product->getFirstMediaUrl($storeCollectionName, 'thumb');

            // Add store-specific product image from pivot
            $item->product_image = $productImage ?: url('storage/default_product.png'); // Fallback to a default image if no image exists

            // Enhance variant information if exists
            if ($item->variant) {
                $item->variant_details = DB::table('product_variants')
                    ->where('id', $item->variant_id)
                    ->first();
            }

            return $item;
        });

        return [
            'items' => $cartItems,
            'total_price' => $totalPrice
        ];
    }


    /**
     * Find or create cart item
     *
     * @param int $userId
     * @param int $productId
     * @param int $storeId
     * @param int|null $variantId
     * @param int $quantity
     * @return ShoppingCart
     */
    private function findOrCreateCartItem(
        $userId,
        $productId,
        $storeId,
        $variantId = null,
        $quantity = 1
    ) {
        $cartItem = ShoppingCart::firstOrNew([
            'user_id' => $userId,
            'product_id' => $productId,
            'store_id' => $storeId,
            'variant_id' => $variantId
        ]);

        $cartItem->quantity += $quantity;
        $cartItem->save();

        return $cartItem;
    }

    /**
     * Find cart item
     *
     * @param int $userId
     * @param int $productId
     * @param int $storeId
     * @param int|null $variantId
     * @return ShoppingCart
     * @throws \Exception
     */
    private function findCartItem(
        $userId,
        $productId,
        $storeId,
        $variantId = null
    ) {
        return ShoppingCart::where('user_id', $userId)
            ->where('product_id', $productId)
            ->where('store_id', $storeId)
            ->where('variant_id', $variantId)
            ->firstOrFail();
    }

    /**
     * Validate stock availability
     *
     * @param int $productId
     * @param int $storeId
     * @param int $quantity
     * @param int|null $variantId
     * @throws \Exception
     */
    private function validateStockAvailability(
        $productId,
        $storeId,
        $quantity,
        $variantId = null
    ) {
        if (!$this->stockService->isStockAvailable(
            $productId,
            $storeId,
            $quantity,
            $variantId
        )) {
            throw new \Exception("Insufficient stock available.");
        }
    }

    /**
     * Validate quantity
     *
     * @param int $quantity
     * @throws \Exception
     */
    private function validateQuantity($quantity)
    {
        if ($quantity > 0) {
            throw new \Exception("Quantity must be greater than zero.");
        }
    }
}
