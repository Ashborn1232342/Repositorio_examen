<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\EspecialidadController;
use App\Http\Controllers\CategoriaAtencionController;
use App\Http\Controllers\AtencionController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\ProfesionalController;
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/especialidad', [EspecialidadController::class, 'index'])->name('especialidad.index');
    Route::get('/especialidad/create', [EspecialidadController::class, 'create'])->name('especialidad.create');

    Route::get('/categoria_atencion', [CategoriaAtencionController::class, 'index'])->name('categoria_atencion.index');
    Route::get('/categoria_atencion/create', [CategoriaAtencionController::class, 'create'])->name('categoria_atencion.create');

    Route::get('/atencion', [AtencionController::class, 'index'])->name('atencion.index');
    Route::get('/atencion/create', [AtencionController::class, 'create'])->name('atencion.create');

    Route::get('/pacientes', [PacienteController::class, 'index'])->name('pacientes.index');
    Route::get('/pacientes/create', [PacienteController::class, 'create'])->name('pacientes.create');

    Route::get('/profesional', [ProfesionalController::class, 'index'])->name('profesional.index');
    Route::get('/profesional/create', [ProfesionalController::class, 'create'])->name('profesional.create');

});

require __DIR__.'/auth.php';
