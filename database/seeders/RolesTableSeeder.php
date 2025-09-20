<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            ['name' => 'admin', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'pegawai', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'kepala_bagian', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
