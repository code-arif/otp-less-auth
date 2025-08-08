<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AuthenticationController;

//test
Route::get("/check", function () {
    return "App is running!";
});

//user signup
Route::post("/signup", [AuthController::class,"signup"]);
Route::post("/verify-register-otp", [AuthController::class,"verifyOtp"]);
Route::post("/singin", [AuthController::class,"singin"]);


//otp less email verification
Route::post('/register', [AuthenticationController::class, 'register']);
Route::post('/login', [AuthenticationController::class, 'login']);
Route::get('/verify-email/{id}/{hash}', [AuthenticationController::class, 'verifyEmail'])->name('verification.verify');

