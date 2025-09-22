<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('cajas', function (Blueprint $table) {
            $table->decimal('saldo_inicial', 12, 2)->change();
            $table->decimal('ingresos', 12, 2)->default(0)->change();
            $table->decimal('egresos', 12, 2)->default(0)->change();
        });
    }
    
    public function down()
    {
        Schema::table('cajas', function (Blueprint $table) {
            $table->text('saldo_inicial')->change();
            $table->text('ingresos')->change();
            $table->text('egresos')->change();
        });
    }
};
