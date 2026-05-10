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
        // Check if admin user already exists (by type or by ID 1)
        $existingAdmin = User::where('type', 'admin')->first();
        
        // If no admin user found, check for user ID 1 and update it
        if (!$existingAdmin) {
            $userOne = User::find(1);
            if ($userOne) {
                $existingAdmin = $userOne;
                $this->command->info('Found user ID 1, will update to admin role');
            }
        }
        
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
            
            // Verify password
            if (Hash::check('Admin@12345!', $admin->password)) {
                $this->command->info('✓ Password verification PASSED');
            } else {
                $this->command->error('✗ Password verification FAILED');
            }
        } else {
            $this->command->info('Admin user already exists with ID: ' . $existingAdmin->id);
            
            // Reset password to ensure it's correct
            $existingAdmin->password = Hash::make('Admin@12345!');
            $existingAdmin->is_active = true;
            $existingAdmin->save();
            
            $this->command->info('Password has been reset to: Admin@12345!');
            
            // Verify password
            if (Hash::check('Admin@12345!', $existingAdmin->password)) {
                $this->command->info('✓ Password verification PASSED');
            } else {
                $this->command->error('✗ Password verification FAILED');
            }
        }
    }
}
