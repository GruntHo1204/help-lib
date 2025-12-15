<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/user', function (Request $request) {
    dd("cái đụ má mày luôn!!!");
});

Route::get('/qr-code', [\App\Http\Controllers\Controller::class, 'getQRApi']);

Route::group([
    'prefix' => 'totp'
], function () {
    Route::get('/get-qr-code-url', [\App\Http\Controllers\TOTPController::class, 'getQRCodeUrl']);
    Route::post('/validate', [\App\Http\Controllers\TOTPController::class, 'validateTOTP']);
});

Route::group([
    'prefix' => 'mail-otp'
], function () {
    Route::get('/verify-sample', [\App\Http\Controllers\EncodeController::class, 'testMailOTPVerifyExample']);
    Route::get('/hash-sample', [\App\Http\Controllers\EncodeController::class, 'testOTPMailHash']);
});

Route::get('/aes-encode', [\App\Http\Controllers\EncodeController::class, 'isVaild']);
