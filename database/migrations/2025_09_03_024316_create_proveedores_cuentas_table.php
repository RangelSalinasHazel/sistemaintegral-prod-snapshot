<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('proveedores_cuentas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_empresa');
            $table->string('rfc', 13)->unique();
            $table->string('email')->unique();
            $table->string('telefono')->nullable();
            $table->string('password');
            $table->enum('estatus', ['pendiente','aprobado','rechazado'])->default('pendiente');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proveedores_cuentas');
    }
};
