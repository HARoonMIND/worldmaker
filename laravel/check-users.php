<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// First, let's see what users exist
$users = DB::table('users')->get();
echo "Existing users:\n";
foreach ($users as $user) {
    echo "ID: {$user->id}, Email: {$user->email}, Name: {$user->name}\n";
}

// Reset password for user ID 1 (usually the first admin user)
DB::table('users')
    ->where('id', 1)
    ->update(['password' => Hash::make('password')]);

echo "\nPassword reset for user ID 1!";
echo "\nYou can now login with:\n";
echo "Username/Email: (check above list)\n";
echo "Password: password\n";
