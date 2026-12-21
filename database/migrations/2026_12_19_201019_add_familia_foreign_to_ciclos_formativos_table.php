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
        Schema::table('ciclos_formativos', function (Blueprint $table) {
            $table->foreign('familia_profesional_id')->references('id')->on('familias_profesionales')->cascadeOnDelete();
            $table->enum('grado', ['basico', 'medio', 'superior'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ciclos_formativos', function (Blueprint $table) {
            $table->dropForeign(['familia_profesional_id']);
        });
    }
};
