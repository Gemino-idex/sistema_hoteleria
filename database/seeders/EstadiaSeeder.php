<?php

namespace Database\Seeders;

use App\Models\Estadia;
use App\Models\Habitacion;
use App\Models\Huesped;
use Illuminate\Database\Seeder;

class EstadiaSeeder extends Seeder
{
    /**
     * Tres estadías abiertas de ejemplo para que Inicio, Habitaciones y Cuentas muestren datos.
     * Requiere HabitacionSeeder y HuespedSeeder.
     */
    public function run(): void
    {
        $estadias = [
            ['102', '45678912', 1],
            ['105', '41234567', 2],
            ['108', '72345678', 0],
        ];

        foreach ($estadias as [$numero, $dni, $diasAtras]) {
            $habitacion = Habitacion::where('numero', $numero)->firstOrFail();
            $huesped = Huesped::where('dni', $dni)->firstOrFail();

            $estadia = Estadia::firstOrCreate(
                ['habitacion_id' => $habitacion->id, 'huesped_id' => $huesped->id, 'fecha_salida' => null],
                ['fecha_ingreso' => today()->subDays($diasAtras)->toDateString()]
            );

            $habitacion->update(['estado' => Habitacion::OCUPADA]);
            $estadia->sincronizarTotales();
        }
    }
}
