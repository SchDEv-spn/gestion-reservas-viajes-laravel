<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_cliente');
            $table->string('apellido_cliente');
            $table->string('email');
            $table->string('telefono');
            $table->date('fecha_salida');
            $table->date('fecha_regreso');
            $table->unsignedInteger('cantidad_personas');
            $table->string('metodo_pago');
            $table->string('estado_reserva');
            $table->foreignId('destino_id')->constrained('destinos')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
