<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Insert Cabang
        DB::table('cabang')->insert([
            ['id' => 1, 'nama_cabang' => 'Cabang Batam', 'status' => 'aktif'],
            ['id' => 2, 'nama_cabang' => 'Cabang Tanjung Pinang', 'status' => 'aktif'],
        ]);

        // Insert Ranting
        DB::table('ranting')->insert([
            ['id' => 1, 'cabang_id' => 1, 'nama_ranting' => 'Ranting Batu Aji', 'status' => 'aktif'],
            ['id' => 2, 'cabang_id' => 1, 'nama_ranting' => 'Ranting Nagoya', 'status' => 'aktif'],
        ]);

        // Insert Users
        DB::table('users')->insert([
            [
                'name' => 'Super Admin',
                'email' => 'admin@smartmu.com',
                'password' => Hash::make('password123'),
                'role' => 'superadmin',
            ],
            [
                'name' => 'Pengurus Cabang',
                'email' => 'cabang@smartmu.com',
                'password' => Hash::make('password123'),
                'role' => 'cabang',
                'cabang_id' => 1,
            ],
        ]);
    }
}