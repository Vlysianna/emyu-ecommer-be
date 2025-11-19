<?php

use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CartItemController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OrderItemController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductImageController;
use App\Http\Controllers\Api\ProductVariantController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\ShippingAddressController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::apiResource('categories', CategoryController::class)->only(['index', 'show']);
Route::apiResource('products', ProductController::class)->only(['index', 'show']);

Route::apiResource('categories', CategoryController::class)
	->except(['index', 'show'])
	->middleware(['auth:sanctum', 'role:admin']);
Route::apiResource('products', ProductController::class)
	->except(['index', 'show'])
	->middleware(['auth:sanctum', 'role:admin']);
Route::apiResource('product-images', ProductImageController::class)
	->middleware(['auth:sanctum', 'role:admin']);
Route::apiResource('product-variants', ProductVariantController::class)
	->middleware(['auth:sanctum', 'role:admin']);
Route::apiResource('users', UserController::class)
	->middleware(['auth:sanctum', 'role:admin']);

Route::apiResource('carts', CartController::class)->middleware(['auth:sanctum']);
Route::apiResource('cart-items', CartItemController::class)->middleware(['auth:sanctum']);
Route::apiResource('shipping-addresses', ShippingAddressController::class)->middleware(['auth:sanctum']);
Route::apiResource('orders', OrderController::class)->middleware(['auth:sanctum']);
Route::apiResource('order-items', OrderItemController::class)->middleware(['auth:sanctum']);
Route::apiResource('payments', PaymentController::class)->middleware(['auth:sanctum']);
Route::apiResource('reviews', ReviewController::class)->middleware(['auth:sanctum']);