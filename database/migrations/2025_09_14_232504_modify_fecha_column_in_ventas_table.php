<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            // 🔥 Cambiar el campo `fecha` a datetime
            $table->dateTime('fecha')->change();
        });
    }

    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            // 🔙 Volver a TEXT si haces rollback
            $table->text('fecha')->change();
        });
    }
};
