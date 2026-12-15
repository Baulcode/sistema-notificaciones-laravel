<?php

use App\Http\Controllers\Admin\AvisoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\NotificacionController;
use App\Http\Controllers\PreferenciaController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'create'])->name('login');
    Route::post('login', [AuthController::class, 'store'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/', [InicioController::class, 'index'])->name('inicio');
    Route::post('pedidos', [InicioController::class, 'pedido'])->name('pedidos.store');
    Route::post('mensajes', [InicioController::class, 'mensaje'])->name('mensajes.store');

    Route::controller(NotificacionController::class)->prefix('notificaciones')->name('notificaciones.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('resumen', 'resumen')->name('resumen');
        Route::post('leer-todas', 'leerTodas')->name('leer-todas');
        Route::get('{id}/abrir', 'abrir')->name('abrir');
        Route::patch('{id}/leida', 'leida')->name('leida');
        Route::delete('{id}', 'destroy')->name('destroy');
    });

    Route::get('preferencias', [PreferenciaController::class, 'edit'])->name('preferencias.edit');
    Route::put('preferencias', [PreferenciaController::class, 'update'])->name('preferencias.update');

    Route::middleware('can:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('avisos', [AvisoController::class, 'create'])->name('avisos.create');
        Route::post('avisos', [AvisoController::class, 'store'])->name('avisos.store');
    });
});
