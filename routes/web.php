<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController; // Importar el controlador de productos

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

// 1. Ruta de bienvenida (la que ya tenías)
Route::get('/', function () {
    return view('welcome');
});

// 2. NUEVA RUTA: Muestra la lista de productos
// Requisito: Esta ruta debe apuntar a un método en un controlador.
// Usamos ProductoController@index para consultar la DB y mostrar la vista.
Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');

// Nota: Asegúrate de haber guardado el archivo ProductoController.php
// con la lógica index() que definimos en el paso anterior.