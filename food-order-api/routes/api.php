<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RestaurantController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\FavoriteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::get('/auth/user', [AuthController::class, 'user']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Restaurants (public listing, restaurant-specific creation)
    Route::get('/restaurants', [RestaurantController::class, 'index']);
    Route::get('/restaurants/{restaurant}', [RestaurantController::class, 'show']);
    Route::post('/restaurants', [RestaurantController::class, 'store'])->middleware('can:create-restaurant');
    Route::put('/restaurants/{restaurant}', [RestaurantController::class, 'update'])->middleware('can:update,restaurant');
    Route::delete('/restaurants/{restaurant}', [RestaurantController::class, 'destroy'])->middleware('can:delete,restaurant');

    // Menu Items
    Route::get('/menu-items', [MenuController::class, 'index']);
    Route::get('/menu-items/{menuItem}', [MenuController::class, 'show']);
    Route::post('/menu-items', [MenuController::class, 'store'])->middleware('can:create-menu-item');
    Route::put('/menu-items/{menuItem}', [MenuController::class, 'update'])->middleware('can:update,menuItem');
    Route::delete('/menu-items/{menuItem}', [MenuController::class, 'destroy'])->middleware('can:delete,menuItem');

    // Cart
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/add', [CartController::class, 'store']);
    Route::post('/cart/items/{cartItem}', [CartController::class, 'update']);
    Route::delete('/cart/items/{cartItem}', [CartController::class, 'destroy']);
    Route::delete('/cart/clear', [CartController::class, 'clear']);

    // Orders
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);

    // Addresses
    Route::get('/addresses', [AddressController::class, 'index']);
    Route::post('/addresses', [AddressController::class, 'store']);
    Route::put('/addresses/{address}', [AddressController::class, 'update']);
    Route::delete('/addresses/{address}', [AddressController::class, 'destroy']);

    // Favorites
    Route::post('/favorites/restaurants/{restaurant}', [FavoriteController::class, 'toggleRestaurant']);
    Route::post('/favorites/dishes/{menuItem}', [FavoriteController::class, 'toggleDish']);
    Route::get('/favorites/restaurants', [FavoriteController::class, 'getRestaurants']);
    Route::get('/favorites/dishes', [FavoriteController::class, 'getDishes']);

    // Payments
    Route::post('/payments/process', [PaymentController::class, 'processPayment']);
    Route::get('/payments/{order}', [PaymentController::class, 'getPaymentStatus']);

    // Admin routes
    Route::middleware('can:admin')->group(function () {
        Route::get('/admin/orders', [AdminController::class, 'getAllOrders']);
        Route::put('/admin/orders/{order}/status', [AdminController::class, 'updateOrderStatus']);
        Route::get('/admin/orders/restaurant/{restaurant}', [AdminController::class, 'getRestaurantOrders']);
    });
});
