<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    /**
     * Ejecuta los seeders de la base de datos.
     *
     * @return void
     */
    public function run()
    {
        // Agrega otros seeders aquí si los tienes
        $this->call(UserSeeder::class);
        $this->call(CategoriaSeeder::class);
        $this->call(CaracteristicaSeeder::class);
        $this->call(PromocionSeeder::class);
        $this->call(ProductoSeeder::class);
    }
}
