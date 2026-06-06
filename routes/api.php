<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('/users', [UserController::class, 'index']);

Route::get('/user/{id}', [
    UserController::class,
    'show'
]);

Route::get('/subscriptions', [
    SubscriptionController::class,
    'index'
]);

Route::get('/user/{id}/subscriptions', [
    UserController::class,
    'subscriptions'
]);

Route::post('/subscription/purchase', [
    SubscriptionController::class,
    'purchase'
]);

Route::get('/dashboard/{user_id}', [
    DashboardController::class,
    'index'
]);
