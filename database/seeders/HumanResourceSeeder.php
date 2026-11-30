<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class HumanResourceSeeder extends Seeder
{
    /**
     * Seed the Human Resource account.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Human Resource Account
        |--------------------------------------------------------------------------
        |
        | Akun HR dibuat secara otomatis.
        | Jika email sudah terdaftar, akun tidak dibuat ulang.
        |
        */

        User::firstOrCreate(
            [
                'email' => 'humanresource1@gmail.com',
            ],
            [
                'name' => 'Human Resource',
                'password' => Hash::make(
                    config('services.hr_seeder.password')
                ),
                'role' => 'hr',
            ]
        );
    }
}
