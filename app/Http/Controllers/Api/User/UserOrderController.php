<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Services\UserServices\FavoriteService;
use App\Services\UserServices\UserOrderService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UserOrderController extends Controller
{
    protected $userOrderService;
    protected $favoriteService;

    // Inject the userOrderService in the constructor
    public function __construct(UserOrderService $userOrderService, FavoriteService $favoriteService)
    {
        $this->userOrderService = $userOrderService;
        $this->favoriteService = $favoriteService;
    }

    // Fetch all orders for the authenticated user
    public function index(Request $request)
    {
        $user = $request->user();
        $orders = $this->userOrderService->getAllOrders($user->id);
        return response()->json($orders, 200);
    }
    public function show(Request $request, $orderId)
    {
        $user = $request->user();

        try {
            $order = $this->userOrderService->getOrderById($user->id, $orderId);
            return response()->json($order, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch order or order not found'], 404);
        }
    }
    // Add a favorite item to the order
    public function addFavoriteToOrder(Request $request, $favoriteId, $orderId)
    {
        $user = $request->user();

        // Validate incoming data
        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $quantity = $request->input('quantity');

        try {
            $order = $this->favoriteService->addFromFavoriteToOrder($user->id, $favoriteId, $quantity, $orderId);
            return response()->json($order, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to add favorite item to order'], 500);
        }
    }

    // Add a new order
    public function store(Request $request)
    {
        $user = $request->user();

        // Validate incoming data
        $validator = Validator::make($request->all(), [

            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $orderData = $request->all();

        try {
            $order = $this->userOrderService->addOrder($user->id, $orderData);
            return response()->json($order, 201);
        } catch (\Exception $e) {
            dd($e->getMessage());
            return response()->json(['error' => 'Failed to create order'], 500);
        }
    }

    // Update an existing order
    public function update(Request $request, $id)
    {
        $user = $request->user();

        // Validate the request for a single item update
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'store_id' => 'required|exists:stores,id',
            'quantity' => 'required|integer|min:1',
            'variant_id' => 'nullable|exists:product_variants,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $orderData = $request->only('product_id', 'store_id', 'quantity', 'variant_id');

        try {
            // Only allow updating one item in the order at a time
            $order = $this->userOrderService->updateOrder($user->id, $id, $orderData);
            return response()->json($order, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to update order'], 500);
        }
    }


    // Cancel an order
    public function cancel(Request $request, $id)
    {
        $user = $request->user();

        try {
            $order = $this->userOrderService->cancelOrder($user->id, $id);
            return response()->json(['message' => 'Order canceled successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to cancel order'], 500);
        }
    }
    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        // Validate the request for a single item update
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'store_id' => 'required|exists:stores,id',
            'variant_id' => 'nullable|exists:product_variants,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $product_id = $request->input('product_id');
            $store_id = $request->input('store_id');
            $variant_id = $request->input('variant_id');  // include variant_id if present

            // Use the service to remove the product from the order
            $order = $this->userOrderService->removeProductFromOrder($user->id, $id, $product_id, $store_id, $variant_id);

            return response()->json(['message' => 'Product removed successfully'], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Order or item not found'], 404);
        } catch (\Exception $e) {
            dd($e);
            return response()->json(['error' => 'Failed to remove product'], 500);
        }
    }
}
