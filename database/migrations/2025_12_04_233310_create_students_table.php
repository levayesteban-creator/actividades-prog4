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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nombre del estudiante
            $table->string('email')->unique(); // Email único
            $table->string('dni'); // Documento de identidad
            $table->timestamps(); // Crea columnas created_at y updated_at
        }); // <-- CORRECCIÓN 1: Cierra el Schema::create()
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
}; // <-- CORRECCIÓN 2: Cierra la clase de migración (return new class)
