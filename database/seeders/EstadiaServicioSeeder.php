<?php

namespace Database\Seeders;

use App\Models\Estadia;
use App\Models\Huesped;
use App\Models\Servicio;
use Illuminate\Database\Seeder;

class EstadiaServicioSeeder extends Seeder
{
    /** Consumos de ejemplo en las estadías abiertas. Requiere EstadiaSeeder y ServicioSeeder. */
    public function run(): void
    {
        $consumos = [
            ['45678912', 'Desayuno', 1],
            ['45678912', 'Lavandería', 1],
            ['41234567', 'Desayuno', 2],
        ];

        foreach ($consumos as [$dni, $servicio, $cantidad]) {
            $huesped = Huesped::where('dni', $dni)->firstOrFail();
            $estadia = Estadia::abiertas()->where('huesped_id', $huesped->id)->firstOrFail();
            $servicio = Servicio::where('nombre_servicio', $servicio)->firstOrFail();

            $estadia->servicios()->syncWithoutDetaching([
                $servicio->id => ['cantidad' => $cantidad, 'fecha_consumo' => today()->toDateString()],
            ]);

            $estadia->sincronizarTotales();
        }
    }
}
