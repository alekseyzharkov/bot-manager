<?php

use App\Http\Controllers\OrdersController;
use App\Http\Controllers\ServicesController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'orders'], function () {
    Route::post('/', [OrdersController::class, 'store']);
    Route::get('{order}', [OrdersController::class, 'show']);
    Route::post('{order}/cancel', [OrdersController::class, 'cancel']);
});

Route::group(['prefix' => 'services'], function () {
    Route::get('', [ServicesController::class, 'index']);
});
