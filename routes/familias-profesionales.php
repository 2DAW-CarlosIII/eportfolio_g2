<?php


use App\Http\Controllers\FamiliaProfesionalController;
use Illuminate\Support\Facades\Route;


Route::controller(FamiliaProfesionalController::class)->prefix('familias-profesionales')->name('familias-profesionales.')->group(function () {
    // Públicas
    Route::get('/', 'index')->name('index');
    Route::get('show/{id}', 'show')->whereNumber('id')->name('show');

    // Solo para usuarios identificados
    Route::middleware('auth')->group(function () {
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('edit/{id}', 'edit')->whereNumber('id')->name('edit');
        Route::put('edit/{id}', 'update')->whereNumber('id')->name('update');
    });
});
