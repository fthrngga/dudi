<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::factory()->create([
            'name' => 'Admin DUDI',
            'email' => 'admin.dudi@gmail.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        \App\Models\User::factory()->create([
            'name' => 'User Perusahaan',
            'email' => 'user.dudi@gmail.com',
            'password' => bcrypt('user123'),
            'role' => 'perusahaan',
        ]);

        $this->call(JenisKerjasamaSeeder::class);
        $this->call(KategoriKerjasamaSeeder::class);
        $this->call(SettingSeeder::class);
    }
}
