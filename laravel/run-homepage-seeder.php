<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Run the HomepageSeeder
$seeder = new HomepageSeeder();
$seeder->run();

echo "HomepageSeeder executed successfully!\n";
