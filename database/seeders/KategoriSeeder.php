<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        Kategori::create([
            'nama_kategori' => 'Makanan'
        ]);

        Kategori::create([
            'nama_kategori' => 'Minuman'
        ]);
    }
}