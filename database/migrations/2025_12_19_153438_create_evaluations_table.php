<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            // Relación con el proyecto
            $table->foreignId('program_id')->constrained()->onDelete('cascade');
            // Relación con la pregunta (1-30)
            $table->foreignId('question_id')->constrained()->onDelete('cascade');
            // Relación con el usuario que evalúa
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // Puntaje de la escala de Likert (1-5)
            $table->integer('score');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};