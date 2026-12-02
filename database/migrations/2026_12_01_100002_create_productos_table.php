<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias')->restrictOnDelete();
            $table->string('sku', 20)->unique();
            $table->string('nombre', 120);
            $table->string('slug', 140)->unique();
            $table->text('descripcion')->nullable();
            $table->decimal('precio', 10, 2);
            $table->unsignedInteger('existencias')->default(0);
            $table->boolean('es_kit')->default(false);
            $table->boolean('activo')->default(true);
            $table->timestamps();

            // Índices para las búsquedas más comunes del catálogo
            $table->index('activo');
            $table->index('es_kit');
            $table->index('nombre');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
