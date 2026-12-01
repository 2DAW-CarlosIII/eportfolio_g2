<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PerfilController;


Route::get('/', HomeController::class)->name('home');


require __DIR__ . '/evidencias.php';
require __DIR__ . '/familias-profesionales.php';
require __DIR__ . '/ciclos-formativos.php';
require __DIR__ . '/modulos-formativos.php';


Route::get('/perfil/{id?}', PerfilController::class)->whereNumber('id')->name('perfil');

Route::get('/acerca', function () {
    return [
        'aplicacion' => config('app.name'),
        'centro' => config('eportfolio.centro'),
    ];
})->name('acerca');


Route::get('/prueba-mensaje', function () {
    return redirect()->route('evidencias.index')
        ->with('mensaje', "Esto es un mensaje de prueba.");
})->name('prueba-mensaje');



use App\Http\Controllers\ProfileController;



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
