<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PresensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        
        // Hapus data presensi lama agar tidak duplikat
        DB::table('presensi')->delete();

        $karyawans = DB::table('karyawan')->get();
        $presensiData = [];
        
        // Generate presensi untuk 7 hari terakhir
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::now()->subDays($i)->format('Y-m-d');
            
            // Skip hari minggu (opsional, tapi kita skip saja agar realistis)
            if (Carbon::make($tanggal)->isSunday()) {
                continue;
            }

            foreach ($karyawans as $karyawan) {
                // 10% kemungkinan tidak masuk (absen/cuti/sakit)
                if (rand(1, 100) <= 10) {
                    continue;
                }

                // Skenario Masuk: 70% Tepat Waktu, 30% Terlambat
                if (rand(1, 100) <= 70) {
                    $jamMasuk = "07:" . str_pad(rand(10, 59), 2, '0', STR_PAD_LEFT) . ":" . str_pad(rand(0, 59), 2, '0', STR_PAD_LEFT);
                } else {
                    $jamMasuk = "08:" . str_pad(rand(16, 59), 2, '0', STR_PAD_LEFT) . ":" . str_pad(rand(0, 59), 2, '0', STR_PAD_LEFT);
                }

                // Skenario Pulang: 70% Tepat Waktu, 30% Pulang Cepat
                if (rand(1, 100) <= 70) {
                    $jamKeluar = "17:" . str_pad(rand(0, 59), 2, '0', STR_PAD_LEFT) . ":" . str_pad(rand(0, 59), 2, '0', STR_PAD_LEFT);
                } else {
                    $jamKeluar = "16:" . str_pad(rand(0, 49), 2, '0', STR_PAD_LEFT) . ":" . str_pad(rand(0, 59), 2, '0', STR_PAD_LEFT);
                }

                $presensiData[] = [
                    "nik" => $karyawan->nik,
                    "tanggal_presensi" => $tanggal,
                    "jam_masuk" => $jamMasuk,
                    "jam_keluar" => $jamKeluar,
                    "foto_masuk" => "dummy_masuk.png",
                    "foto_keluar" => "dummy_keluar.png",
                    "lokasi_masuk" => "-6.200000, 106.816666",
                    "lokasi_keluar" => "-6.200000, 106.816666",
                    "created_at" => Carbon::now(),
                    "updated_at" => Carbon::now(),
                ];

                // Insert per 500 records
                if (count($presensiData) >= 500) {
                    DB::table('presensi')->insert($presensiData);
                    $presensiData = [];
                }
            }
        }

        // Insert sisa data
        if (count($presensiData) > 0) {
            DB::table('presensi')->insert($presensiData);
        }
    }
}
