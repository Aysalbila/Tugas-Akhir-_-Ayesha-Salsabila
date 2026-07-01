<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use App\Models\LokasiKantor;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
        ]);

        LokasiKantor::create([
            'kota' => 'Jakarta',
            'alamat' => 'Jl. Jayakarta, Jakarta',
            'latitude' => -6.1719536,
            'longitude' => 106.8334012,
            'radius' => 150,
            'is_used' => true,
        ]);

        $this->call([
            DepartemenSeeder::class,
            KaryawanSeeder::class,
            PresensiSeeder::class,
            PengajuanPresensiSeeder::class,
        ]);
    }
}
