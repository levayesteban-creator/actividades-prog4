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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('order_number'); // Número de pedido (string)

            // ⬅ CLAVE FORÁNEA: Relación con la tabla 'users'
            // Crea la columna 'user_id' y establece la restricción de clave foránea
            $table->foreignId('user_id')->constrained();

            $table->decimal('total', 10, 2); // Precio total (10 dígitos en total, 2 decimales)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
