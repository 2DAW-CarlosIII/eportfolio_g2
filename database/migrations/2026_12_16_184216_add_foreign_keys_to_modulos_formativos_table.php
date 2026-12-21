<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('modulos_formativos', function (Blueprint $table) {
            // Si se borra el ciclo, se borran sus módulos.
            $table->foreign('ciclo_formativo_id')
                ->references('id')->on('ciclos_formativos')
                ->cascadeOnDelete();

            // Si se borra el docente, el módulo se queda sin docente.
            $table->foreign('docente_id')
                ->references('id')->on('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('modulos_formativos', function (Blueprint $table) {
            $table->dropForeign(['ciclo_formativo_id']);
            $table->dropForeign(['docente_id']);
        });
    }
};