<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KaryawanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $karyawans = [
            [
                'nik' => '12345',
                'departemen_id' => 1,
                'nama_lengkap' => 'Ahmad Tohir',
                'foto' => null,
                'jabatan' => 'IT Support',
                'telepon' => '081234567890',
                'email' => 'ahmadtohir@gmail.com',
                'password' => Hash::make('password'),
            ],
            [
                'nik' => '12346',
                'departemen_id' => 2,
                'nama_lengkap' => 'Wati Setyowati',
                'foto' => null,
                'jabatan' => 'Staff Marketing',
                'telepon' => '081234567891',
                'email' => 'wati@gmail.com',
                'password' => Hash::make('password'),
            ],
            [
                'nik' => '12347',
                'departemen_id' => 3,
                'nama_lengkap' => 'Mawar Lestari',
                'foto' => null,
                'jabatan' => 'Staff HRD',
                'telepon' => '081234567892',
                'email' => 'mawar@gmail.com',
                'password' => Hash::make('password'),
            ],
            [
                'nik' => '12348',
                'departemen_id' => 1,
                'nama_lengkap' => 'Budi Santoso',
                'foto' => null,
                'jabatan' => 'Web Developer',
                'telepon' => '081234567893',
                'email' => 'budi@gmail.com',
                'password' => Hash::make('password'),
            ],
            [
                'nik' => '12349',
                'departemen_id' => 2,
                'nama_lengkap' => 'Siti Aminah',
                'foto' => null,
                'jabatan' => 'Content Writer',
                'telepon' => '081234567894',
                'email' => 'siti@gmail.com',
                'password' => Hash::make('password'),
            ],
            [
                'nik' => '12350',
                'departemen_id' => 3,
                'nama_lengkap' => 'Eko Prasetyo',
                'foto' => null,
                'jabatan' => 'HR Operations',
                'telepon' => '081234567895',
                'email' => 'eko@gmail.com',
                'password' => Hash::make('password'),
            ],
            [
                'nik' => '12351',
                'departemen_id' => 1,
                'nama_lengkap' => 'Dewi Sartika',
                'foto' => null,
                'jabatan' => 'System Analyst',
                'telepon' => '081234567896',
                'email' => 'dewi@gmail.com',
                'password' => Hash::make('password'),
            ],
            [
                'nik' => '12352',
                'departemen_id' => 2,
                'nama_lengkap' => 'Agus Harimurti',
                'foto' => null,
                'jabatan' => 'SEO Specialist',
                'telepon' => '081234567897',
                'email' => 'agus@gmail.com',
                'password' => Hash::make('password'),
            ],
            [
                'nik' => '12353',
                'departemen_id' => 3,
                'nama_lengkap' => 'Rian Hidayat',
                'foto' => null,
                'jabatan' => 'Recruiter',
                'telepon' => '081234567898',
                'email' => 'rian@gmail.com',
                'password' => Hash::make('password'),
            ],
            [
                'nik' => '12354',
                'departemen_id' => 1,
                'nama_lengkap' => 'Sri Wahyuni',
                'foto' => null,
                'jabatan' => 'UI/UX Designer',
                'telepon' => '081234567899',
                'email' => 'sri@gmail.com',
                'password' => Hash::make('password'),
            ],
            [
                'nik' => '12355',
                'departemen_id' => 2,
                'nama_lengkap' => 'Bambang Pamungkas',
                'foto' => null,
                'jabatan' => 'Social Media Manager',
                'telepon' => '081234567800',
                'email' => 'bambang@gmail.com',
                'password' => Hash::make('password'),
            ],
            [
                'nik' => '12356',
                'departemen_id' => 3,
                'nama_lengkap' => 'Joko Widodo',
                'foto' => null,
                'jabatan' => 'HR Manager',
                'telepon' => '081234567801',
                'email' => 'joko@gmail.com',
                'password' => Hash::make('password'),
            ],
            [
                'nik' => '12357',
                'departemen_id' => 1,
                'nama_lengkap' => 'Hendra Setiawan',
                'foto' => null,
                'jabatan' => 'Network Engineer',
                'telepon' => '081234567802',
                'email' => 'hendra@gmail.com',
                'password' => Hash::make('password'),
            ],
            [
                'nik' => '12358',
                'departemen_id' => 2,
                'nama_lengkap' => 'Megawati',
                'foto' => null,
                'jabatan' => 'Public Relations',
                'telepon' => '081234567803',
                'email' => 'megawati@gmail.com',
                'password' => Hash::make('password'),
            ],
            [
                'nik' => '12359',
                'departemen_id' => 3,
                'nama_lengkap' => 'Ucup Surucup',
                'foto' => null,
                'jabatan' => 'Staff Training',
                'telepon' => '081234567804',
                'email' => 'ucup@gmail.com',
                'password' => Hash::make('password'),
            ],
        ];

        foreach ($karyawans as $karyawan) {
            Karyawan::create($karyawan);
        }
    }
}
