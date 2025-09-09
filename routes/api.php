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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/reserve', [\App\Http\Controllers\ReservationController::class, 'reserve']);
Route::post('/return', [\App\Http\Controllers\ReservationController::class, 'return']);
Route::post('/renew', [\App\Http\Controllers\ReservationController::class, 'renew']);
Route::get('/books/{status?}',[\App\Http\Controllers\BookController::class, 'index']);
Route::get('/book/{barcode}',[\App\Http\Controllers\BookController::class, 'show']);
