<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Qué componentes trae cada kit (relación muchos a muchos entre productos).
     */
    public function up(): void
    {
        Schema::create('kit_componentes', function (Blueprint $table) {
            $table->foreignId('kit_id')->constrained('productos')->cascadeOnDelete();
            $table->foreignId('componente_id')->constrained('productos')->cascadeOnDelete();
            $table->unsignedSmallInteger('cantidad')->default(1);

            $table->primary(['kit_id', 'componente_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kit_componentes');
    }
};
