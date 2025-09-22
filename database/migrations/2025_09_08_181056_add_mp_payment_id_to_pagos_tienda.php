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
        Schema::table('pagos_tienda', function (Blueprint $table) {
            if (!Schema::hasColumn('pagos_tienda', 'mp_payment_id')) {
                $table->string('mp_payment_id')
                      ->nullable()
                      ->unique()
                      ->after('id_venta'); // lo agrega después de la columna id_venta
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pagos_tienda', function (Blueprint $table) {
            if (Schema::hasColumn('pagos_tienda', 'mp_payment_id')) {
                $table->dropUnique(['mp_payment_id']); // elimina el índice único
                $table->dropColumn('mp_payment_id');   // elimina la columna
            }
        });
    }
};
