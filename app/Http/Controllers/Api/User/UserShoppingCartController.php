<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Services\UserServices\FavoriteService;
use App\Services\UserServices\ShoppingCartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class UserShoppingCartController extends Controller
{
    protected $shoppingCartService;
    protected $favoriteService;

    public function __construct(ShoppingCartService $shoppingCartService, FavoriteService $favoriteService)
    {
        $this->shoppingCartService = $shoppingCartService;
        $this->favoriteService = $favoriteService;
    }

    // Get the authenticated user
    protected function getUser(Request $request)
    {
        return $request->user();
    }

    // Handle validation
    protected function validateRequest(Request $request, array $rules)
    {
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        return null;
    }

    // Handle exceptions in a consistent manner
    protected function handleException(\Exception $e, string $message)
    {
        return response()->json(['error' => $message], 500);
    }

    // Get the shopping cart for the authenticated user
    public function index(Request $request)
    {
        $user = $this->getUser($request);
        try {
            $cart = $this->shoppingCartService->getCart($user->id);
            return response()->json($cart, 200);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to retrieve cart');
        }
    }

    // Add a favorite item to the shopping cart
    public function addFavoriteToCart(Request $request, $favoriteId)
    {
        $validationResponse = $this->validateRequest($request, [
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validationResponse) {
            return $validationResponse;
        }

        $user = $this->getUser($request);
        $quantity = $request->input('quantity');

        try {
            $cart = $this->favoriteService->addFromFavoriteToShoppingCart($user->id, $favoriteId, $quantity);
            return response()->json($cart, 201);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to add favorite item to cart');
        }
    }

    // Add an item to the shopping cart
    public function store(Request $request)
    {
        $validationResponse = $this->validateRequest($request, [
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);

        if ($validationResponse) {
            return $validationResponse;
        }

        $user = $this->getUser($request);
        $productId = $request->input('product_id');
        $storeId = $request->input('store_id');
        $variantId = $request->input('variant_id');
        $quantity = $request->input('quantity');
        $rating = $request->input('rate');

        try {
            $cart = $this->shoppingCartService->addItemToCart($user->id, $productId, $storeId, $quantity, $variantId, $rating);
            return response()->json($cart, 201);
        } catch (\Exception $e) {
            dd($e);
            return $this->handleException($e, 'Failed to add item to cart');
        }
    }

    // Update the quantity of an item in the shopping cart
    public function update(Request $request)
    {
        $validationResponse = $this->validateRequest($request, [
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validationResponse) {
            return $validationResponse;
        }

        $user = $this->getUser($request);
        $quantity = $request->input('quantity');
        $storeId = $request->input('store_id');
        $productId = $request->input('product_id');
        $variantId = $request->input('variant_id');
        try {
            $cart = $this->shoppingCartService->updateCartItemQuantity($user->id, $productId, $storeId, $variantId, $quantity);
            return response()->json($cart, 200);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to update item quantity');
        }
    }

    // Remove an item from the shopping cart
    public function destroy(Request $request)
    {
        $user = $this->getUser($request);
        $cartItemId = $request->input('cartItem_id');
        $variantId = $request->input('variant_id');
        try {
            $cart = $this->shoppingCartService->removeItemFromCart($user->id,  $cartItemId, $variantId);
            return response()->json($cart, 200);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to remove item from cart');
        }
    }

    // Clear all items in the shopping cart
    public function clear(Request $request)
    {
        $user = $this->getUser($request);

        try {
            $cart = $this->shoppingCartService->clearCart($user->id);
            return response()->json($cart, 200);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Failed to clear cart');
        }
    }
}
