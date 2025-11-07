<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kelas')->insert([
            ['nama_kelas' => 'IF-A', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kelas' => 'IF-B', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kelas' => 'IF-C', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kelas' => 'SI-A', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kelas' => 'SI-B', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kelas' => 'TI-A', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}