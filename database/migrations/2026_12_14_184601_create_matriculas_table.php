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
            $table->foreignId('estudiante_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('modulo_formativo_id')->constrained('modulos_formativos')->onDelete('cascade');
            $table->timestamps();


            $table->unique(['estudiante_id', 'modulo_formativo_id']);
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('matriculas');
    }
};
