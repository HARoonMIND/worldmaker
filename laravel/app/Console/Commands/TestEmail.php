<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
use App\Mail\SubscriptionConfirmationEmail;
use App\Models\User;
use App\Models\Order;

class TestEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:test {type=welcome} {--email=test@example.com} {--plan=FREE}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test email sending functionality (welcome or subscription)';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $type = $this->argument('type');
        $email = $this->option('email');
        $plan = $this->option('plan');

        $this->info("Testing email type: {$type}");
        $this->info("Sending to: {$email}");

        try {
            if ($type === 'welcome') {
                $this->sendWelcomeEmail($email);
            } elseif ($type === 'subscription') {
                $this->sendSubscriptionEmail($email, $plan);
            } else {
                $this->error("Invalid email type. Use 'welcome' or 'subscription'");
                return 1;
            }

            $this->info('Email sent successfully!');
            return 0;
        } catch (\Exception $e) {
            $this->error('Failed to send email: ' . $e->getMessage());
            $this->error($e->getTraceAsString());
            return 1;
        }
    }

    /**
     * Send welcome email test
     */
    private function sendWelcomeEmail($email)
    {
        // Create a mock user for testing
        $user = new User([
            'name' => 'Test User',
            'email' => $email,
        ]);
        $user->id = 1;

        $password = 'TestPassword123!';

        $this->info('Sending welcome email...');
        Mail::to($email)->send(new WelcomeEmail($user, $password));
    }

    /**
     * Send subscription confirmation email test
     */
    private function sendSubscriptionEmail($email, $plan)
    {
        // Create a mock order for testing
        $order = new Order([
            'plan_name' => strtoupper($plan),
            'amount' => $this->getPlanAmount($plan),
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

        $this->info("Sending subscription email for {$plan} plan...");
        Mail::to($email)->send(new SubscriptionConfirmationEmail($order));
    }

    /**
     * Get plan amount for testing
     */
    private function getPlanAmount($plan)
    {
        $amounts = [
            'FREE' => 0,
            'PAID' => 10,
            'SILVER' => 49,
            'GOLD' => 99,
            'DIAMOND' => 149,
        ];

        return $amounts[strtoupper($plan)] ?? 0;
    }
}
