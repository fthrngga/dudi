<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['key' => 'nama_sekolah', 'value' => 'SMK Muhammadiyah 2 Pekanbaru'],
            ['key' => 'alamat_sekolah', 'value' => 'Jalan KH. Ahmad Dahlan No. 10, Pekanbaru, Riau 28156'],
            ['key' => 'telepon_sekolah', 'value' => '(0761) 12345'],
            ['key' => 'email_sekolah', 'value' => 'smkmuh2pbu@sch.id'],
            ['key' => 'website_sekolah', 'value' => 'www.smkmuh2pbu.sch.id'],
            ['key' => 'kota_sekolah', 'value' => 'Pekanbaru'],
            ['key' => 'provinsi_sekolah', 'value' => 'Riau'],
            ['key' => 'logo_sekolah', 'value' => null],
            ['key' => 'pimpinan_nama', 'value' => 'Drs. H. Muhammad Syafii, M.Pd.'],
            ['key' => 'pimpinan_nip', 'value' => '19651231 199003 1 015'],
            ['key' => 'pimpinan_jabatan', 'value' => 'Kepala Sekolah'],
        ];

        foreach ($defaults as $item) {
            Setting::updateOrCreate(
                ['key' => $item['key']],
                ['value' => $item['value']]
            );
        }
    }
}
