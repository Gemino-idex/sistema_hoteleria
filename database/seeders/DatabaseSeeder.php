<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * El orden respeta las claves foráneas.
     */
    public function run(): void
    {
        $this->call([
            UsuarioAccesoSeeder::class,
            HabitacionSeeder::class,
            HuespedSeeder::class,
            ServicioSeeder::class,
            EstadiaSeeder::class,
            PagoSeeder::class,
            EstadiaServicioSeeder::class,
        ]);
    }
}
