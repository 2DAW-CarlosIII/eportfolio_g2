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
        Schema::create('matriculas', function (Blueprint $table) {
            $table->id();
            $table->foreign('estudiante_id')->references('id')->on('users')->constrained()->cascadeOnDelete();
            $table->foreign('modulo_formativo_id')->references('id')->on('modulos_formativos')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['estudiante_id', 'modulo_formativo_id']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matriculas');
    }
};
