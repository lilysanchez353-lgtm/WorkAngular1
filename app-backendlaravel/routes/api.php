<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('/check-is-working', function(){
    return 'Is Working!';
});

Route::group(['prefix' => '/tasks'], function() {
    Route::get('/', [ProductController::class, 'read']);
    Route::get('/active', [ProductController::class, 'readActive']);
    Route::post('/', [ProductController::class, 'create']);
    Route::put('/{taskId}', [ProductController::class, 'update']);
    Route::patch('/{taskId}', [ProductController::class, 'patch']);
    Route::delete('/{taskId}', [ProductController::class, 'delete']);
});