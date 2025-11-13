<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $kategoris = Kategori::all();

        $posts = [
            [
                'judul' => 'Selamat Datang di Website Sekolah Kami',
                'kategori_id' => $kategoris->where('judul', 'Pengumuman')->first()->id ?? 1,
                'isi' => 'Kami dengan bangga mempersembahkan website resmi sekolah kami. Website ini dibuat untuk memberikan informasi terkini tentang kegiatan sekolah, prestasi siswa, dan berbagai pengumuman penting lainnya.',
                'petugas_id' => $admin->id,
                'status' => 'published',
            ],
            [
                'judul' => 'Prestasi Siswa dalam Olimpiade Matematika',
                'kategori_id' => $kategoris->where('judul', 'Prestasi')->first()->id ?? 1,
                'isi' => 'Siswa-siswi kami berhasil meraih medali emas dalam Olimpiade Matematika tingkat provinsi. Ini merupakan prestasi yang membanggakan dan hasil dari kerja keras para siswa dan guru pembimbing.',
                'petugas_id' => $admin->id,
                'status' => 'published',
            ],
            [
                'judul' => 'Kegiatan Bakti Sosial di Panti Asuhan',
                'kategori_id' => $kategoris->where('judul', 'Kegiatan')->first()->id ?? 1,
                'isi' => 'Sekolah kami mengadakan kegiatan bakti sosial ke panti asuhan. Siswa-siswi dengan antusias memberikan bantuan dan berbagi kebahagiaan dengan anak-anak panti asuhan.',
                'petugas_id' => $admin->id,
                'status' => 'published',
            ],
            [
                'judul' => 'Pendaftaran Siswa Baru Tahun Ajaran 2025/2026',
                'kategori_id' => $kategoris->where('judul', 'Informasi')->first()->id ?? 1,
                'isi' => 'Pendaftaran siswa baru untuk tahun ajaran 2025/2026 akan segera dibuka. Informasi lengkap mengenai persyaratan dan jadwal pendaftaran akan diumumkan lebih lanjut.',
                'petugas_id' => $admin->id,
                'status' => 'published',
            ],
        ];

        foreach ($posts as $post) {
            Post::create($post);
        }
    }
}
