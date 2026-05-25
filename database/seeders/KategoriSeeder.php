<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        Kategori::firstOrCreate(['nama_kategori' => 'Jus']);
        Kategori::firstOrCreate(['nama_kategori' => 'Minuman Panas']);
        Kategori::firstOrCreate(['nama_kategori' => 'Minuman Dingin']);
    }
}
