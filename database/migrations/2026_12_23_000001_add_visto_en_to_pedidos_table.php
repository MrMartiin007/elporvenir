<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->timestamp('visto_en')->nullable();
        });

        // Lo ya atendido no debe aparecer como nuevo: solo quedan sin ver los web pendientes
        DB::table('pedidos')
            ->where(fn ($q) => $q->where('estado', '!=', 'pendiente')->orWhere('canal', '!=', 'web'))
            ->update(['visto_en' => DB::raw('created_at')]);
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropColumn('visto_en');
        });
    }
};
