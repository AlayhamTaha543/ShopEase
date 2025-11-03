<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Store;
use Illuminate\Support\Facades\DB;

class TotalPriceCalculationService
{
    /**
     * Calculate the total for a shopping cart or an order
     *
     * @param array $items
     * @param int $storeId
     * @return float
     */
    public function calculateTotal($items, int $storeId)
    {
        $total = 0;

        foreach ($items as $item) {
            // Find the store product pivot
            $storeProduct = DB::table('store_product')
                ->where('store_id', $storeId)
                ->where('product_id', $item['product_id'])
                ->first();

            if (!$storeProduct) {
                throw new \Exception("Product not found in store");
            }

            // Determine price based on variant or store product
            if (isset($item['variant_id'])) {
                $variantPrice = DB::table('store_product_variants')
                    ->where('store_product_id', $storeProduct->id)
                    ->where('product_variant_id', $item['variant_id'])
                    ->value('variant_price');

                if ($variantPrice === null) {
                    throw new \Exception("Variant not found in store product");
                }

                $price = $variantPrice;
            } else {

                $price = $storeProduct->price;
            }

            $total += $price * $item['quantity'];
        }

        return $total;
    }

    /**
     * Add a product's price to the total
     *
     * @param float $total
     * @param int $productId
     * @param int $storeId
     * @param int $quantity
     * @param int|null $variantId
     * @return float
     */
    public function addProductToTotal(
        $total,
        int $productId,
        int $storeId,
        int $quantity,
        ?int $variantId = null
    ) {
        // Find the store product pivot
        $storeProduct = DB::table('store_product')
            ->where('store_id', $storeId)
            ->where('product_id', $productId)
            ->first();

        if (!$storeProduct) {
            throw new \Exception("Product not found in store");
        }

        // Determine price based on variant or store product
        if ($variantId !== null) {
            $variantPrice = DB::table('store_product_variants')
                ->where('store_product_id', $storeProduct->id)
                ->where('product_variant_id', $variantId)
                ->value('variant_price');

            if ($variantPrice === null) {
                throw new \Exception("Variant not found in store product");
            }

            $price = $variantPrice;
        } else {
            $price = $storeProduct->price;
        }

        return $total + ($price * $quantity);
    }

    /**
     * Subtract a product's price from the total
     *
     * @param float $total
     * @param int $productId
     * @param int $storeId
     * @param int $quantity
     * @param int|null $variantId
     * @return float
     */
    public function subtractProductFromTotal(
        $total,
        int $productId,
        int $storeId,
        int $quantity,
        ?int $variantId = null
    ) {
        // Find the store product pivot
        $storeProduct = DB::table('store_product')
            ->where('store_id', $storeId)
            ->where('product_id', $productId)
            ->first();

        if (!$storeProduct) {
            throw new \Exception("Product not found in store");
        }

        // Determine price based on variant or store product
        if ($variantId !== null) {
            $variantPrice = DB::table('store_product_variants')
                ->where('store_product_id', $storeProduct->id)
                ->where('product_variant_id', $variantId)
                ->value('variant_price');

            if ($variantPrice === null) {
                throw new \Exception("Variant not found in store product");
            }

            $price = $variantPrice;
        } else {
            $price = $storeProduct->price;
        }

        return $total - ($price * $quantity);
    }
}
