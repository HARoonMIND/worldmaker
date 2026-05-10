<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

// Find the existing admin user with ID 1
$admin = \App\Models\User::find(1);

if (!$admin) {
    echo "No user found with ID 1. Creating new admin user...\n";
    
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
    echo "Found existing user with ID: " . $admin->id . "\n";
    echo "Current name: " . $admin->name . "\n";
    echo "Current username: " . $admin->username . "\n";
    echo "Current email: " . $admin->email . "\n";
    echo "Current type: " . $admin->type . "\n";
    echo "Current is_active: " . ($admin->is_active ? 'true' : 'false') . "\n";
    
    // Update the existing user to be admin
    $admin->name = 'admin';
    $admin->username = 'admin';
    $admin->email = 'admin@worldmakers.in';
    $admin->password = \Illuminate\Support\Facades\Hash::make('Admin@12345!');
    $admin->type = 'admin';
    $admin->is_active = true;
    $admin->save();
    
    echo "\n✓ Updated user ID 1 with admin credentials\n";
    echo "✓ Password reset to: Admin@12345!\n";
    echo "✓ User type set to: admin\n";
    echo "✓ User activated\n";
}

// Test password verification
echo "\nTesting password verification...\n";
if (\Illuminate\Support\Facades\Hash::check('Admin@12345!', $admin->password)) {
    echo "✓ Password verification PASSED\n";
} else {
    echo "✗ Password verification FAILED\n";
}

echo "\nUpdated Login credentials:\n";
echo "Employee Code/Username: admin\n";
echo "Password: Admin@12345!\n";
echo "\nUse 'admin' as the Employee Code/Username in the login form.\n";
