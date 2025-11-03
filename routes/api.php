<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\StoreOwner\ProductController;
use App\Http\Controllers\Api\StoreOwner\StoreAdminAuthController;
use App\Http\Controllers\Api\StoreOwner\StoreController;
use App\Http\Controllers\Api\User\FavoriteController;
use App\Http\Controllers\Api\User\UserAuthController;
use App\Http\Controllers\Api\User\UserProductController;
use App\Http\Controllers\Api\User\UserShoppingCartController;
use App\Http\Controllers\Api\User\UserStoreController;
use App\Http\Controllers\Api\User\ShoppingCartController;
use App\Http\Controllers\Api\User\UserInfoController;
use App\Http\Controllers\Api\User\UserOrderController;
use Illuminate\Support\Facades\Route;

// Admin routes
Route::middleware('custom')->prefix('admin')->group(function () {
    Route::post('/accounts/create/{accountType}', [AdminController::class, 'createAccount']);
    Route::put('/accounts/{id}/{accountType}', [AdminController::class, 'modifyAccount']);
    Route::delete('/accounts/{id}/{accountType}', [AdminController::class, 'deleteAccount']);
    Route::get('/orders', [AdminController::class, 'viewAllOrders']);
});

// Public User Registration Route

// User Routes
Route::prefix('v1')->group(function () {
    // User Authentication Routes
    Route::prefix('user')->group(function () {
        Route::post('/register', [UserAuthController::class, 'register']);
        Route::post('/login', [UserAuthController::class, 'login']);
        Route::post('/verify-email', [UserAuthController::class, 'verifyEmail']);

        // Protected User Routes
        Route::middleware(['auth:sanctum', 'role:user'])->group(function () {
            Route::post('/logout', [UserAuthController::class, 'logout']);
            Route::get('/profile', [UserInfoController::class, 'getUserProfile']);
            Route::post('/profile', [UserInfoController::class, 'updateUserProfile']);
            Route::post('/complete-profile', [UserAuthController::class, 'completeProfile']);

            // Shopping Cart Routes
            Route::get('/cart', [UserShoppingCartController::class, 'index']);
            Route::post('/cart', [UserShoppingCartController::class, 'store']);
            Route::put('/cart', [UserShoppingCartController::class, 'update']);
            Route::delete('/cart', [UserShoppingCartController::class, 'destroy']);
            Route::delete('/cart/clear', [UserShoppingCartController::class, 'clear']);

            // Order Routes
            Route::get('/orders', [UserOrderController::class, 'index']);
            Route::get('/orders/{orderId}', [UserOrderController::class, 'show']);
            Route::post('/orders', [UserOrderController::class, 'store']);
            Route::put('/orders/{id}', [UserOrderController::class, 'update']);
            Route::put('/orders/{id}/remove', [UserOrderController::class, 'destroy']);
            Route::put('/orders/{id}/cancel', [UserOrderController::class, 'cancel']);

            // Favorite Routes
            Route::post('/favorites/add-product', [FavoriteController::class, 'addProductToFavorites']);
            Route::get('/favorites', [FavoriteController::class, 'showAllFavorites']);
            Route::delete('/favorites', [FavoriteController::class, 'removeFavorite']);
            Route::post('/favorites/add-to-cart', [FavoriteController::class, 'addFromFavoriteToShoppingCart']);
            Route::post('/favorites/add-to-order', [FavoriteController::class, 'addFromFavoriteToOrder']);

            // Product and Store Routes
            Route::get('/products', [UserProductController::class, 'allProducts']);
            Route::get('/product', [UserProductController::class, 'getProductById']);
            Route::get('/products/search', [UserProductController::class, 'searchProducts']);
            Route::get('/products/autocomplete', [UserProductController::class, 'autocompleteProducts']);

            Route::get('/stores', [UserStoreController::class, 'allStores']);
            Route::get('/stores/products', [UserStoreController::class, 'storeProducts']);
            Route::get('/stores/search', [UserStoreController::class, 'searchStores']);
            Route::get('/stores/autocomplete', [UserStoreController::class, 'autocompleteStores']);
        });
    });

    // Store Admin Routes
    Route::prefix('store-admin')->group(function () {
        Route::post('/register', [StoreAdminAuthController::class, 'register']);
        Route::post('/login', [StoreAdminAuthController::class, 'login']);
        Route::put('/verify-email', [StoreAdminAuthController::class, 'verifyEmail']);

        // Protected Store Admin Routes
        Route::middleware(['auth:sanctum', 'role:store-admin'])->group(function () {
            Route::get('/logout', [StoreAdminAuthController::class, 'logout']);
            // Store Routes
            Route::prefix('stores')->group(function () {
                Route::get('/all', [StoreController::class, 'index']);
                Route::get('/show', [StoreController::class, 'show']);
                Route::post('/create', [StoreController::class, 'store']);
                Route::put('/update', [StoreController::class, 'update']);
                Route::delete('/delete', [StoreController::class, 'destroy']);
                Route::get('/search', [StoreController::class, 'search']);
                Route::get('/autocomplete', [StoreController::class, 'autocomplete']);
            });
            // Product Routes
            Route::prefix('products')->group(function () {
                Route::get('/all', [ProductController::class, 'index']);
                Route::get('/show', [ProductController::class, 'show']);
                Route::post('/create', [ProductController::class, 'store']);
                Route::put('/update', [ProductController::class, 'update']);
                Route::delete('/delete', [ProductController::class, 'destroy']);
                Route::get('/search', [ProductController::class, 'search']);
                Route::get('/autocomplete', [ProductController::class, 'autocomplete']);
            });
        });
    });
});

// Public Store Routes