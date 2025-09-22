<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Para usar ->change() asegúrate de tener doctrine/dbal instalado.
        Schema::table('ventas', function (Blueprint $table) {
            $table->integer('id_cliente')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            // OJO: si hay filas con NULL en id_cliente, esta reversión fallará.
            // Asegúrate de limpiar/poner un valor antes de revertir.
            $table->integer('id_cliente')->nullable(false)->change();
        });
    }
};
