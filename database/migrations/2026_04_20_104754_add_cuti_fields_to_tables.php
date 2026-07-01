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
        Schema::table('karyawan', function (Blueprint $table) {
            $table->integer('sisa_cuti_tahunan')->default(12)->after('jabatan');
        });

        Schema::table('pengajuan_presensi', function (Blueprint $table) {
            $table->string('jenis_cuti')->nullable()->after('tanggal_selesai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('karyawan', function (Blueprint $table) {
            $table->dropColumn('sisa_cuti_tahunan');
        });

        Schema::table('pengajuan_presensi', function (Blueprint $table) {
            $table->dropColumn('jenis_cuti');
        });
    }
};
