<?php

namespace Database\Seeders;

use App\Models\Servicio;
use Illuminate\Database\Seeder;

class ServicioSeeder extends Seeder
{
    public function run(): void
    {
        $servicios = [
            ['Desayuno', 18],
            ['Lavandería', 25],
            ['Traslado al aeropuerto', 60],
            ['Estacionamiento por día', 15],
        ];

        foreach ($servicios as [$nombre, $precio]) {
            Servicio::firstOrCreate(
                ['nombre_servicio' => $nombre],
                ['precio' => $precio]
            );
        }
    }
}
