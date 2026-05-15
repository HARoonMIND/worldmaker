<?php

/**
 * Email Test Script for WorldMakers.in
 * 
 * This script tests the email functionality directly.
 * 
 * Usage:
 *   php test_email.php welcome [email@example.com]
 *   php test_email.php subscription [email@example.com] [plan_name]
 * 
 * Examples:
 *   php test_email.php welcome user@example.com
 *   php test_email.php subscription user@example.com FREE
 *   php test_email.php subscription user@example.com GOLD
 */

require __DIR__ . '/vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
use App\Mail\SubscriptionConfirmationEmail;
use App\Models\User;
use App\Models\Order;

// Parse command line arguments
$type = $argv[1] ?? 'welcome';
$email = $argv[2] ?? 'test@example.com';
$plan = $argv[3] ?? 'FREE';

echo "========================================\n";
echo "WorldMakers.in Email Test Script\n";
echo "========================================\n\n";

echo "Email Type: {$type}\n";
echo "Recipient: {$email}\n";
echo "Plan (if subscription): {$plan}\n\n";

try {
    if ($type === 'welcome') {
        echo "Creating test user...\n";
        $user = new User([
            'name' => 'Test User',
            'email' => $email,
        ]);
        $user->id = 1;

        $password = 'TestPassword123!';

        echo "Sending welcome email...\n";
        Mail::to($email)->send(new WelcomeEmail($user, $password));

    } elseif ($type === 'subscription') {
        echo "Creating test order...\n";
        
        $planAmounts = [
            'FREE' => 0,
            'PAID' => 10,
            'SILVER' => 49,
            'GOLD' => 99,
            'DIAMOND' => 149,
        ];
        
        $order = new Order([
            'plan_name' => strtoupper($plan),
            'amount' => $planAmounts[strtoupper($plan)] ?? 0,
            'status' => 'completed',
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => $email,
            'phone' => '1234567890',
            'address' => '123 Test Street',
            'city' => 'Test City',
            'state' => 'Test State',
            'country' => 'India',
            'pin_code' => '123456',
        ]);
        $order->id = 999;
        $order->created_at = now();

        echo "Sending subscription confirmation email for {$plan} plan...\n";
        Mail::to($email)->send(new SubscriptionConfirmationEmail($order));

    } else {
        echo "ERROR: Invalid email type '{$type}'\n";
        echo "Valid types: welcome, subscription\n";
        exit(1);
    }

    echo "\n✓ SUCCESS: Email sent successfully to {$email}!\n";
    echo "\n========================================\n";
    echo "Email Configuration:\n";
    echo "========================================\n";
    echo "MAIL_MAILER: " . env('MAIL_MAILER') . "\n";
    echo "MAIL_HOST: " . env('MAIL_HOST') . "\n";
    echo "MAIL_PORT: " . env('MAIL_PORT') . "\n";
    echo "MAIL_FROM_ADDRESS: " . env('MAIL_FROM_ADDRESS') . "\n";
    echo "MAIL_FROM_NAME: " . env('MAIL_FROM_NAME') . "\n";
    echo "========================================\n";
  //  exit(0);

} catch (Exception $e) {
    echo "\n✗ FAILED: " . $e->getMessage() . "\n";
    echo "\nStack trace:\n";
    echo $e->getTraceAsString() . "\n";
    echo "\n========================================\n";
    echo "Email Configuration:\n";
    echo "========================================\n";
    echo "MAIL_MAILER: " . env('MAIL_MAILER') . "\n";
    echo "MAIL_HOST: " . env('MAIL_HOST') . "\n";
    echo "MAIL_PORT: " . env('MAIL_PORT') . "\n";
    echo "MAIL_USERNAME: " . env('MAIL_USERNAME') . "\n";
    echo "MAIL_PASSWORD: " . (env('MAIL_PASSWORD') ? '***SET***' : 'NOT SET') . "\n";
    echo "MAIL_ENCRYPTION: " . env('MAIL_ENCRYPTION') . "\n";
    echo "MAIL_FROM_ADDRESS: " . env('MAIL_FROM_ADDRESS') . "\n";
    echo "MAIL_FROM_NAME: " . env('MAIL_FROM_NAME') . "\n";
    echo "========================================\n";
  //  exit(1);
}


// Simple PHP Mail Test Script

$to = "haroonmind@gmail.com"; // Change to your test email
$subject = "Test Email from PHP Mail Function";
$message = "
<html>
<head>
    <title>PHP Mail Test</title>
</head>
<body>
    <h2>Email Test Successful</h2>
    <p>This email was sent using PHP mail() function.</p>
</body>
</html>
";

// Email headers
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= "From: no-reply@next.cationd.com" . "\r\n";

// Send mail
if (mail($to, $subject, $message, $headers)) {
    echo "Email sent successfully.";
} else {
    echo "Email sending failed.";
}
