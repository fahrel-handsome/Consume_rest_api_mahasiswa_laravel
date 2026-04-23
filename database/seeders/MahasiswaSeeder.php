<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        // DATA DIRI SENDIRI
        DB::table('mahasiswa')->insert([
            'nim' => '24091397024',
            'nama' => 'Fahrel Ilham Jaya Kusuma',
            'jenis_kelamin' => 'L',
            'alamat' => 'Graha Family',
            'tanggal_lahir' => '2006-07-24',
            'program_studi' => 'Manajemen Informatika',
            'angkatan' => '2024',
            'email' => 'fahrelganteng@gmail.com',
            'status' => 'Aktif',
            'agama' => 'Islam',
            'hobi' => 'Belajar',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // DATA DUMMY (FAKER)
        $faker = Faker::create('id_ID');

        for ($i = 1; $i <= 20; $i++) {
            DB::table('mahasiswa')->insert([
                'nim' => $faker->unique()->numerify('22######'),
                'nama' => $faker->name,
                'jenis_kelamin' => $faker->randomElement(['L', 'P']),
                'alamat' => $faker->address,
                'tanggal_lahir' => $faker->date(),
                'program_studi' => 'Manajemen Informatika',
                'angkatan' => $faker->year,
                'email' => $faker->unique()->safeEmail,
                'status' => $faker->randomElement(['Aktif', 'Cuti', 'Lulus', 'Drop Out']),
                'agama' => $faker->randomElement([
                    'Islam', 'Kristen Protestan', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'
                ]),
                'hobi' => $faker->word,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}