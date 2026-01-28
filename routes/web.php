<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::middleware(['auth'])->group(function () {
        Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create'); // Buka Form
        Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store'); // Simpan Data
        Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit'); // Buka form edit
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update'); // Simpan perubahan
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy'); // Hapus data
    });
});

require __DIR__.'/auth.php';
