<?php

use App\Http\Controllers\API\v1\AuthController;
use App\Http\Controllers\API\v1\FileController;
use App\Http\Controllers\API\v1\GroupController;
use App\Http\Controllers\API\v1\UserController;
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

Route::get('test/groups',[GroupController::class, 'index']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/destroy', [AuthController::class, 'destroy']);
    });

    Route::prefix('users')->group(function () {
        Route::get('/{user}', [UserController::class, 'show']);
        Route::get('/', [UserController::class, 'index']);
    });

    Route::prefix('groups')->group(function () {
        Route::post('/', [GroupController::class, 'store']);
        Route::get('/', [GroupController::class, 'index']);
        Route::get('/{group}', [GroupController::class, 'show']);
        Route::post('/{group}', [GroupController::class, 'update']);
        Route::delete('/{group}', [GroupController::class, 'destroy']);
        Route::get('/{group}/users', [GroupController::class, 'getUsers']);
        Route::delete('/{group}/users/{user}', [GroupController::class, 'removeUser']);
        Route::post('/{group}/users/{user}', [GroupController::class, 'addUser']);
        Route::get('/{group}/report', [GroupController::class, 'reportFileChangeCount']);
        Route::get('/{group}/{file}/report', [GroupController::class, 'reportUserChange']);
    });

    Route::post('groups/{group}/files', [FileController::class, 'store']);
    Route::get('/groups/{group}/files', [FileController::class, 'index']);
    Route::get('/groups/{group}/files/{file}', [FileController::class, 'show']);
    Route::delete('files/{file}', [FileController::class, 'destroy']);
    Route::post('/groups/{group}/files/free', [FileController::class, 'free']);
    Route::post('/groups/{group}/files/{file}/commit', [FileController::class, 'commit']);
    Route::post('/groups/{group}/files/check', [FileController::class, 'check']);
});
