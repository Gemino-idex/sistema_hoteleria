<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->decimal('monto', 10, 2);
            $table->string('metodo_pago', 30);
            $table->foreignId('estadia_id')->constrained('estadias');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
