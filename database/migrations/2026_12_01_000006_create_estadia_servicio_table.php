<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estadia_servicio', function (Blueprint $table) {
            $table->foreignId('estadia_id')->constrained('estadias')->cascadeOnDelete();
            $table->foreignId('servicio_id')->constrained('servicios');
            $table->unsignedInteger('cantidad')->default(1);
            $table->date('fecha_consumo');
            $table->primary(['estadia_id', 'servicio_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estadia_servicio');
    }
};
