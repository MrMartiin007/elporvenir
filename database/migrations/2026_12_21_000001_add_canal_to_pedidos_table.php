<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Canal por el que llegó el pedido: web (tienda en línea) o una red social
     * (whatsapp, facebook, tiktok, instagram). Los pedidos existentes quedan como web.
     */
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->string('canal', 20)->default('web')->after('numero_pedido')->index();
            // Quién registró el pedido (solo aplica a los de redes sociales, que se cargan desde el panel)
            $table->unsignedBigInteger('creado_por')->nullable()->after('canal');
        });
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropIndex(['canal']);
            $table->dropColumn(['canal', 'creado_por']);
        });
    }
};
