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

        $this->call([PpiSeeder::class, PreTestSeeder::class, PostTestSeeder::class, PracticeSeeder::class, ReferenceSeeder::class, DemoSeeder::class]);
    }
}
