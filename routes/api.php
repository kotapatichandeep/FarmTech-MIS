<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FarmerController;
use App\Http\Controllers\Api\SchemeController;
use App\Http\Controllers\Api\ProductController;

Route::apiResource('farmers', FarmerController::class);
Route::apiResource('schemes', SchemeController::class);
Route::apiResource('products', ProductController::class);
