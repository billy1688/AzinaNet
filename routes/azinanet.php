<?php

use App\Http\Controllers\AzinaNet\DoWebController;
use App\Http\Controllers\AzinaNet\LuotDoController;
use App\Http\Controllers\AzinaNet\NhaController;
use App\Http\Controllers\AzinaNet\TaiAppController;
use App\Http\Controllers\AzinaNet\ThietBiController;
use App\Http\Controllers\AzinaNet\TongQuanController;
use Illuminate\Support\Facades\Route;

// AzinaNet (web, sau dang nhap)
Route::middleware(['auth', 'verified'])->prefix('azinanet')->name('azinanet.')->group(function (): void {
    Route::get('/', [TongQuanController::class, 'index'])->name('tong-quan');
    Route::post('/do-web', [DoWebController::class, 'store'])->name('do-web.store');
    Route::get('/luot-do', [LuotDoController::class, 'index'])->name('luot-do.index');
    Route::get('/luot-do/{luotDo}', [LuotDoController::class, 'show'])->name('luot-do.show');
    Route::get('/nha', [NhaController::class, 'index'])->name('nha.index');
    Route::get('/nha/{nha}', [NhaController::class, 'show'])->name('nha.show');
    Route::get('/thiet-bi', [ThietBiController::class, 'index'])->name('thiet-bi.index');
    Route::get('/tai-app', [TaiAppController::class, 'tai'])->name('tai-app');
});
