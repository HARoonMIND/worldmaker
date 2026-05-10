<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if admin user already exists
        $existingAdmin = User::where('type', 'admin')->first();
        
        if (!$existingAdmin) {
            // Create admin user
            $admin = User::create([
                'name' => 'admin',
                'username' => 'admin',
                'email' => 'admin@worldmakers.in',
                'password' => Hash::make('Admin@12345!'),
                'type' => 'admin',
                'is_active' => true,
            ]);

            $this->command->info('Admin user created successfully!');
            $this->command->info('Username: admin');
            $this->command->info('Password: Admin@12345!');
            $this->command->info('Email: admin@worldmakers.in');
            $this->command->info('User ID: ' . $admin->id);
        } else {
            $this->command->info('Admin user already exists with ID: ' . $existingAdmin->id);
        }
    }
}
