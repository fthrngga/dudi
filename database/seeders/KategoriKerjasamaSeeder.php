<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriKerjasama;

class KategoriKerjasamaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'PKL', 'deskripsi' => 'Praktik Kerja Lapangan di industri mitra'],
            ['nama' => 'Sinkronisasi Kurikulum', 'deskripsi' => 'Penyelarasan kurikulum sekolah dengan kebutuhan industri'],
            ['nama' => 'Guru Tamu', 'deskripsi' => 'Pembelajaran oleh praktisi dari industri'],
            ['nama' => 'Uji Kompetensi', 'deskripsi' => 'Asesmen dan sertifikasi kompetensi siswa'],
            ['nama' => 'Perekrutan', 'deskripsi' => 'Rekrutmen lulusan oleh mitra DUDI'],
        ];

        foreach ($data as $item) {
            KategoriKerjasama::create($item);
        }
    }
}
