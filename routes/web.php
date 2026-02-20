<?php

use App\Http\Controllers\OrdersAdminController;
use App\Http\Controllers\OrdersWebController;
use App\Networks\Telegram\Web\Controllers\TelegramAccountsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::any('/orders-admin', [OrdersAdminController::class, 'manage'])->name('orders-admin');
Route::any('/telegram', [TelegramAccountsController::class, 'create'])->name('telegram');
Route::any('/order-errors', [OrdersWebController::class, 'showWorkerJobsWithErrors'])->name('order-errors');
