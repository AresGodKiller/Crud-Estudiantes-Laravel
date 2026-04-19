<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\CarreraController;

Route::get('/', fn() => redirect()->route('estudiantes.index'));

// crud de carreras para darles sus rutas correspondientes
Route::get('carreras', [CarreraController::class, 'index'])->name('carreras.index');
Route::get('carreras/create', [CarreraController::class, 'create'])->name('carreras.create');
Route::post('carreras', [CarreraController::class, 'store'])->name('carreras.store');
Route::get('carreras/{carrera}/edit', [CarreraController::class, 'edit'])->name('carreras.edit');
Route::put('carreras/{carrera}', [CarreraController::class, 'update'])->name('carreras.update');
Route::delete('carreras/{carrera}', [CarreraController::class, 'destroy'])->name('carreras.destroy');

// crud de estudiantes para darles sus rutas correspondientes
Route::get('estudiantes', [EstudianteController::class, 'index'])->name('estudiantes.index');
Route::get('estudiantes/create', [EstudianteController::class, 'create'])->name('estudiantes.create');
Route::post('estudiantes', [EstudianteController::class, 'store'])->name('estudiantes.store');
Route::get('estudiantes/{estudiante}/edit', [EstudianteController::class, 'edit'])->name('estudiantes.edit');
Route::put('estudiantes/{estudiante}', [EstudianteController::class, 'update'])->name('estudiantes.update');
Route::delete('estudiantes/{estudiante}', [EstudianteController::class, 'destroy'])->name('estudiantes.destroy');