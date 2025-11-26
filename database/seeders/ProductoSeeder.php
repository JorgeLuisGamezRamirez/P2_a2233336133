<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto; // Importar el modelo Producto, crucial para Eloquent

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Insertar entre 3 y 5 productos de ejemplo 
        Producto::create([
            'nombre' => 'Laptop Gamer Pro',
            'descripcion' => 'Portátil de alto rendimiento con gráficos dedicados y refrigeración líquida.',
            'precio' => 1250.99, // Utilizando decimal/float [cite: 14]
        ]);

        Producto::create([
            'nombre' => 'Mouse Ergonómico',
            'descripcion' => 'Ratón inalámbrico diseñado para reducir la fatiga en la mano.',
            'precio' => 25.50,
        ]);

        Producto::create([
            'nombre' => 'Monitor 4K Curvo',
            'descripcion' => 'Pantalla de 32 pulgadas con resolución Ultra HD para una inmersión total.',
            'precio' => 459.00,
        ]);

        Producto::create([
            'nombre' => 'Teclado Mecánico RGB',
            'descripcion' => 'Teclado con switches silenciosos y retroiluminación personalizable.',
            'precio' => 75.95,
        ]);
        
        // (4 productos insertados)
    }
}