<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Akun Pengujian User
        |--------------------------------------------------------------------------
        |
        | Akun ini digunakan untuk kebutuhan pengujian.
        | firstOrCreate mencegah akun dibuat berulang kali.
        |
        */

        User::firstOrCreate(
            [
                'email' => 'test@example.com',
            ],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Akun Human Resource
        |--------------------------------------------------------------------------
        |
        | Membuat akun HR secara otomatis melalui Seeder.
        | HR tidak perlu melakukan registrasi secara manual.
        |
        */

        $this->call([
            HumanResourceSeeder::class,
            AdminSeeder::class,
        ]);
    }
}
