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
    { // <-- Aquí estaba tu corchete de apertura del método up
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable(); // nullable permite que esté vacío
            $table->timestamps();
        });
    } // <-- Cierre del método up()

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
}; // <-- ¡CORRECCIÓN CLAVE! Cierra la clase de migración y la sentencia 'return'.
