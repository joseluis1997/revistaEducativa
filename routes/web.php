<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticuloController;
use App\Http\Controllers\RevistaController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\TallerController;

Route::get('/', function () {
    return view('welcome', [
        'articulos' => \App\Models\Articulo::latest()->take(4)->get(),
    ]);
});

Route::get('/articulos', [ArticuloController::class, 'index']);
Route::get('/articulos/{id}', [ArticuloController::class, 'show']);
Route::get('/revistas', [RevistaController::class, 'index']);
Route::get('/cursos', [CursoController::class, 'index']);
Route::get('/talleres', [TallerController::class, 'index']);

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

    Route::resource('articulos', \App\Http\Controllers\Admin\ArticuloController::class);
    Route::resource('revistas', \App\Http\Controllers\Admin\RevistaController::class);
    Route::resource('cursos', \App\Http\Controllers\Admin\CursoController::class);
    Route::resource('talleres', \App\Http\Controllers\Admin\TallerController::class);
});
Route::get('/articulos', [ArticuloController::class, 'index']);
Route::get('/articulos/{id}', [ArticuloController::class, 'show']);
Route::get('/revistas', [RevistaController::class, 'index']);
Route::get('/cursos', [CursoController::class, 'index']);
Route::get('/talleres', [TallerController::class, 'index']);
require __DIR__.'/auth.php';

