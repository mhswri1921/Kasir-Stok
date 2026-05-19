<?php

namespace App\Imports;

use App\Models\Produk;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProdukImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Debug: log dulu biar kelihatan isinya
        \Log::info('Row data:', $row);

        return new Produk([
            'nama_produk' => $row['nama_produk'],
            'harga' => (int) $row['harga'],
            'stok' => (int) $row['stok'],
            'kategori_id' => (int) $row['kategori_id'],
        ]);
    }
}