<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventoryController; //  IMPORTAR el controlador de Inventario

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// DEFINICIÓN DE LA RUTA DE RECURSO
Route::resource('inventories', InventoryController::class);

// Nota: Si tenías otras rutas, como las de 'products', 'tasks', 'orders', etc.,
// asegúrate de que sigan en el archivo.
