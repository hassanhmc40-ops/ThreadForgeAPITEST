<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BlueprintController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::controller(BlueprintController::class)->prefix('/blueprints')->group(function() {
        Route::get('/', 'index')->name('blueprints.index');
        Route::post('/', 'store')->name('blueprints.store');
        Route::get('/{blueprint}', 'show')->name('blueprints.show');
        Route::put('/{blueprint}', 'update')->name('blueprints.update');
        Route::delete('/{blueprint}', 'destroy')->name('blueprints.destroy');
    });
});