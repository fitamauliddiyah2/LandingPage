<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ekstrakurikuler;
use App\Models\Fasilitas;
use App\Models\Galeri;
use App\Models\Kontak;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        // Ekstrakurikuler
        if (Ekstrakurikuler::count() === 0) {
            Ekstrakurikuler::create([
                'nama' => 'Pramuka',
                'pembina' => 'Ratih Mustika Rini, S.Pd',
                'deskripsi' => 'Kegiatan kepramukaan untuk melatih kemandirian dan kedisiplinan.',
            ]);
            Ekstrakurikuler::create([
                'nama' => 'Voli',
                'pembina' => 'Eko Sulistyanto, S.Or',
                'deskripsi' => 'Ekstrakurikuler olahraga bola voli.',
            ]);
            Ekstrakurikuler::create([
                'nama' => 'Rebana',
                'pembina' => 'Muhammad Rohim, S.Pd.I, M.Pd',
                'deskripsi' => 'Seni musik keagamaan dan seni suara.',
            ]);
            Ekstrakurikuler::create([
                'nama' => 'Tari',
                'pembina' => 'Tri Jumiati, S.Pd',
                'deskripsi' => 'Seni tari tradisional dan modern.',
            ]);
        }

        // Fasilitas
        if (Fasilitas::count() === 0) {
            Fasilitas::create(['nama' => 'Perpustakaan', 'deskripsi' => 'Ruang perpustakaan lengkap dengan koleksi buku pelajaran dan bacaan.']);
            Fasilitas::create(['nama' => 'Laboratorium', 'deskripsi' => 'Laboratorium IPA dan Komputer.']);
            Fasilitas::create(['nama' => 'Mushola', 'deskripsi' => 'Sarana beribadah bagi guru dan peserta didik.']);
            Fasilitas::create(['nama' => 'Lapangan', 'deskripsi' => 'Lapangan olahraga serbaguna.']);
            Fasilitas::create(['nama' => 'Ruang Kelas', 'deskripsi' => 'Ruang kelas yang nyaman dan kondusif.']);
            Fasilitas::create(['nama' => 'UKS', 'deskripsi' => 'Unit Kesehatan Sekolah untuk pertolongan pertama.']);
        }

        // Galeri
        if (Galeri::count() === 0) {
            Galeri::create(['judul' => 'Kebersamaan Guru dan Peserta Didik', 'is_wide' => true]);
            Galeri::create(['judul' => 'Foto Bersama Dewan Guru', 'is_wide' => false]);
            Galeri::create(['judul' => 'Upacara Bendera', 'is_wide' => false]);
            Galeri::create(['judul' => 'Dekorasi Kelas', 'is_wide' => false]);
            Galeri::create(['judul' => 'Laga Pramuka', 'is_wide' => true]);
            Galeri::create(['judul' => 'Kegiatan Pembelajaran', 'is_wide' => false]);
            Galeri::create(['judul' => 'Upacara Hari Pramuka', 'is_wide' => true]);
            Galeri::create(['judul' => 'Wali Murid', 'is_wide' => true]);
        }

        // Kontak
        if (Kontak::count() === 0) {
            Kontak::create([
                'telepon' => '0811-2767-122',
                'email' => 'smpn2batealit@yahoo.co.id',
                'alamat' => "Jl. Setro Gondo Lumayu RT.12/03\nBatealit 59461, Jepara",
                'map_url' => 'https://www.google.com/maps?q=SMP+Negeri+2+Batealit&output=embed',
            ]);
        }
    }
}
