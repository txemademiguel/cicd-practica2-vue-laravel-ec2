<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('productos')->insert([
            ['nombre' => 'Portátil Gaming DAW', 'precio' => 999.99, 'stock' => 15, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Monitor 27 Pulgadas 4K', 'precio' => 299.50, 'stock' => 30, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Teclado Mecánico RGB', 'precio' => 79.90, 'stock' => 50, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Servidor VPS AWS EC2', 'precio' => 150.00, 'stock' => 100, 'created_at' => now(), 'updated_at' => now()]
        ]);
    }
}
?>