<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aquí es donde puedes registrar rutas web para tu aplicación.
| ...
*/

Route::get('/', function () {
    return view('welcome');
});

// ⬅️ DEFINICIÓN DE LA RUTA DE RECURSO
Route::resource('orders', OrderController::class);
