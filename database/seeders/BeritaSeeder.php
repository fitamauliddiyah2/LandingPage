<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Berita;
use Illuminate\Support\Str;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'judul' => 'Sejarah SMPN 02 Batealit',
                'gambar' => 'default-news.jpg',
                'isi' => 'SMPN 02 Batealit merupakan salah satu sekolah menengah pertama yang berada di Kecamatan Batealit, Kabupaten Jepara. Sekolah ini terus berkembang dalam bidang pendidikan, kedisiplinan, dan prestasi peserta didik.',
                'tanggal' => '2026-02-25',
            ],
            [
                'judul' => 'Visi, Misi & Moto',
                'gambar' => 'default-news.jpg',
                'isi' => 'Visi SMPN 02 Batealit adalah mewujudkan peserta didik yang berprestasi, berkarakter, dan berwawasan lingkungan.',
                'tanggal' => '2026-02-23',
            ],
            [
                'judul' => 'Kegiatan Sekolah SMPN 02 Batealit',
                'gambar' => 'default-news.jpg',
                'isi' => 'SMPN 02 Batealit rutin melaksanakan kegiatan sekolah seperti upacara, ekstrakurikuler, literasi, dan kegiatan pembinaan karakter.',
                'tanggal' => '2026-02-16',
            ],
            [
                'judul' => 'Prestasi SMPN 02 Batealit',
                'gambar' => 'default-news.jpg',
                'isi' => 'SMPN 02 Batealit terus mendorong siswa untuk berprestasi dalam bidang akademik maupun non-akademik.',
                'tanggal' => '2026-01-02',
            ],
        ];

        foreach ($data as $item) {
            Berita::create([
                'judul' => $item['judul'],
                'slug' => Str::slug($item['judul']),
                'gambar' => $item['gambar'],
                'isi' => $item['isi'],
                'tanggal' => $item['tanggal'],
            ]);
        }
    }
}