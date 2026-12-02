<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 80);
            $table->string('apellidos', 100);
            $table->string('email')->unique();
            $table->string('telefono', 20)->nullable();
            $table->string('direccion')->nullable();
            $table->string('ciudad', 80)->nullable();
            $table->string('entidad', 80)->nullable();
            $table->string('codigo_postal', 5)->nullable();
            $table->timestamps();

            $table->index('apellidos');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
