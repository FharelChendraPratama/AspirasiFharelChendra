<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
           'Ruang Kelas',
            'Toilet',
            'Listrik',
            'LAB/BENGKEL',
            'PUSTAKA',
        ];

        foreach ($data as $kategori) {
            Kategori::create([
                'keterangan' => $kategori,
            ]);
        }
    }
}
