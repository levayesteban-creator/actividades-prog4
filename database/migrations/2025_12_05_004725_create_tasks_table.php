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
        // Sustituimos el contenido actual con la nueva definición de columnas
        Schema::create('tasks', function (Blueprint $table) {
            $table->id(); // Columna autoincremental (ID)
            $table->string('title'); // Título de la tarea
            $table->boolean('is_completed')->default(false); // Estado: 0 (falso) por defecto
            $table->timestamps(); // Columnas created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
