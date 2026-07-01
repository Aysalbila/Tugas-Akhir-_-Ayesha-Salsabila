<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class DummyKaryawanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create('id_ID');
        $departemenIds = [1, 2, 3];
        $jabatans = ['Staff Administrasi', 'Supervisor', 'Asisten Manajer', 'Teknisi IT', 'Analis Keuangan', 'Koordinator Lapangan', 'Staf HRD', 'Customer Service'];

        $karyawans = [];
        for ($i = 0; $i < 243; $i++) {
            $nik = '2024' . sprintf('%04d', $i + 1);
            
            // Nama dalam bahasa Indonesia
            $nama = $faker->name;
            
            // Email yang rapih dan unik
            $email = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $nama)) . $i . '@perusahaan.com';
            
            $karyawans[] = [
                'nik' => $nik,
                'departemen_id' => $faker->randomElement($departemenIds),
                'nama_lengkap' => $nama,
                'foto' => null,
                'jabatan' => $faker->randomElement($jabatans),
                'telepon' => $faker->phoneNumber,
                'email' => $email,
                'password' => Hash::make('password123'),
                'sisa_cuti_tahunan' => 12,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            
            // Insert per 50 records
            if (count($karyawans) >= 50) {
                DB::table('karyawan')->insert($karyawans);
                $karyawans = [];
            }
        }
        
        // Sisa insert
        if (count($karyawans) > 0) {
            DB::table('karyawan')->insert($karyawans);
        }
    }
}
