<?php

use App\Http\Controllers\AzinaNet\LuotDoApiController;
use Illuminate\Support\Facades\Route;

// API AzinaNet cho app dien thoai
Route::get('/v1/ping-health', [LuotDoApiController::class, 'health']);
Route::post('/v1/luot-do', [LuotDoApiController::class, 'store'])->middleware('azinanet.api-key');
