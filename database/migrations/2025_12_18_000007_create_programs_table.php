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
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('resolution');
            $table->date('init_date');
            $table->date('finish_date');
            $table->decimal('designated_amount', 15, 2);
            $table->decimal('realized_amount', 15, 2);
            $table->string('status');
            $table->foreignId('crl_id')->constrained();
            $table->foreignId('trl_id')->constrained();
            $table->foreignId('ocde_id')->constrained();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('principal_researcher');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
