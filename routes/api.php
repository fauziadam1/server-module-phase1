<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\WalletController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/v1/auth/logout', [AuthController::class, 'logout']);

    Route::get('/v1/categories', [CategoryController::class, 'all']);

    Route::get('/v1/wallets/{walletId}', [WalletController::class, 'index']);
    Route::get('/v1/wallets', [WalletController::class, 'all']);
    Route::post('/v1/wallets', [WalletController::class, 'store']);
    Route::put('/v1/wallets/{walletId}', [WalletController::class, 'update']);
    Route::delete('/v1/wallets/{walletId}', [WalletController::class, 'delete']);

    Route::post('/v1/transactions', [TransactionController::class, 'store']);
    Route::delete('/v1/transactions/{transactionId}', [TransactionController::class, 'delete']);
});

Route::post('/v1/auth/register', [AuthController::class, 'register']);
Route::post('/v1/auth/login', [AuthController::class, 'login']);
