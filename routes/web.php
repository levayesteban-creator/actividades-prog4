<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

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

Route::prefix('products')->group(function () {
    // GET /products -> Muestra todos los productos
    Route::get('/', [ProductController::class, 'index']);

    // POST /products -> Crea un nuevo producto
    Route::post('/', [ProductController::class, 'store']);

    // GET /products/{id} -> Muestra un producto específico
    Route::get('/{id}', [ProductController::class, 'show']);


});
