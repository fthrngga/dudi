<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JenisKerjaSama;

class JenisKerjasamaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Praktik Kerja Lapangan (PKL)', 'deskripsi' => 'Program magang/praktik siswa di industri', 'status' => 'aktif'],
            ['nama' => 'Perekrutan Lulusan', 'deskripsi' => 'Rekrutmen tenaga kerja oleh mitra DUDI', 'status' => 'aktif'],
            ['nama' => 'Guru Tamu', 'deskripsi' => 'Instruktur dari industri mengajar di sekolah', 'status' => 'aktif'],
            ['nama' => 'Sinkronisasi Kurikulum', 'deskripsi' => 'Penyelarasan kurikulum dengan kebutuhan industri', 'status' => 'aktif'],
            ['nama' => 'Uji Kompetensi', 'deskripsi' => 'Sertifikasi dan uji kompetensi siswa', 'status' => 'aktif'],
        ];

        foreach ($data as $item) {
            JenisKerjaSama::create($item);
        }
    }
}
