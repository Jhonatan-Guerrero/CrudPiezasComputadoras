<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\ComputadoraController;

Route::get('/', function () {
    return redirect()->route('computadoras.index');
});

Route::resource('computadoras', ComputadoraController::class);
