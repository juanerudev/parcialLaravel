<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/test', function (Request $request) {
    return response()->json(['status' => true, 'message' => 'Hola mundo']);
});

Route::apiResource('products', ProductController::class);
Route::apiResource('categories', CategoryController::class);
