<?php

use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\PuestoController;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\PlanillaController;

Route::get('/', function () {
    return redirect()->route('empleados.index');
});

Route::resource('empleados', EmpleadoController::class);
Route::resource('puestos', PuestoController::class);
Route::resource('departamentos', DepartamentoController::class);
Route::resource('planillas', PlanillaController::class);

