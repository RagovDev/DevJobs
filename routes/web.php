<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VacanteController;
use App\Http\Controllers\CandidatosController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificacionController;

Route::get('/', HomeController::class)->name('home');

//A la siguiente ruta se le coloca el middleware de 'rol.reclutador', debido a que solo los reclutadores pueden ver esa pagina. Los desarrolladores, se les debe enviar al home, junto al login para que vean las vacantes disponibles
Route::get('/dashboard', [VacanteController::class, 'dashboard'])->middleware(['auth', 'verified','rol.reclutador'])->name('dashboard');
Route::get('/vacantes/index', [VacanteController::class, 'index'])->middleware(['auth', 'verified'])->name('vacantes.index');
Route::get('/vacantes/create', [VacanteController::class, 'create'])->middleware(['auth', 'verified'])->name('vacantes.create');
Route::get('/vacantes/{vacante}/edit', [VacanteController::class, 'edit'])->middleware(['auth', 'verified'])->name('vacantes.edit');
Route::get('/vacantes/{vacante}', [VacanteController::class, 'show'])->name('vacantes.show');
Route::get('/candidatos/{vacante}',[CandidatosController::class, 'index'])->name('candidatos.index'); 

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
 
//Notificaciones
Route::get('/notificaciones', NotificacionController::class)->middleware(['auth', 'verified','rol.reclutador'])->name('notificaciones');

require __DIR__.'/auth.php';
