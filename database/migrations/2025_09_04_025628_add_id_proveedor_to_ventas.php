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
        Schema::table('ventas', function (Blueprint $table) {
            // Agrega la columna nullable y con índice
            $table->unsignedBigInteger('id_proveedor')
                  ->nullable()
                  ->after('id_cliente')
                  ->index();

            // OPCIONAL: si quieres la FK y estás seguro de que la tabla `proveedores` ya existe,
            // descomenta este bloque:
            //
            // $table->foreign('id_proveedor')
            //       ->references('id')->on('proveedores')
            //       ->nullOnDelete(); // si borras el proveedor, deja null en ventas
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            // Si existe una FK sobre id_proveedor, intenta removerla (por si se añadió en algún momento)
            try {
                $table->dropForeign(['id_proveedor']);
            } catch (\Throwable $e) {
                // Silencioso: la FK puede no existir y no pasa nada
            }

            // Quita la columna si existe
            if (Schema::hasColumn('ventas', 'id_proveedor')) {
                $table->dropColumn('id_proveedor');
            }
        });
    }
};
