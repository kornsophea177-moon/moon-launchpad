<?php

use App\Http\Controllers\Api\TokenApiController;
use Illuminate\Support\Facades\Route;

Route::get('/chains', [TokenApiController::class, 'chains']);
Route::get('/tokens', [TokenApiController::class, 'tokens']);
Route::get('/tokens/{token}', [TokenApiController::class, 'show']);
Route::get('/tokens/{token}/solidity', [TokenApiController::class, 'solidity']);
Route::get('/pools', [TokenApiController::class, 'pools']);
Route::get('/community', [TokenApiController::class, 'community']);
