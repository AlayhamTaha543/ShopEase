<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Services\UserServices\FavoriteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class FavoriteController extends Controller
{
    private $favoriteService;

    public function __construct(FavoriteService $favoriteService)
    {
        $this->favoriteService = $favoriteService;
    }

    public function addProductToFavorites(Request $request)
    {
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|integer',
            'store_id' => 'required|integer', // Added store_id validation
            'variant_id' => 'nullable|integer' // Optional variant validation
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $this->favoriteService->addProductToFavorites(
            $user->id,
            $request->product_id,
            $request->store_id,
            $request->variant_id
        );
    }

    public function showAllFavorites(Request $request)
    {
        $user = Auth::user();

        return $this->favoriteService->showAllFavorites($user->id);
    }

    public function addFromFavoriteToShoppingCart(Request $request)
    {
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'favorite_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $this->favoriteService->addFromFavoriteToShoppingCart(
            $user->id,
            $request->favorite_id,
            $request->quantity
        );
    }

    public function addFromFavoriteToOrder(Request $request)
    {
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'favorite_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
            'order_id' => 'nullable|integer',
            'store_id' => 'nullable|integer'
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $this->favoriteService->addFromFavoriteToOrder(
            $user->id,
            $request->favorite_id,
            $request->quantity,
            $request->order_id,
            $request->store_id
        );
    }

    public function addMultipleFromFavoriteToOrder(Request $request)
    {
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'store_id' => 'required|integer',
            'payment_method' => 'nullable|string',
            'favorites' => 'required|array',
            'favorites.*.favorite_id' => 'required|integer',
            'favorites.*.quantity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $this->favoriteService->addFromFavoriteToNewOrExistingOrder(
            $user->id,
            $request->all()
        );
    }

    public function removeFavorite(Request $request)
    {
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'favorite_id' => 'required|integer'
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        try {
            $favorite = Favorite::where('user_id', $user->id)
                ->findOrFail($request->favorite_id);
            $favorite->delete();

            return response()->json([
                'message' => 'Favorite removed successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to remove favorite',
                'error' => $e->getMessage()
            ], 400);
        }
    }
}
