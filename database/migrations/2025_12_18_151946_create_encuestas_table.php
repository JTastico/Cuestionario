<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('encuestas', function (Blueprint $table) {
            $table->id();
            // Datos del Encuestado
            $table->string('nombre_encuestado')->nullable();
            // Datos del Proyecto
            $table->string('nombre_proyecto')->nullable();
            $table->string('resolucion')->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->decimal('monto_asignado', 15, 2)->nullable();
            $table->decimal('monto_ejecutado', 15, 2)->nullable();
            $table->string('estado');

            // Niveles de Madurez y Área
            $table->integer('trl_nivel');
            $table->integer('crl_nivel');
            $table->json('ods_objetivos')->nullable();
            $table->string('area_ocde');

            // Las 30 preguntas de difusión (p1 a p30)
            for ($i = 1; $i <= 30; $i++) {
                $table->integer("p$i");
            }

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('encuestas');
    }
};