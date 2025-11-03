<?php

namespace App\Services\UserServices;

use App\Models\StoreProductRating;
use Illuminate\Support\Facades\DB;

class ProductRatingService
{
    public function addRating($userId, $productId, $storeId, $rate)
    {
        return DB::transaction(function () use ($userId, $productId, $storeId, $rate) {
            // Check if user has already rated this product in this store
            $existingRating = StoreProductRating::where('user_id', $userId)
                ->where('product_id', $productId)
                ->where('store_id', $storeId)
                ->first();

            if ($existingRating) {
                StoreProductRating::where('user_id', $userId)
                    ->where('product_id', $productId)
                    ->where('store_id', $storeId)
                    ->delete();
            }
            if ($rate != 0) {
                // Create new rating
                $rating = StoreProductRating::create([
                    'user_id' => $userId,
                    'product_id' => $productId,
                    'store_id' => $storeId,
                    'rating' => $rate,
                ]);
            }
            // Update store_product pivot table rating
            $this->updateStoreProductRating($productId, $storeId);
        });
    }

    private function updateStoreProductRating($productId, $storeId)
    {
        // Calculate new average rating
        $ratings = StoreProductRating::where('product_id', $productId)
            ->where('store_id', $storeId)
            ->get();
        $averageRating = $ratings->avg('rating');
        $totalRatings = $ratings->count();

        // Update pivot table
        DB::table('store_product')
            ->where('product_id', $productId)
            ->where('store_id', $storeId)
            ->update([
                'average_rating' => round($averageRating, 2),
                'total_ratings' => $totalRatings
            ]);
    }

    public function getProductRatings($productId, $storeId)
    {
        return StoreProductRating::where('product_id', $productId)
            ->where('store_id', $storeId)
            ->with('user')
            ->get();
    }
    public function getAvgRates($productId, $storeId)
    {
        return StoreProductRating::where('product_id', $productId)
            ->where('store_id', $storeId)
            ->select('average_rating')
            ->get();
    }
}
