<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@seruni-ipc.test',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Mahasiswa Contoh',
            'username' => 'mahasiswa',
            'email' => 'mahasiswa@seruni-ipc.test',
            'role' => 'mahasiswa',
            'nim' => '2024001',
            'semester' => 3,
            'program_studi' => 'Keperawatan',
        ]);

        // 13 komponen PPI (materi ringkas + latihan), lalu instrumen pre/post-test (25 soal pengetahuan + 34 butir ASPS).
        $this->call([ModulSeeder::class, InstrumenSeeder::class, DemoSeeder::class]);
    }
}
