<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\{
    InviteController,
    ProfileController,
    SearchController,
    StuffController,
    WalletController
};

Route::post('/register', [RegisterController::class, 'register']);
Route::post('/login', [LoginController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    #goods
    Route::post('logout', [LoginController::class, 'logout']);

    #bens-goods
    Route::post('stuffs', [StuffController::class, 'store']);
    Route::put('stuffs/{stuff}', [StuffController::class, 'update']);
    Route::get('stuffs', [StuffController::class, 'index']);
    Route::get('stuffs/{stuff}', [StuffController::class, 'show']);
    Route::delete('stuffs/{stuff}', [StuffController::class, 'destroy']);

    #convites-membros
    Route::get('invites', [InviteController::class, 'index']);
    Route::post('invites', [InviteController::class, 'store']);
    Route::delete('invites/{id}', [InviteController::class, 'destroy']);

    #profile
    Route::get('profiles', [ProfileController::class, 'edit']);
    Route::put('profiles', [ProfileController::class, 'update']);

    #search
    Route::get('search', [SearchController::class, 'search']);

    #wallet
    Route::get('balance', [WalletController::class, 'balance']);
    Route::get('transactions', [WalletController::class, 'transactions']);
});
