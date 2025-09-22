<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            if (!Schema::hasColumn('ventas', 'mp_preference_id')) {
                $table->string('mp_preference_id', 60)->nullable()->index();
            }
            if (!Schema::hasColumn('ventas', 'mp_payment_id')) {
                $table->string('mp_payment_id', 60)->nullable()->index();
            }
            if (!Schema::hasColumn('ventas', 'mp_status_detail')) {
                $table->string('mp_status_detail', 60)->nullable();
            }
            if (!Schema::hasColumn('ventas', 'mp_paid_at')) {
                $table->timestamp('mp_paid_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            if (Schema::hasColumn('ventas', 'mp_preference_id')) {
                $table->dropColumn('mp_preference_id');
            }
            if (Schema::hasColumn('ventas', 'mp_payment_id')) {
                $table->dropColumn('mp_payment_id');
            }
            if (Schema::hasColumn('ventas', 'mp_status_detail')) {
                $table->dropColumn('mp_status_detail');
            }
            if (Schema::hasColumn('ventas', 'mp_paid_at')) {
                $table->dropColumn('mp_paid_at');
            }
        });
    }
};
