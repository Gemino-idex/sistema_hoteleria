<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('habitaciones', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 10)->unique();
            // Las vistas muestran Simple / Doble / Suite; el esquema original no tenía este campo.
            $table->string('tipo', 20)->default('Simple');
            $table->decimal('precio_noche', 10, 2);
            $table->string('estado', 20)->default('disponible'); // disponible | ocupada
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('habitaciones');
    }
};
