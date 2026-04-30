<?php


use App\Http\Controllers\receiptController;
//use App\Http\Controllers\serverControllers;
use App\Http\Controllers\uiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', function () {
    return view('mainPage');
});

// Route::controller(uiController::class)->group(function(){
//     Route::get('/store/{id}', 'showAll');
// });
Route::get('/store/{id}', [uiController::class, 'showAll']);
Route::get('/store/{id}/machineSession/{espId}', [uiController::class, 'showSession']);
//Route::get('/store/{id}/machineSession/{espId}/payment', [receiptController::class, 'handlePay']);
Route::get('/store/{id}/machineSession/{espId}/payment', [uiController::class, 'paymentView']);
// Route::post('/store/{id}/machineSession/{espId}/paymentApi', [PaymentController::class, 'createPayment']);


