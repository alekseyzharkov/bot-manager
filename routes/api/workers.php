<?php

use App\Http\Controllers\AndroidJobsController;
use App\Http\Controllers\WorkerJobsController;
use App\Http\Controllers\WorkersController;
use App\Networks\Google\Api\Controllers\GoogleAccountsController;
use App\Networks\Kick\Api\Controllers\KickAccountsController;
use App\Networks\Telegram\Api\Controllers\TelegramAccountAuthenticationActionsController;
use App\Networks\Telegram\Api\Controllers\TelegramAndroidAuthenticationActionsController;
use App\Networks\Telegram\Api\Controllers\TelegramAndroidCreateAccountsController;
use App\Networks\Twitter\Api\Controllers\TwitterAccountsController;
use Illuminate\Support\Facades\Route;

Route::post('/workers/init', [WorkersController::class, 'init']);
Route::get('/ip', [WorkersController::class, 'ip']);

Route::middleware(['worker-api-token'])->group(function () {
    Route::post('/worker-jobs/next', [WorkerJobsController::class, 'next']);
    Route::post('/worker-jobs/set-new-status', [WorkerJobsController::class, 'setNewStatus']);
    Route::post('/worker-jobs/set-shadow-status', [WorkerJobsController::class, 'setShadowStatus']);
    Route::post('/worker-jobs/complete', [WorkerJobsController::class, 'complete']);
    Route::post('/worker-jobs/{id}/check-status', [WorkerJobsController::class, 'checkStatus']);
    Route::post('/worker-jobs/{id}/get', [WorkerJobsController::class, 'getById']);
    Route::post('/worker-jobs/{id}/unsubscribe', [WorkerJobsController::class, 'unsubscribeAccountFromPromotable']);
    Route::post('/android-jobs/next', [AndroidJobsController::class, 'next']);
});

Route::post('/google-accounts/enable-otp', [GoogleAccountsController::class, 'enableOtp']);
Route::post('/google-accounts/get-otp', [GoogleAccountsController::class, 'getOtp']);
Route::post('/google-accounts/phone-added', [GoogleAccountsController::class, 'phoneAdded']);

Route::post('/kick-accounts/enable-otp', [KickAccountsController::class, 'enableOtp']);
Route::post('/kick-accounts/get-otp', [KickAccountsController::class, 'getOtp']);

Route::post('/twitter-accounts/enable-otp', [TwitterAccountsController::class, 'enableOtp']);
Route::post('/twitter-accounts/get-otp', [TwitterAccountsController::class, 'getOtp']);

Route::post('/telegram-account-authentication-actions/code', [
    TelegramAccountAuthenticationActionsController::class,
    'code',
]);

Route::post('/telegram-android-authentication-actions/code', [
    TelegramAndroidAuthenticationActionsController::class,
    'code',
]);

Route::post('/telegram-android/accounts/create', [TelegramAndroidCreateAccountsController::class, 'create']);
Route::get('/telegram-android/accounts/authorizing', [TelegramAndroidCreateAccountsController::class, 'authorizing']);
Route::post('/telegram-android/accounts/set-code', [TelegramAndroidCreateAccountsController::class, 'setCode']);
