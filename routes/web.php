<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleadoController;

Route::redirect('/', '/empleados');

Route::resource('empleados', EmpleadoController::class)
    ->parameters(['empleados'=>'empleado'])
    ->except(['show']);


