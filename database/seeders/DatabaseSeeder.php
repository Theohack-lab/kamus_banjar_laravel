<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(WordSeeder::class);

        // Akun contoh untuk mencoba aplikasi
        User::firstOrCreate(
            ['email' => 'aulia@example.com'],
            [
                'name' => 'Aulia Putri',
                'phone' => '081234567890',
                'password' => 'password',
            ]
        );
    }
}
