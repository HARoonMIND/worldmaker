<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

$email = 'im.haroonmind@gmail.com';
$newPassword = 'Supplier123';

$user = \App\User::where('email', $email)->first();

if ($user) {
    $user->password = \Illuminate\Support\Facades\Hash::make($newPassword);
    $user->save();
    echo "Password updated successfully for user: " . $email . "\n";
    echo "New password: " . $newPassword . "\n";
} else {
    echo "User not found: " . $email . "\n";
}
