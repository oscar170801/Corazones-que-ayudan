<?php

use App\Http\Controllers\DonacionController;
use App\Http\Controllers\OrganizadorController;
use App\Http\Controllers\PaginaController;
use Illuminate\Support\Facades\Route;

// vistas publicas
Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');
Route::get('/donar', [PaginaController::class, 'donar'])->name('donar');
Route::post('/donar', [DonacionController::class, 'guardar'])->name('donar.guardar');
Route::get('/impacto', [PaginaController::class, 'impacto'])->name('impacto');

// acceso y panel de organizadores
Route::get('/organizadores', [OrganizadorController::class, 'loginForm'])->name('organizador.login');
Route::post('/organizadores', [OrganizadorController::class, 'entrar'])->name('organizador.entrar');
Route::get('/organizador', [OrganizadorController::class, 'panel'])->name('organizador.panel');
Route::post('/organizador/donacion/{id}', [DonacionController::class, 'actualizar'])->name('donacion.actualizar');
Route::get('/organizador/familias', [OrganizadorController::class, 'familias'])->name('organizador.familias');
Route::post('/organizador/familias', [OrganizadorController::class, 'guardarFamilia'])->name('organizador.familias.guardar');
Route::get('/organizador/salir', [OrganizadorController::class, 'salir'])->name('organizador.salir');
