<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('siswas')->insert([
            [
                'name'       => 'Ahmad Fauzan',
                'nisn'       => '0061234567',
                'password'   => Hash::make('0061234567'),
                'kelas'      => 'X',
                'jurusan'    => 'RPL',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Siti Aisyah',
                'nisn'       => '0061234568',
                'password'   => Hash::make('0061234568'),
                'kelas'      => 'XI',
                'jurusan'    => 'TKJ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Budi Santoso',
                'nisn'       => '0061234569',
                'password'   => Hash::make('0061234569'),
                'kelas'      => 'XII',
                'jurusan'    => 'MM',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
