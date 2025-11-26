<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Ejecuta el seeder de productos para poblar la tabla 'productos'
        $this->call([
            ProductoSeeder::class, // <-- LLAMADA CLAVE: Esto ejecutará el ProductoSeeder
        ]);

        // 2. Ejecuta el seeder de usuario de prueba (mantenemos tu código original)
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}