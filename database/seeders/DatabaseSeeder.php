<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Buat akun admin jika belum ada
        if (!User::where('email', 'cacamfurniture@gmail.com')->exists()) {
            User::create([
                'name'     => 'Admin',
                'email'    => 'cacamfurniture@gmail.com',
                'password' => Hash::make('Americanolecy77'),
            ]);
        }
    }
}
