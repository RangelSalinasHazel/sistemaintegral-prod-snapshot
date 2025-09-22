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
        $table->unsignedBigInteger('id_proveedor')->nullable()->after('id_cliente');
        $table->unsignedBigInteger('id_vendedor')->nullable()->after('id_proveedor');
    });
}

public function down()
{
    Schema::table('cajas', function (Blueprint $table) {
        $table->dropColumn(['id_proveedor', 'id_vendedor']);
    });
}

};
