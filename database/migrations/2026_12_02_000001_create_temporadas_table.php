<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ambientación de temporada de la tienda (Navidad, Otoño, etc.). Las plantillas viven en config/temporadas.php;
     * aquí solo se guarda cuál está activa y sus opciones. Es idempotente: si la tabla ya existe no hace nada.
     */
    public function up(): void
    {
        if (Schema::hasTable('temporadas')) {
            return;
        }

        Schema::create('temporadas', function (Blueprint $table) {
            $table->id();
            $table->string('clave', 40)->unique();
            $table->boolean('activo')->default(false);
            $table->boolean('efectos')->default(true);
            $table->string('mensaje', 120)->nullable();
            $table->dateTime('inicia_en')->nullable();
            $table->dateTime('termina_en')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('temporadas');
    }
};
