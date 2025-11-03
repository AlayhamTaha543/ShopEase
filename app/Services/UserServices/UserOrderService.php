<?php

namespace App\Services\UserServices;


use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Support\Facades\DB;
use App\Services\StockService;
use App\Services\TotalPriceCalculationService;

class UserOrderService
{
    protected $cartCalculationService;

    protected $stockService;
    protected $productRatingService;


    public function __construct(

        TotalPriceCalculationService $totalPriceCalculation,

        StockService $stockService,
        ProductRatingService $productRatingService

    ) {

        $this->cartCalculationService = $totalPriceCalculation;

        $this->stockService = $stockService;
        $this->productRatingService = $productRatingService;
    }

    public function getAllOrders($userId)
    {
        return ['data' => Order::with([
            'orderItems',
            'orderItems.product' => function ($query) {
                $query->with('media'); // Eager load media for product images
            },
            'orderItems.store',
            'orderItems.variant'
        ])
            ->where('user_id', $userId)
            ->latest()
            ->get()
            ->map(function ($order) {
                // Calculate time difference
                $timeSinceUpdate = $order->created_at->diffInMinutes(now());
                // If more than 5 minutes, set the status to confirmed
                if ($timeSinceUpdate > 5 && $order->status == 'pending') {
                    $order->status = 'confirmed';
                    $order->save(); // Update the order status in the database
                }

                // If more than 30 minutes, set the status to delivered
                if ($timeSinceUpdate > 30 && $order->status == 'confirmed') {
                    $order->status = 'delivered';
                    $order->save(); // Update the order status in the database
                }

                // Transform order items to include additional details
                $order->orderItems->transform(function ($item) {
                    // Fetch the pivot details (store-product relationship)
                    $storeProductPivot = DB::table('store_product')
                        ->where('store_id', $item->store_id)
                        ->where('product_id', $item->product_id)
                        ->first();

                    // Add pivot details to the item
                    $item->pivot_details = $storeProductPivot;

                    // Add store-specific product image from pivot
                    $item->product_image = $storeProductPivot->image
                        ? url('storage/' . $storeProductPivot->image)
                        : null;

                    // Enhance variant information if exists
                    if ($item->variant) {
                        $item->variant_details = DB::table('product_variants')
                            ->where('id', $item->variant_id)
                            ->first();
                    }

                    return $item;
                });

                return $order;
            })];
    }


    public function addProductToOrder($userId, $orderId, $productId, $storeId, $quantity, $variantId = null, $rate = null)

    {

        return DB::transaction(function () use ($userId, $orderId, $productId, $storeId, $quantity, $variantId) {

            // Fetch the order with strict user ownership

            $order = Order::where('user_id', $userId)

                ->findOrFail($orderId);


            // Validate order status

            $this->validateOrderEditable($order);


            // Find product with store relationship

            $product = Product::with(['stores' => function ($query) use ($storeId) {

                $query->where('store_id', $storeId);
            }])->findOrFail($productId);


            // Get store-specific product details

            $storeProduct = $product->stores->first();

            if (!$storeProduct) {

                throw new \Exception("Product not available in this store");
            }


            // Stock and pricing validation

            $this->validateProductAvailability(

                $productId,

                $storeId,

                $quantity,

                $variantId

            );


            // Deduct stock

            $this->stockService->deductStock(

                $productId,

                $storeId,

                $quantity,

                $variantId

            );


            // Create order item with variant support

            $orderItem = new OrderItem([

                'product_id' => $product->id,

                'store_id' => $storeId,

                'variant_id' => $variantId,

                'quantity' => $quantity,

                'price' => $this->getItemPrice($storeId, $productId, $variantId)

            ]);


            $order->orderItems()->save($orderItem);


            // Update order total

            $order->total = $this->cartCalculationService->calculateTotal(

                $order->orderItems->toArray(),

                $storeId

            );

            $order->save();


            return $order;
        });
    }


    // Enhanced order creation with variant support

    public function addOrder($userId, $orderData)
    {
        return DB::transaction(function () use ($userId, $orderData) {
            // Create the order with no store_id initially (because the order can span multiple stores)
            $order = Order::create([
                'user_id' => $userId,
                'status' => 'pending',
                'total_price' => 0,
            ]);

            $total = 0;
            $storeId = null;  // To store the store_id if there is only one item

            // Process each item in the order
            foreach ($orderData['items'] as $item) {
                $this->processOrderItem($order, $item);

                if (isset($item['rate'])) {
                    $this->productRatingService->addRating($userId, $item['product_id'], $item['store_id'], $item['rate']);
                }

                // Accumulate total from all items
                $total += $this->getItemPrice($item['store_id'], $item['product_id'], $item['variant_id'] ?? null) * $item['quantity'];

                // Store the store_id if there's only one item
                if (count($orderData['items']) === 1) {
                    $storeId = $item['store_id'];
                }
            }

            if (isset($orderData['payment_method'])) {
                $order->payment_method = $orderData['payment_method'];
            }

            // Update total for the order after processing items
            $order->total_price = $total;

            // Set store_id if there's only one item in the order
            if ($storeId) {
                $order->store_id = $storeId;
            }

            $order->save();

            return $order;
        });
    }
    public function getOrderById($userId, $orderId)
    {
        // Fetch the order with strict user ownership and eager load related models
        $order = Order::with([
            'orderItems',
            'orderItems.product' => function ($query) {
                $query->with('media'); // Eager load media for product images
            },
            'orderItems.store',
            'orderItems.variant'
        ])
            ->where('user_id', $userId)
            ->findOrFail($orderId);

        // Calculate time difference for order status updates
        $timeSinceUpdate = $order->created_at->diffInMinutes(now());

        if ($timeSinceUpdate > 5 && $order->status == 'pending') {
            $order->status = 'confirmed';
            $order->save(); // Update the order status in the database
        }

        if ($timeSinceUpdate > 30 && $order->status == 'confirmed') {
            $order->status = 'delivered';
            $order->save(); // Update the order status in the database
        }

        // Enhance order items with additional details
        $order->orderItems->transform(function ($item) {
            $storeProductPivot = DB::table('store_product')
                ->where('store_id', $item->store_id)
                ->where('product_id', $item->product_id)
                ->first();

            $item->pivot_details = $storeProductPivot;
            $item->product_image = $storeProductPivot->image
                ? url('storage/' . $storeProductPivot->image)
                : null;

            if ($item->variant) {
                $item->variant_details = DB::table('product_variants')
                    ->where('id', $item->variant_id)
                    ->first();
            }

            return $item;
        });

        return $order;
    }



    private function processOrderItem($order, $item)
    {
        // Fetch product details with the store relationship
        $product = Product::with('stores')
            ->whereHas('stores', function ($query) use ($item) {
                $query->where('store_id', $item['store_id']);
            })
            ->findOrFail($item['product_id']);

        // Validate product availability
        $variantId = $item['variant_id'] ?? null;  // Handle optional variant
        $this->validateProductAvailability(
            $product->id,
            $item['store_id'],
            $item['quantity'],
            $variantId
        );

        // Create order item
        $orderItem = new OrderItem([
            'product_id' => $product->id,
            'store_id' => $item['store_id'], // Store-specific
            'variant_id' => $variantId,  // Use null if no variant
            'quantity' => $item['quantity'],
            'price' => $this->getItemPrice(
                $item['store_id'],
                $product->id,
                $variantId
            ),
        ]);

        // Save order item
        $order->orderItems()->save($orderItem);

        // Deduct stock for the product in the specific store
        $this->stockService->deductStock(
            $product->id,
            $item['store_id'],
            $item['quantity'],
            $variantId
        );
    }




    // Validate order editability

    private function validateOrderEditable($order)

    {

        $nonEditableStatuses = ['confirmed', 'canceled', 'delivered'];

        if (in_array($order->status, $nonEditableStatuses)) {

            throw new \Exception("Order cannot be edited.");
        }
    }


    // Validate product availability with variant support

    private function validateProductAvailability(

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

            throw new \Exception("Insufficient stock for product");
        }
    }


    // Get item price with variant support

    private function getItemPrice($storeId, $productId, $variantId = null)

    {

        return $this->cartCalculationService->calculateTotal(

            [['product_id' => $productId, 'variant_id' => $variantId, 'quantity' => 1]],

            $storeId

        );
    }


    /**
     * Update an existing order
     *
     * @param int $userId
     * @param int $orderId
     * @param array $orderData
     * @return Order
     * @throws \Exception
     */
    public function updateOrder($userId, $orderId, $orderData)
    {
        return DB::transaction(function () use ($userId, $orderId, $orderData) {
            // Fetch the order with strict user ownership
            $order = Order::where('user_id', $userId)->findOrFail($orderId);

            // Validate order updateability
            $this->validateOrderUpdateability($order);

            // Find the order item
            $orderItem = OrderItem::where('order_id', $orderId)
                ->where('store_id', $orderData['store_id'])
                ->where('product_id', $orderData['product_id'])
                ->firstOrFail();
            $order->total_price -= $this->getItemPrice($orderItem->store_id, $orderItem->product_id) * $orderItem->quantity;
            // Replenish stock for the old order item
            $this->stockService->replenishStock(
                $orderItem->product_id,
                $orderItem->store_id,
                $orderItem->quantity,
                $orderItem->variant_id
            );

            // Remove the existing order item
            $orderItem->delete(); // Deletes from the 'order_items' table

            // Process and add the new order item
            $this->processUpdateOrderItem($order, $orderData);

            // Save and return the updated order
            $order->save();
            return $order;
        });
    }

    /**
     * Process individual order item during update
     *
     * @param Order $order
     * @param array $item
     * @throws \Exception
     */
    private function processUpdateOrderItem($order, $item)
    {
        // Validate required item fields
        $this->validateOrderItemData($item);

        // Find product with store relationship
        $product = Product::with(['stores' => function ($query) use ($item) {
            $query->where('store_id', $item['store_id']);
        }])->findOrFail($item['product_id']);

        // Validate store-specific product details
        $storeProduct = $product->stores->first();
        if (!$storeProduct) {
            throw new \Exception("Product not available in this store");
        }

        // Validate stock availability for the new item
        $this->validateProductAvailability(
            $product->id,
            $item['store_id'],
            $item['quantity'],
            $item['variant_id'] ?? null
        );

        // Deduct stock for the new order item
        $this->stockService->deductStock(
            $product->id,
            $item['store_id'],
            $item['quantity'],
            $item['variant_id'] ?? null
        );

        // Create a new order item with the provided product, store, and quantity
        $newOrderItem = new OrderItem([
            'product_id' => $product->id,
            'store_id' => $item['store_id'],
            'variant_id' => $item['variant_id'] ?? null,
            'quantity' => $item['quantity'],
            'price' => $this->getItemPrice(
                $item['store_id'],
                $product->id,
                $item['variant_id'] ?? null
            )
        ]);

        // Save the new order item and update the order total
        $order->orderItems()->save($newOrderItem);
        $order->total_price += $newOrderItem->price * $newOrderItem->quantity;
    }


    /**
     * Remove a product from the order
     *
     * @param int $userId
     * @param int $orderId
     * @param int $productId
     * @param int $storeId
     * @param int|null $variantId
     * @return Order
     * @throws \Exception
     */
    public function removeProductFromOrder(
        $userId,
        $orderId,
        $productId,
        $storeId,
        $variantId = null
    ) {
        return DB::transaction(function () use ($userId, $orderId, $productId, $storeId, $variantId) {
            // Fetch the order with strict user ownership
            $order = Order::where('user_id', $userId)->findOrFail($orderId);
            $this->validateOrderUpdateability($order);

            // Find the order item to remove
            $orderItem = $order->orderItems()
                ->where('product_id', $productId)
                ->where('store_id', $storeId)
                ->when($variantId, function ($query) use ($variantId) {
                    return $query->where('variant_id', $variantId);
                })
                ->firstOrFail();

            // Replenish stock
            $this->stockService->replenishStock(
                $orderItem->product_id,
                $orderItem->store_id,
                $orderItem->quantity,
                $orderItem->variant_id
            );
            $orderItem->delete();

            // Remove the order item
            // Recalculate total
            $order->total_price -= $orderItem->quantity * $orderItem->quantity;
            $order->save();

            return $order;
        });
    }

    /**
     * Cancel an order
     *
     * @param int $userId
     * @param int $orderId
     * @return Order
     * @throws \Exception
     */
    public function cancelOrder($userId, $orderId)
    {
        return DB::transaction(function () use ($userId, $orderId) {
            // Fetch the order with strict user ownership
            $order = Order::where('user_id', $userId)->findOrFail($orderId);
            // Validate order cancelability
            $this->validateOrderUpdateability($order);
            // Update order status
            $order->status = 'canceled';

            // Replenish stock for each order item
            foreach ($order->orderItems as $orderItem) {
                $this->stockService->replenishStock(
                    $orderItem->product_id,
                    $orderItem->store_id,
                    $orderItem->quantity,
                    $orderItem->variant_id
                );
            }

            $order->save();
            return $order;
        });
    }


    private function validateOrderItemData($item)
    {
        // Add validation for required item fields
        $requiredFields = ['product_id', 'store_id', 'quantity'];

        foreach ($requiredFields as $field) {
            if (!isset($item[$field])) {
                throw new \Exception("Missing required field: {$field}");
            }
        }
    }
    /**
     * Validate if an order can be updated
     *
     * @param Order $order
     * @throws \Exception
     */
    private function validateOrderUpdateability($order)
    {
        // Calculate the deadline by adding 5 minutes to the created_at time
        $orderUpdateDeadline = $order->created_at->copy()->addMinutes(5);

        // Check if the current time has passed the update deadline
        if (now()->greaterThan($orderUpdateDeadline)) {
            throw new \Exception("Order cannot be updated. Time limit exceeded.");
        }

        // Check order status
        $nonUpdatableStatuses = ['delivered', 'canceled', 'confirmed'];
        if (in_array($order->status, $nonUpdatableStatuses)) {
            throw new \Exception("Order cannot be updated. Current status: {$order->status}");
        }
    }
}
