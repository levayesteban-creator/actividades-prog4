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
        Schema::create('inventories', function (Blueprint $table) {
            $table->id(); // Columna autoincremental (ID)
            $table->string('product_name'); // Nombre del producto en inventario
            $table->integer('quantity'); // Cantidad del producto (número entero)
            $table->string('location')->nullable(); // Ubicación, permitimos que pueda estar vacío
            $table->timestamps(); // Columnas created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
