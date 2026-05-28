<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BroadcastAuthController;
use App\Http\Controllers\Api\ClientDashboardController;
use App\Http\Controllers\Api\MessengerController;
use App\Http\Controllers\Api\MyServicesController;
use App\Http\Controllers\Api\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/broadcasting/auth', [BroadcastAuthController::class, 'authenticate']);

    Route::prefix('client')->group(function () {
        Route::get('/dashboard', [ClientDashboardController::class, 'index']);

        Route::get('/myservices/vat', [MyServicesController::class, 'vatStatus']);

        Route::get('/registration/{module}', [RegistrationController::class, 'index']);
        Route::get('/registration/{module}/{doc}', [RegistrationController::class, 'show']);
        Route::post('/registration/{module}/{doc}', [RegistrationController::class, 'store']);

        Route::get('/messenger/contacts', [MessengerController::class, 'contacts']);
        Route::post('/messenger/open', [MessengerController::class, 'open']);
        Route::post('/messenger/send', [MessengerController::class, 'send']);
        Route::post('/messenger/mark-read', [MessengerController::class, 'markRead']);
        Route::post('/messenger/ack-delivered', [MessengerController::class, 'ackDelivered']);
    });
});
