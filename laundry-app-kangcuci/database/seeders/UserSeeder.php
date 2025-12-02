<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Admin Utama
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@laundry.com',
            'phone' => '081234567890',
            'address' => 'Jl. Admin No. 1, Jakarta Pusat',
            'password' => Hash::make('password'), // password: password
            'role' => 'admin',
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        // 2. Akun Client Dummy
        User::create([
            'name' => 'Client Satu',
            'email' => 'client@laundry.com',
            'phone' => '081298765432',
            'address' => 'Jl. Client No. 5, Bogor',
            'password' => Hash::make('password'), // password: password
            'role' => 'client',
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        // 3. Akun Client Tambahan
        User::create([
            'name' => 'Client Dua',
            'email' => 'client2@laundry.com',
            'phone' => '081300001111',
            'address' => 'Perumahan Indah Blok C1, Depok',
            'password' => Hash::make('password'), // password: password
            'role' => 'client',
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        // 4. Buat beberapa client tambahan menggunakan Factory (opsional)
        // User::factory()->count(10)->create(['role' => 'client']);
    }
}
