<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Un pedido que ya estaba pagado y se cancela pasa de "pagado" a "reembolsado".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->timestamp('reembolsado_en')->nullable()->after('pagado_por')->index();
        });

        // Pedidos que ya estaban cancelados con el pago registrado: pasan a reembolsado
        DB::table('pedidos')
            ->where('estado', 'cancelado')
            ->whereNotNull('pagado_en')
            ->update(['reembolsado_en' => DB::raw('updated_at')]);
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropColumn('reembolsado_en');
        });
    }
};
