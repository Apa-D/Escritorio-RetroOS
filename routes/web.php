<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JuegosController;
use App\Http\Controllers\MusicaController;
use App\Http\Controllers\AuthController;
use App\Models\Panel;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'LoginPage'])->name('login');
Route::post('/login', [AuthController::class, 'check'])->name('login.check');
Route::get('/register', [AuthController::class, 'RegisterPage'])->name('register');
Route::post('/register', [AuthController::class, 'store'])->name('register.store');
Route::middleware(['auth'])->group(function () {

    Route::get('/inicio', function () {
        $panel = Panel::where('user_id', Auth::id())->first();
        return view('inicio', compact('panel'));
    })->name('inicio');

    Route::get('/panel_de_control', [AuthController::class, 'ControlPanel'])->name('panel_de_control');
    Route::post('/panel_de_control', [AuthController::class, 'UpdateProfile'])->name('panel_de_control.update');

    Route::get('/juegos', [JuegosController::class, 'listadejuegos'])->name('juegos');

    Route::get('/lares', [MusicaController::class, 'lares'])->name('lares');
    Route::post('/lares/descargar', [MusicaController::class, 'descargar'])->name('lares.descargar');

    Route::get('/musica', [MusicaController::class, 'biblioteca'])->name('musica'); 
    Route::delete('/musica/eliminar', [MusicaController::class, 'eliminar'])->name('musica.eliminar');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
