<?php

namespace Database\Seeders;

use App\Models\Huesped;
use Illuminate\Database\Seeder;

class HuespedSeeder extends Seeder
{
    public function run(): void
    {
        $huespedes = [
            ['45678912', 'Juan Pérez', '999222333'],
            ['41234567', 'María López', '988111222'],
            ['72345678', 'Carlos Ruiz', '977333444'],
        ];

        foreach ($huespedes as [$dni, $nombre, $telefono]) {
            Huesped::firstOrCreate(
                ['dni' => $dni],
                ['nombre_completo' => $nombre, 'telefono' => $telefono]
            );
        }
    }
}
