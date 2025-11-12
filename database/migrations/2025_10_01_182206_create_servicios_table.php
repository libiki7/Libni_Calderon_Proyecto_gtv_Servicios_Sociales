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
        Schema::create('servicio', function (Blueprint $table) {
            $table->id();
            $table->string('no_de_control',10);
            $table->string('periodo',50);
            $table->string('dependencia',100);
            $table->string('titular',50);
            $table->string('puesto',50)->nullable();

            $table->string('programa',250)->nullable();
            $table->string('modalidad',50);
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_termino')->nullable();
            $table->string('actividades',255);
            $table->string('tipo_programa',10)->nullable();
            $table->string('domicilio_dependencia',100);
            $table->string('responsable',50)->nullable();
            $table->string('ciudad',50);
            $table->string('estado',50);
            $table->string('folio',20);
            $table->string('aceptado',2)->nullable();
            $table->string('motivo',250)->nullable();
            $table->string('observaciones',255);
            $table->string('acreditado',5);
            $table->timestamps(); // Agregar antes del cierre de la función
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servicio');
        
    }
};
