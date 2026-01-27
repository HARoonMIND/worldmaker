<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

DB::table('users')
    ->where('id', 2)
    ->update(['password' => Hash::make('password')]);

echo "Password reset successfully!2";

echo password_hash('password', PASSWORD_BCRYPT);