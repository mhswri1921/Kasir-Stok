<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            Produk::create([
                'nama_produk' => 'Produk ' . $i,
                'harga' => rand(5000, 50000),
                'stok' => rand(1, 100),
                'kategori_id' => rand(1, 2),
            ]);
        }
    }
}