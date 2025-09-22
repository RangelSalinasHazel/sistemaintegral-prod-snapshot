<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Convertimos primero los valores a formato Y-m-d
        DB::statement("UPDATE cajas SET fecha = STR_TO_DATE(fecha, '%d/%m/%Y') WHERE fecha LIKE '%/%/%'");

        Schema::table('cajas', function (Blueprint $table) {
            $table->date('fecha')->change(); // ✅ ahora será DATE
        });
    }

    public function down()
    {
        Schema::table('cajas', function (Blueprint $table) {
            $table->string('fecha')->change(); // rollback a texto
        });
    }
};