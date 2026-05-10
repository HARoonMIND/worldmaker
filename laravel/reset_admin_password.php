<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

// Find admin user
$admin = \App\Models\User::where('username', 'admin')->orWhere('email', 'admin@worldmakers.in')->first();

if (!$admin) {
    echo "Admin user not found. Creating new admin user...\n";
    
    // Create admin user
    $admin = new \App\Models\User();
    $admin->name = 'admin';
    $admin->username = 'admin';
    $admin->email = 'admin@worldmakers.in';
    $admin->password = \Illuminate\Support\Facades\Hash::make('Admin@12345!');
    $admin->type = 'admin';
    $admin->is_active = true;
    $admin->save();
    
    echo "Admin user created with ID: " . $admin->id . "\n";
} else {
    echo "Admin user found with ID: " . $admin->id . "\n";
    echo "Current username: " . $admin->username . "\n";
    echo "Current email: " . $admin->email . "\n";
    echo "Current type: " . $admin->type . "\n";
    echo "Current is_active: " . ($admin->is_active ? 'true' : 'false') . "\n";
    
    // Reset password
    $admin->password = \Illuminate\Support\Facades\Hash::make('Admin@12345!');
    $admin->is_active = true;
    $admin->save();
    
    echo "Password has been reset to: Admin@12345!\n";
}

// Test password verification
echo "\nTesting password verification...\n";
if (\Illuminate\Support\Facades\Hash::check('Admin@12345!', $admin->password)) {
    echo "✓ Password verification PASSED\n";
} else {
    echo "✗ Password verification FAILED\n";
}

echo "\nLogin credentials:\n";
echo "Username: admin\n";
echo "Password: Admin@12345!\n";
echo "\nUse 'admin' as the Employee Code/Username in the login form.\n";
