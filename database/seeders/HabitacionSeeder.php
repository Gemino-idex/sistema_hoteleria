<?php

namespace Database\Seeders;

use App\Models\Habitacion;
use Illuminate\Database\Seeder;

class HabitacionSeeder extends Seeder
{
    public function run(): void
    {
        $habitaciones = [
            ['101', 'Simple', 80],
            ['102', 'Doble', 130],
            ['103', 'Suite', 200],
            ['104', 'Doble', 130],
            ['105', 'Doble', 130],
            ['106', 'Suite', 200],
            ['107', 'Simple', 80],
            ['108', 'Simple', 80],
            ['109', 'Doble', 130],
            ['110', 'Suite', 200],
        ];

        foreach ($habitaciones as [$numero, $tipo, $precio]) {
            // El estado solo se fija al crear; EstadiaSeeder marca las ocupadas.
            Habitacion::firstOrCreate(
                ['numero' => $numero],
                ['tipo' => $tipo, 'precio_noche' => $precio, 'estado' => Habitacion::DISPONIBLE]
            );
        }
    }
}
