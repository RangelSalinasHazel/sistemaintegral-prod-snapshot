<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ajustes', function (Blueprint $table) {
            // Agrega la columna para guardar la RUTA del logo en el disco 'public'
            // Si en tu tabla NO existe 'zona_horaria', quita ->after('zona_horaria')
            if (!Schema::hasColumn('ajustes', 'logo')) {
                $table->string('logo')->nullable()->after('zona_horaria');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ajustes', function (Blueprint $table) {
            if (Schema::hasColumn('ajustes', 'logo')) {
                $table->dropColumn('logo');
            }
        });
    }
};
