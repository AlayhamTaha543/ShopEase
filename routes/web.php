<?php

use App\Http\Controllers\Admin\BulkActionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\StoreAdminController;
use App\Http\Controllers\Admin\StoreController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\web\AdminAuthController;
use Illuminate\Support\Facades\Route;

// Admin Authentication Routes
Route::prefix('admin')->group(function () {
    // Authentication Routes
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});
// Admin Protected Routes
Route::middleware(['custom'])->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Roles Management
    Route::resource('roles', RoleController::class)->names([
        'index' => 'admin.roles.index',
        'create' => 'admin.roles.create',
        'store' => 'admin.roles.store',
        'show' => 'admin.roles.show',
        'edit' => 'admin.roles.edit',
        'update' => 'admin.roles.update',
        'destroy' => 'admin.roles.destroy'
    ]);

    // Users Management
    Route::resource('users', UserController::class)->names([
        'index' => 'admin.users.index',
        'create' => 'admin.users.create',
        'store' => 'admin.users.store',
        'show' => 'admin.users.show',
        'edit' => 'admin.users.edit',
        'update' => 'admin.users.update',
        'destroy' => 'admin.users.destroy'
    ]);

    // Store Owners Management
    Route::resource('store-owners', StoreAdminController::class)->names([
        'index' => 'admin.store-owners.index',
        'create' => 'admin.store-owners.create',
        'store' => 'admin.store-owners.store',
        'show' => 'admin.store-owners.show',
        'edit' => 'admin.store-owners.edit',
        'update' => 'admin.store-owners.update',
        'destroy' => 'admin.store-owners.destroy'
    ])->parameters(['store-owners' => 'storeAdmin']);;

    // Products Management
    Route::resource('products', ProductController::class)->names([
        'index' => 'admin.products.index',
        'create' => 'admin.products.create',
        'store' => 'admin.products.store',
        'show' => 'admin.products.show',
        'edit' => 'admin.products.edit',
        'update' => 'admin.products.update',
        'destroy' => 'admin.products.destroy'
    ]);

    // Stores Management
    Route::resource('stores', StoreController::class)->names([
        'index' => 'admin.stores.index',
        'create' => 'admin.stores.create',
        'store' => 'admin.stores.store',
        'show' => 'admin.stores.show',
        'edit' => 'admin.stores.edit',
        'update' => 'admin.stores.update',
        'destroy' => 'admin.stores.destroy'
    ]);

    // Notifications Management
    Route::resource('notifications', NotificationController::class)->names([
        'index' => 'admin.notifications.index',
        'create' => 'admin.notifications.create',
        'store' => 'admin.notifications.store',
        'show' => 'admin.notifications.show',
        'edit' => 'admin.notifications.edit',
        'update' => 'admin.notifications.update',
        'destroy' => 'admin.notifications.destroy'
    ]);

    // Additional Custom Routes
    Route::group(['prefix' => 'reports'], function () {
        Route::get('/orders', [ReportController::class, 'orders'])->name('admin.reports.orders');
        Route::get('/sales', [ReportController::class, 'sales'])->name('admin.reports.sales');
        Route::get('/users', [ReportController::class, 'users'])->name('admin.reports.users');
    });

    // Bulk Actions
    Route::post('/bulk-delete/{model}', [BulkActionController::class, 'bulkDelete'])->name('admin.bulk-delete');
});
