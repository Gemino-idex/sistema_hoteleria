<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estadias', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_ingreso');
            $table->date('fecha_salida')->nullable(); // null = estadía abierta
            $table->decimal('total_pago', 10, 2)->default(0);
            $table->decimal('total_consumo', 10, 2)->default(0);
            $table->foreignId('habitacion_id')->constrained('habitaciones');
            $table->foreignId('huesped_id')->constrained('huespedes');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estadias');
    }
};
