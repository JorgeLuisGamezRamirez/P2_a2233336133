<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto; // 1. Importar el modelo Producto para usar Eloquent

class ProductoController extends Controller
{
    /**
     * Muestra una lista de todos los productos.
     */
    public function index()
    {
        // 2. Usar el modelo Producto para consultar todos los registros de la tabla 'productos'.
        // Esto cumple con el requisito de usar Producto::all()
        $productos = Producto::all();

        // 3. Retornar la vista 'productos.index' (o 'productos.productos' si usaste ese nombre), 
        // pasándole los productos como un array asociativo.
        return view('productos.index', [
            'productos' => $productos,
        ]);
    }
}