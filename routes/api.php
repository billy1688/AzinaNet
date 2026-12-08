<?php

use App\Http\Controllers\AzinaNet\EndpointTocDoLanController;
use App\Http\Controllers\AzinaNet\LuotDoApiController;
use Illuminate\Support\Facades\Route;

// API AzinaNet cho app dien thoai
Route::get('/v1/ping-health', [LuotDoApiController::class, 'health']);
Route::post('/v1/luot-do', [LuotDoApiController::class, 'store'])->middleware('azinanet.api-key');

// Endpoint do toc do trong LAN do may chu tu host (app dien thoai do vong trong nha)
Route::get('/v1/speedtest/ping', [EndpointTocDoLanController::class, 'ping'])->middleware('azinanet.api-key');
Route::get('/v1/speedtest/down', [EndpointTocDoLanController::class, 'down'])->middleware('azinanet.api-key');
Route::post('/v1/speedtest/up', [EndpointTocDoLanController::class, 'up'])->middleware('azinanet.api-key');
