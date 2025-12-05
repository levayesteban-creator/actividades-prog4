<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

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

Route::resource('profiles', ProfileController::class);

// Si ya tenías otras rutas, asegúrate de mantenerlas:
// Route::resource('students', StudentController::class);
// Route::resource('categories', CategoryController::class);
// Route::prefix('products')->group(...)
