<?php

use Illuminate\Support\Facades\Route;
use Src\Identity\Auth\Http\Controllers\AuthController;

Route::prefix('v1/auth')->group(function () {
    Route::post('/register', 'Src\Identity\User\Presentation\Api\User\RegistrationController');
    Route::post('/login', 'Src\Identity\User\Presentation\Api\User\AuthorizationController');

    Route::get('test', function () {
        dd(storage_path('/app/keys/public.pem'));
    });
//    Route::post('/login', [AuthController::class, 'login']);
//    Route::get('/me', [AuthController::class, 'me'])->middleware('jwt');
});
