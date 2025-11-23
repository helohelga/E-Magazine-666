<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        Kategori::create(['nama_kategori' => 'Prestasi']);
        Kategori::create(['nama_kategori' => 'Kegiatan']);
        Kategori::create(['nama_kategori' => 'Informasi Sekolah']);
        Kategori::create(['nama_kategori' => 'Hari Nasional']);
        Kategori::create(['nama_kategori' => 'Ekstrakulikuler']);
        
    }
}
