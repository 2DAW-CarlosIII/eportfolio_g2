<?php


use App\Http\Controllers\EvidenciaController;
Route::controller(EvidenciaController::class)->prefix('evidencias')->name('evidencias.')->group(function () {

    Route::get('/', 'index')->name('index');

    Route::get('/show/{id}', 'show')->name('show')->whereNumber('id');
Route::middleware(['auth'])->group(function () {
    Route::get('/create', 'create')->name('create');

    Route::get('/edit/{id}', 'edit')->name('edit')->whereNumber('id');

    Route::post('/', 'store')->name('store');

    Route::put('/edit/{id}', 'update')->name('update')->whereNumber('id');

});
});

