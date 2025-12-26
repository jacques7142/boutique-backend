<?php
// routes/api.php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\SaleController;
use App\Http\Controllers\Api\DashboardController;

/*
|--------------------------------------------------------------------------
| Routes Publiques (sans authentification)
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Routes Protégées (authentification requise)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'active'])->group(function () {
    
    // ========== AUTHENTIFICATION ==========
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    // ========== DASHBOARD ==========
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/owner-stats', [DashboardController::class, 'ownerStats'])
        ->middleware('role:proprietaire,gerant');

    // ========== CATÉGORIES ==========
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{id}', [CategoryController::class, 'show']);
    
    // Routes réservées au propriétaire et gérant
    Route::middleware('role:proprietaire,gerant')->group(function () {
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{id}', [CategoryController::class, 'update']);
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);
    });

    // ========== PRODUITS ==========
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{id}', [ProductController::class, 'show']);
    Route::get('/products/barcode/{barcode}', [ProductController::class, 'searchByBarcode']);
    Route::get('/products-low-stock', [ProductController::class, 'lowStock']);
    Route::get('/products-statistics', [ProductController::class, 'statistics']);
    
    // Routes réservées au propriétaire et gérant
    Route::middleware('role:proprietaire,gerant')->group(function () {
        Route::post('/products', [ProductController::class, 'store']);
        Route::post('/products/{id}', [ProductController::class, 'update']); // POST pour gérer l'upload d'image
        Route::delete('/products/{id}', [ProductController::class, 'destroy']);
    });

    // ========== VENTES ==========
    Route::get('/sales', [SaleController::class, 'index']);
    Route::get('/sales/{id}', [SaleController::class, 'show']);
    Route::post('/sales', [SaleController::class, 'store']);
    Route::get('/sales-recent', [SaleController::class, 'recent']);
    Route::get('/sales-statistics', [SaleController::class, 'statistics']);
    
    // Annulation réservée au propriétaire et gérant
    Route::post('/sales/{id}/cancel', [SaleController::class, 'cancel'])
        ->middleware('role:proprietaire,gerant');

    // ========== UTILISATEURS ==========
    // Routes réservées au propriétaire et gérant
    Route::middleware('role:proprietaire,gerant')->group(function () {
        Route::get('/users', [UserController::class, 'index']);
        Route::get('/users/{id}', [UserController::class, 'show']);
        Route::post('/users', [UserController::class, 'store']);
        Route::put('/users/{id}', [UserController::class, 'update']);
        Route::post('/users/{id}/toggle-status', [UserController::class, 'toggleStatus']);
        Route::delete('/users/{id}', [UserController::class, 'destroy']);
    });
});

/*
|--------------------------------------------------------------------------
| Route de test
|--------------------------------------------------------------------------
*/

Route::get('/test', function () {
    return response()->json([
        'message' => 'API Boutique fonctionne correctement',
        'version' => '1.0.0',
        'timestamp' => now()->toDateTimeString(),
    ]);
});