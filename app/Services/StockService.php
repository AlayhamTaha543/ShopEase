<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Store;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Check if stock is available for a given product and quantity in a specific store
     *
     * @param int $productId
     * @param int $storeId
     * @param int $quantity
     * @param int|null $variantId
     * @return bool
     * @throws \Exception
     */
    public function isStockAvailable(
        int $productId,
        int $storeId,
        int $quantity,
        ?int $variantId = null
    ): bool {
        // Find the store product pivot
        $storeProduct = DB::table('store_product')
            ->where('store_id', $storeId)
            ->where('product_id', $productId)
            ->first();

        // Check if product exists in store
        if (!$storeProduct) {
            throw new \Exception("Product not found in store with ID: " . $storeId);
        }

        // If no specific variant is provided, check overall product stock
        if ($variantId === null) {
            return $storeProduct->quantity >= $quantity;
        }

        // Check stock for a specific variant
        $variantStock = DB::table('store_product_variants')
            ->where('store_product_id', $storeProduct->id)
            ->where('product_variant_id', $variantId)
            ->first();

        if (!$variantStock) {
            throw new \Exception("Variant not found in store product");
        }

        return $variantStock->variant_quantity >= $quantity;
    }

    /**
     * Deduct stock after order confirmation
     *
     * @param int $productId
     * @param int $storeId
     * @param int $quantity
     * @param int|null $variantId
     * @throws \Exception
     */
    public function deductStock(
        int $productId,
        int $storeId,
        int $quantity,
        ?int $variantId = null
    ) {
        DB::transaction(function () use ($productId, $storeId, $quantity, $variantId) {
            // Check stock availability first
            if (!$this->isStockAvailable($productId, $storeId, $quantity, $variantId)) {
                throw new \Exception("Insufficient stock for product in store");
            }

            // Find the store product pivot
            $storeProduct = DB::table('store_product')
                ->where('store_id', $storeId)
                ->where('product_id', $productId)
                ->first();

            // Deduct overall product stock
            DB::table('store_product')
                ->where('id', $storeProduct->id)
                ->decrement('quantity', $quantity);

            // If variant is specified, deduct variant-specific stock
            if ($variantId !== null) {
                DB::table('store_product_variants')
                    ->where('store_product_id', $storeProduct->id)
                    ->where('product_variant_id', $variantId)
                    ->decrement('variant_quantity', $quantity);
            }
        });
    }

    /**
     * Replenish stock (e.g., if an order is canceled)
     *
     * @param int $productId
     * @param int $storeId
     * @param int $quantity
     * @param int|null $variantId
     * @throws \Exception
     */
    public function replenishStock(
        int $productId,
        int $storeId,
        int $quantity,
        ?int $variantId = null
    ) {
        DB::transaction(function () use ($productId, $storeId, $quantity, $variantId) {
            // Find the store product pivot
            $storeProduct = DB::table('store_product')
                ->where('store_id', $storeId)
                ->where('product_id', $productId)
                ->first();

            if (!$storeProduct) {
                throw new \Exception("Product not found in store with ID: " . $storeId);
            }

            // Replenish overall product stock
            DB::table('store_product')
                ->where('id', $storeProduct->id)
                ->increment('quantity', $quantity);

            // If variant is specified, replenish variant-specific stock
            if ($variantId !== null) {
                DB::table('store_product_variants')
                    ->where('store_product_id', $storeProduct->id)
                    ->where('product_variant_id', $variantId)
                    ->increment('variant_quantity', $quantity);
            }
        });
    }

    /**
     * Get current stock for a product in a specific store
     *
     * @param int $productId
     * @param int $storeId
     * @param int|null $variantId
     * @return int
     * @throws \Exception
     */
    public function getCurrentStock(
        int $productId,
        int $storeId,
        ?int $variantId = null
    ): int {
        // Find the store product pivot
        $storeProduct = DB::table('store_product')
            ->where('store_id', $storeId)
            ->where('product_id', $productId)
            ->first();

        if (!$storeProduct) {
            throw new \Exception("Product not found in store with ID: " . $storeId);
        }

        // If no specific variant is provided, return overall product stock
        if ($variantId === null) {
            return $storeProduct->quantity ?? 0;
        }

        // Get stock for a specific variant
        $variantStock = DB::table('store_product_variants')
            ->where('store_product_id', $storeProduct->id)
            ->where('product_variant_id', $variantId)
            ->first();

        if (!$variantStock) {
            throw new \Exception("Variant not found in store product");
        }

        return $variantStock->variant_quantity ?? 0;
    }
}
