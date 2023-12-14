<?php

use App\Http\Controllers\API\v1\AuthController;
use App\Http\Controllers\API\v1\GroupController;
use App\Http\Controllers\API\v1\UserController;
use Illuminate\Http\Request;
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

Route::middleware('auth:sanctum')->group(function () {
    Route::get('test', function (Request $request) {
        return $request->user();
    });
   
    Route::get('users/{user}', [UserController::class, 'show']);
    Route::prefix('groups')->group(function () {
    Route::post('/', [GroupController::class, 'store']);
    Route::get('/', [GroupController::class, 'index']);
    Route::get('/{group}', [GroupController::class, 'show']);
    Route::post('/{group}', [GroupController::class, 'update']);
    Route::delete('/{group}', [GroupController::class, 'destroy']);
    Route::delete('/{group}/users/{user}', [GroupController::class, 'removeUser']);
    Route::post('/{group}/users/{user}', [GroupController::class, 'addUser']);
    });
});

Route::post('auth/register', [AuthController::class, 'register']);
Route::post('auth/login', [AuthController::class, 'login']);
Route::post('auth/logout', [AuthController::class, 'logout']);
Route::post('auth/destroy', [AuthController::class, 'destroy']);

Route::get('users', [UserController::class, 'index']);
Route::get('users/{user}', [UserController::class, 'show']);
