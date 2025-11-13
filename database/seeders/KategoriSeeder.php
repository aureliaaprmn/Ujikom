<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            ['judul' => 'Berita Sekolah'],
            ['judul' => 'Pengumuman'],
            ['judul' => 'Prestasi'],
            ['judul' => 'Kegiatan'],
            ['judul' => 'Informasi'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
    }
}
