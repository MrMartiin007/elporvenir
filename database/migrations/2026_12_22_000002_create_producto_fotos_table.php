<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fotos adicionales de un producto. La foto principal sigue en productos.foto_producto.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('producto_fotos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('productos_id')->index();
            $table->string('ruta');
            $table->unsignedTinyInteger('orden')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('producto_fotos');
    }
};
