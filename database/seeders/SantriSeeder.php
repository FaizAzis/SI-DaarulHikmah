<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class SantriSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID'); // Menggunakan locale Indonesia

        // Daftar kota untuk tempat lahir yang realistis
        $kota = ['Bogor', 'Jakarta', 'Bandung', 'Bekasi', 'Tangerang', 'Depok', 'Sukabumi'];

        for ($i = 1; $i <= 50; $i++) {
            $gender = $faker->randomElement(['L', 'P']);

            // Nama berdasarkan gender agar lebih realistis
            $nama = ($gender == 'L') ? $faker->name('male') : $faker->name('female');

            DB::table('santris')->insert([
                'namaLengkap'   => $nama,
                'kelas'         => $faker->randomElement(['7A', '7B', '8A', '8B', '9A', '9B']),
                'angkatan'      => $faker->randomElement(['2022', '2023', '2024']),
                'nis'           => $faker->unique()->numerify('2024####'), // Format NIS contoh: 20240001
                'jenisKelamin'  => $gender,
                'tempatLahir'   => $faker->randomElement($kota),
                'tanggalLahir'  => $faker->date('Y-m-d', '2012-12-31'), // Maksimal kelahiran 2012
                'statusSantri'  => $faker->randomElement(['aktif', 'aktif', 'aktif', 'tidak aktif']), // Lebih condong ke aktif
                'alamat'        => $faker->address(['bogor', 'jakarta', 'bandung', 'bekasi', 'tangerang', 'depok', 'sukabumi']),
                'tahunMasuk'    => $faker->randomElement(['2022', '2023', '2024']),
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        }
    }
}
