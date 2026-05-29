<?php

use Illuminate\Support\Facades\Route;
use Modules\Accounts\Http\Controllers\AuthController;

Route::prefix('accounts')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
});