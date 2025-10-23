<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UpdateStatusController;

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

Route::post('/register', [RegisterController::class, 'register']);
Route::post('/login', [LoginController::class, 'login']);

Route::middleware('auth:sanctum')->group(function(){
    Route::middleware('check.task.creator')->group(function(){
        Route::apiResource('/categories', CategoryController::class);
        Route::apiResource('/tasks', TaskController::class);
        Route::apiResource('/tags', TagController::class);
    });
    Route::middleware('check.task.assignee')->group(function(){
        Route::patch('/tasks/{taskId}/updateStatus', [UpdateStatusController::class, 'updateStatus']);
    });
});


// Route::resource('/register', UserController::class);
