<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
    $password = env('ADMIN_PASSWORD');

    if (empty($password)) {
        throw new \RuntimeException('ADMIN_PASSWORD wajib diisi, tidak ada nilai bawaan.');
    }

    User::firstOrCreate(
        ['email' => 'admin@example.com'],
        ['name' => 'Admin', 'password' => Hash::make($password)]
    );
    }
}
