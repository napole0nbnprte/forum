<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Cuma buat 1 user admin saja
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@forum.com',
            'username' => 'admin',
            'location' => 'Jakarta Pusat',
            'password' => Hash::make('123456'),
            'bio' => 'Admin utama forum'
        ]);
        
        echo "User admin created successfully!\n";
        echo "Email: admin@forum.com\n";
        echo "Username: admin\n";
        echo "Password: 123456\n";
    }
}