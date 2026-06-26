<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ColorController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductVariantController;
use App\Http\Controllers\SizeController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::controller(AuthController::class)->group(function () {
    Route::post('register', 'register');
    Route::post('login', 'login');
    Route::post('logout', 'logout')->middleware('auth:sanctum');
});

/*
|--------------------------------------------------------------------------
| Public Catalog Routes (index + show only — no auth required)
| أي زائر يستطيع تصفح الكتالوج كاملاً بدون تسجيل دخول
|--------------------------------------------------------------------------
*/
Route::apiResource('categories', CategoryController::class)->only(['index', 'show']);
Route::apiResource('products', ProductController::class)->only(['index', 'show']);
Route::apiResource('colors', ColorController::class)->only(['index', 'show']);
Route::apiResource('sizes', SizeController::class)->only(['index', 'show']);
Route::apiResource('product-variants', ProductVariantController::class)->only(['index', 'show']);

/*
|--------------------------------------------------------------------------
| Admin-Only Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {

    // --- إدارة الكتالوج: store / update / destroy لكل المصادر ---
    Route::apiResource('categories', CategoryController::class)->except(['index', 'show']);
    Route::apiResource('products', ProductController::class)->except(['index', 'show']);
    Route::apiResource('colors', ColorController::class)->except(['index', 'show']);
    Route::apiResource('sizes', SizeController::class)->except(['index', 'show']);
    Route::apiResource('product-variants', ProductVariantController::class)->except(['index', 'show']);

    // --- إدارة السلة المحذوفة (SoftDeletes) لكل مصدر ---
    Route::prefix('categories')->group(function () {
        Route::get('trashed/list', [CategoryController::class, 'trashed']);
        Route::patch('{id}/restore', [CategoryController::class, 'restore']);
        Route::delete('{id}/force', [CategoryController::class, 'forceDelete']);
    });

    Route::prefix('products')->group(function () {
        Route::get('trashed/list', [ProductController::class, 'trashed']);
        Route::patch('{id}/restore', [ProductController::class, 'restore']);
        Route::delete('{id}/force', [ProductController::class, 'forceDelete']);
    });

    Route::prefix('colors')->group(function () {
        Route::get('trashed/list', [ColorController::class, 'trashed']);
        Route::patch('{id}/restore', [ColorController::class, 'restore']);
        Route::delete('{id}/force', [ColorController::class, 'forceDelete']);
    });

    Route::prefix('sizes')->group(function () {
        Route::get('trashed/list', [SizeController::class, 'trashed']);
        Route::patch('{id}/restore', [SizeController::class, 'restore']);
        Route::delete('{id}/force', [SizeController::class, 'forceDelete']);
    });

    Route::prefix('product-variants')->group(function () {
        Route::get('trashed/list', [ProductVariantController::class, 'trashed']);
        Route::patch('{id}/restore', [ProductVariantController::class, 'restore']);
        Route::delete('{id}/force', [ProductVariantController::class, 'forceDelete']);

        // ربط/فك ربط المقاسات بمتغيرات المنتج
        Route::post('{variant}/sizes', [ProductVariantController::class, 'attachSize']);
        Route::delete('{variant}/sizes/{sizeId}', [ProductVariantController::class, 'detachSize']);
    });
});

Route::middleware('auth:sanctum')->prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'index']);
    Route::post('/', [CartController::class, 'store']);
    Route::put('/{itemId}', [CartController::class, 'update']);
    Route::delete('/{itemId}', [CartController::class, 'destroy']);
    Route::delete('/', [CartController::class, 'clear']);
});
