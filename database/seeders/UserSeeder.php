<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Admin
        if (!User::where('username', 'admin')->exists()) {
            User::create([
                'name' => 'Administrator',
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_BCRYPT),
                'role' => 'admin',
            ]);
            $this->command->info("User 'admin' created.");
        }

        // 2. Kasir
        if (!User::where('username', 'kasir')->exists()) {
            User::create([
                'name' => 'Kasir Toko',
                'username' => 'kasir',
                'password' => password_hash('kasir123', PASSWORD_BCRYPT),
                'role' => 'kasir',
            ]);
            $this->command->info("User 'kasir' created.");
        }
    }
}
