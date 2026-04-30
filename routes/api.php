<?php

use App\Http\Controllers\PaymentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\serverControllers;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::middleware('api')->group(function () {
    Route::post('/machineStatus', [serverControllers::class, 'machineStatus']);
    Route::post('/machineSession', [serverControllers::class, 'machineSession']);
    Route::post('/paymentApi', [PaymentController::class, 'createPayment']);
    Route::post('/storeDown', [serverControllers::class, 'socketDown']);
    Route::post('/storeBack', [serverControllers::class, 'socketBack']);
    Route::get('/payHook', [PaymentController::class, 'payHook']);
    Route::get('/session/{store_id}/{espId}', [serverControllers::class, 'currentStatus']);
});
// Route::post('/store/{id}/machineSession/{espId}/paymentApi', [PaymentController::class, 'createPayment']);