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
        Schema::table('lokasi_kantor', function (Blueprint $table) {
            $table->integer('toleransi_masuk')->default(0)->after('jam_pulang');
            $table->integer('toleransi_pulang')->default(0)->after('toleransi_masuk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lokasi_kantor', function (Blueprint $table) {
            $table->dropColumn('toleransi_masuk');
            $table->dropColumn('toleransi_pulang');
        });
    }
};
