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
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // Columna autoincremental (ID)
            $table->string('code')->unique(); // Código del producto, debe ser único
            $table->string('name'); // Nombre del producto
            $table->decimal('price', 8, 2); // Precio (Ej: 38383)
            $table->integer('stock'); // Cantidad en inventario
            $table->timestamps(); // Columnas created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
