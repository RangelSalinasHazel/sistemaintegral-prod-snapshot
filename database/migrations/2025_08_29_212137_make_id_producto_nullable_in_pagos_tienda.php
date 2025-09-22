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
            // Hacer que id_producto acepte NULL
            $table->integer('id_producto')->nullable()->change();
            // 👉 Si originalmente era unsigned, cámbialo a:
            // $table->unsignedInteger('id_producto')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pagos_tienda', function (Blueprint $table) {
            // Revertir a NOT NULL
            $table->integer('id_producto')->nullable(false)->change();
            // 👉 O si era unsigned:
            // $table->unsignedInteger('id_producto')->nullable(false)->change();
        });
    }
};
