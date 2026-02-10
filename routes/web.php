<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\InicioController;

Route::get('/', [InicioController::class, 'index'])->name('inicio');

Route::controller(PersonaController::class)->group(function () {
    Route::get('/personas', 'index')->name('personas.index');
    Route::get('/personas/create', 'create')->name('personas.create');
    Route::get('/personas/{id}', 'show')->whereNumber('id')->name('personas.show');
    Route::get('/personas/{id}/edit', 'edit')->whereNumber('id')->name('personas.edit');
    Route::post('/personas', 'save')->name('personas.save');
    Route::put('/personas/{id}', 'update')->whereNumber('id')->name('personas.update');
    Route::delete('/personas/{id}', 'destroy')->whereNumber('id')->name('personas.destroy');
});
