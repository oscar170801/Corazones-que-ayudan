<?php

use App\Http\Controllers\DonacionController;
use App\Http\Controllers\OrganizadorController;
use App\Http\Middleware\SoloOrganizador;
use Illuminate\Support\Facades\Route;

// Público
Route::get('/', [DonacionController::class, 'inicio'])->name('inicio');
Route::get('/donar', [DonacionController::class, 'formulario'])->name('donar');
Route::post('/donar', [DonacionController::class, 'guardar'])->name('donar.guardar');
Route::get('/impacto', [DonacionController::class, 'impacto'])->name('impacto');

// Acceso del organizador
Route::get('/organizador/login', [OrganizadorController::class, 'formularioLogin'])->name('organizador.login.form');
Route::post('/organizador/login', [OrganizadorController::class, 'login'])->name('organizador.login');

// Panel del organizador (protegido)
Route::middleware(SoloOrganizador::class)->prefix('organizador')->group(function () {
    Route::get('/', [OrganizadorController::class, 'panel'])->name('organizador.panel');
    Route::patch('/donaciones/{donacion}', [OrganizadorController::class, 'actualizarDonacion'])->name('organizador.donaciones.actualizar');
    Route::get('/familias', [OrganizadorController::class, 'familias'])->name('organizador.familias');
    Route::post('/familias', [OrganizadorController::class, 'guardarFamilia'])->name('organizador.familias.guardar');
    Route::delete('/familias/{familia}', [OrganizadorController::class, 'eliminarFamilia'])->name('organizador.familias.eliminar');
    Route::post('/salir', [OrganizadorController::class, 'salir'])->name('organizador.salir');
});
