<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ModuloFormativoController;
Route::controller(ModuloFormativoController::class)
  ->prefix('modulos-formativos')
  ->name('modulos-formativos.')
  ->group(function () {

      // Rutas públicas
      Route::get('/', 'index')->name('index');
      Route::get('show/{id}', 'show')
          ->whereNumber('id')
          ->name('show');

      // Rutas protegidas
      Route::middleware('auth')->group(function () {
          Route::get('create', 'create')->name('create');
          Route::post('/', 'store')->name('store');
          Route::get('edit/{id}', 'edit')
              ->whereNumber('id')
              ->name('edit');
          Route::put('edit/{id}', 'update')
              ->whereNumber('id')
              ->name('update');
      });
  });

