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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();

            // CLAVE FORÁNEA: Conecta con la tabla 'users'
            // user_id es la clave foránea. constrained() asume que la tabla target es 'users'
            // onDelete('cascade') asegura que si se borra un usuario, su perfil también se borra.
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('phone');    // Número de teléfono
            $table->text('address');    // Dirección
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
