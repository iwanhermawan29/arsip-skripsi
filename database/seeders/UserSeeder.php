<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Ambil Role
        $adminRole   = Role::where('name', 'admin')->first();
        $pegawaiRole = Role::where('name', 'pegawai')->first();
        $kepalaRole  = Role::where('name', 'kepala')->first();

        // // Buat user Admin
        // User::create([
        //     'name'     => 'Super Admin',
        //     'email'    => 'admin@arsip.test',
        //     'password' => Hash::make('password123'),
        //     'role_id'  => $adminRole->id,
        // ]);

        // // Buat user Pegawai
        // User::create([
        //     'name'     => 'User Pegawai',
        //     'email'    => 'pegawai@arsip.test',
        //     'password' => Hash::make('password123'),
        //     'role_id'  => $pegawaiRole->id,
        // ]);

        // Buat user Kepala
        // User::create([
        //     'name'     => 'User Kepala',
        //     'email'    => 'kepala@arsip.test',
        //     'password' => Hash::make('password123'),
        //     'role_id'  => $kepalaRole->id,
        // ]);
    }
}
