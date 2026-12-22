<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Forma de pago de los pedidos (contra entrega o pagado) y cuándo se cobró.
 * El dinero cuenta en los reportes desde que el pedido está pagado (pagado_en).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            // 'contra_entrega' = se cobra al entregar | 'pagado' = el cliente ya pagó antes
            $table->string('forma_pago', 20)->default('contra_entrega')->after('estado')->index();
            // Momento en que se cobró. Null = todavía no entra el dinero.
            $table->timestamp('pagado_en')->nullable()->after('forma_pago')->index();
            $table->unsignedBigInteger('pagado_por')->nullable()->after('pagado_en');
        });

        // Pedidos anteriores: se consideran pagados (así los reportes históricos no cambian).
        // Los que seguían pendientes o cancelados no habían contado nunca, así que no se tocan.
        DB::table('pedidos')
            ->whereIn('estado', ['confirmado', 'en_proceso', 'enviado', 'entregado'])
            ->update([
                'forma_pago' => 'pagado',
                'pagado_en' => DB::raw('created_at'),
            ]);
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropColumn(['forma_pago', 'pagado_en', 'pagado_por']);
        });
    }
};
