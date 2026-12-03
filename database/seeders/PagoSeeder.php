<?php

namespace Database\Seeders;

use App\Models\Estadia;
use App\Models\Huesped;
use App\Models\Pago;
use Illuminate\Database\Seeder;

class PagoSeeder extends Seeder
{
    /** Un pago inicial por estadía abierta de ejemplo. Requiere EstadiaSeeder. */
    public function run(): void
    {
        $pagos = [
            ['45678912', 100, 'Efectivo'],
            ['41234567', 260, 'Yape / Plin'],
        ];

        foreach ($pagos as [$dni, $monto, $metodo]) {
            $huesped = Huesped::where('dni', $dni)->firstOrFail();
            $estadia = Estadia::abiertas()->where('huesped_id', $huesped->id)->firstOrFail();

            Pago::firstOrCreate(
                ['estadia_id' => $estadia->id],
                ['fecha' => $estadia->fecha_ingreso->toDateString(), 'monto' => $monto, 'metodo_pago' => $metodo]
            );

            $estadia->sincronizarTotales();
        }
    }
}
