<?php

use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::resource('users', UserController::class)->except('show')
        ->middlewareFor('index', 'permission:user.view')
        ->middlewareFor(['create', 'store'], 'permission:user.create')
        ->middlewareFor(['edit', 'update'], 'permission:user.edit')
        ->middlewareFor('destroy', 'permission:user.delete');
    Route::resource('roles', RoleController::class)->except('show')
        ->middlewareFor('index', 'permission:role.view')
        ->middlewareFor(['create', 'store'], ['role:admin', 'permission:role.create'])
        ->middlewareFor(['edit', 'update'], ['role:admin', 'permission:role.edit'])
        ->middlewareFor('destroy', ['role:admin', 'permission:role.delete']);
    Route::resource('permissions', PermissionController::class)->except('show')
        ->middlewareFor('index', 'permission:permission.view')
        ->middlewareFor(['create', 'store'], ['role:admin', 'permission:permission.create'])
        ->middlewareFor(['edit', 'update'], ['role:admin', 'permission:permission.edit'])
        ->middlewareFor('destroy', ['role:admin', 'permission:permission.delete']);
});
