<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('settings')->updateOrInsert([
            'id' => 1
        ], [
            'brand_name' => 'TUGAS MAHASISWA',
            'short_des' => 'Toko Modern',
            'description' => 'Toko modern terbaik untuk kebutuhan Anda.',
            'photo' => '',
            'address' => 'Jl. Contoh No.1',
            'phone' => '08123456789',
            'email' => 'info@lshop.com',
            'brand_logo' => '',
            'socmed_facebook' => '',
            'socmed_instagram' => '',
            'socmed_wa' => '',
            'theme' => json_encode(['color' => 'default']),
        ]);
    }
}
