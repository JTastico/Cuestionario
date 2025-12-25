<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgramsController;
use App\Http\Controllers\ProtocolosController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ReporteProtocolosController;
use Inertia\Inertia;



Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/reportes/general', [ReporteController::class, 'reporteGeneral'])->name('reportes.general');
    Route::get('/reportes/proyecto/{id}', [ReporteController::class, 'reporteIndividual'])->name('reportes.individual');
});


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

    // Rutas para la gestión de Programas
    Route::get('/proyectos', [ProgramsController::class, 'index'])->name('programs.index');
    Route::post('/proyectos', [ProgramsController::class, 'store'])->name('programs.store');

    // Nueva ruta para Protocolos
    Route::get('/protocolos', [ProtocolosController::class, 'index'])->name('protocolos.index');
    Route::get('/protocolos/nuevo', [ProtocolosController::class, 'create'])->name('protocolos.create');
    Route::post('/protocolos', [ProtocolosController::class, 'store'])->name('evaluations.store');


    // Rutas para Reportes de Evaluaciones
    Route::prefix('reportes-evaluaciones')->name('reportes.evaluaciones.')->group(function () {
        
        // Reporte General (Solo Admin)
        Route::get('/general', [ReporteProtocolosController::class, 'general'])
            ->name('general')
            ->middleware('admin'); 
            
        // Reporte Individual (Dueño o Admin)
        Route::get('/individual/{id}', [ReporteProtocolosController::class, 'individual'])
            ->name('individual');
    });

    // Nueva ruta para Interpretación
    Route::get('/interpretacion', function () {
        return inertia('Interpretacion');
    })->name('interpretacion.index');
});

require __DIR__.'/auth.php';
