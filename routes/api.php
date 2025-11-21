<?php

use App\Http\Controllers\API\ApiController;
use App\Http\Controllers\API\CategoryController as APICategoryController;
// Alias استعاري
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

//  localhost:8000/api/categories
// Route::get('categories', [APICategoryController::class, 'index']);
// Route::post('categories', [APICategoryController::class, 'store']);
// Route::get('categories/{id}', [APICategoryController::class, 'show']);
// Route::put('categories/{id}', [APICategoryController::class, 'update']);
// Route::delete('categories/{id}', [APICategoryController::class, 'destroy']);
Route::apiResource('categories', APICategoryController::class);

// localhost:8000/api/register
Route::post("register", [ApiController::class, "register"]);
Route::post("login", [ApiController::class, "login"]);

Route::group([
    "middleware" => ["auth:api"]
], function () {

    Route::get("profile", [ApiController::class, "profile"]);
    Route::get("refresh", [ApiController::class, "refreshToken"]);
    Route::get("logout", [ApiController::class, "logout"]);
});