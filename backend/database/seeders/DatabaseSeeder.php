<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        DB::table('productos')->insert([
            ['nombre' => 'Portátil Gaming DAW', 'precio' => 999.99, 'stock' => 15],
            ['nombre' => 'Monitor 27 Pulgadas 4K', 'precio' => 299.50, 'stock' => 30],
            ['nombre' => 'Teclado Mecánico RGB', 'precio' => 79.90, 'stock' => 50],
            ['nombre' => 'Servidor VPS AWS EC2', 'precio' => 150.00, 'stock' => 100]
        ]);
    }
}
