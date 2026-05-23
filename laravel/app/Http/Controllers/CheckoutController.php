<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Helpers\Mailer;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /**
     * Show the checkout form with plan details
     */
    public function index(Request $request)
    {
        // Normalize and get plan data from request
        $plan_name = strtoupper(trim($request->query('plan', 'FREE')));
        $amount = floatval($request->query('amount', 0));

        // Plan details mapping
        $plans = [
            'FREE' => [
                'name' => 'FREE',
                'amount' => 0,
            ],
            'PAID' => [
                'name' => 'PAID',
                'amount' => 10,
            ],
            'SILVER' => [
                'name' => 'SILVER',
                'amount' => 49,
            ],
            'GOLD' => [
                'name' => 'GOLD',
                'amount' => 99,
            ],
            'DIAMOND' => [
                'name' => 'DIAMOND',
                'amount' => 149,
            ],
        ];

        // Validate plan
        if (!isset($plans[$plan_name]) || $amount != floatval($plans[$plan_name]['amount'])) {
            return redirect('/subscription/plans')->with('error', 'Invalid plan selected');
        }

        return view('maker.checkout.index', [
            'plan_name' => $plan_name,
            'amount' => $amount,
        ]);
    }

    /**
     * Store the order
     */
    public function store(Request $request)
    {
        // Normalize request fields (case-insensitive plan names, numeric amounts)
        $request->merge([
            'plan_name' => strtoupper(trim($request->input('plan_name', 'FREE'))),
            'amount' => floatval($request->input('amount', 0)),
        ]);

        // Debug: Log the request data
        \Log::info('Checkout form submitted', $request->all());

        // Validate request
        try {
            $validated = $request->validate([
                'plan_name' => 'required|in:FREE,PAID,SILVER,GOLD,DIAMOND',
                'amount' => 'required|numeric|min:0',
                'first_name' => 'required|string|min:2|max:50',
                'last_name' => 'required|string|min:2|max:50',
                'company_name' => 'nullable|string|max:100',
                'country' => 'required|string|max:50',
                'address' => 'required|string|min:5|max:100',
                'house_number' => 'required|string|max:50',
                'city' => 'required|string|min:2|max:50',
                'state' => 'required|string|min:2|max:50',
                'pin_code' => 'required|string|max:20',
                'phone' => 'required|string|max:20',
                'email' => 'required|email|max:100',
                'order_notes' => 'nullable|string|max:500',
                'coupon_code' => 'nullable|string|max:50',
            ]);

            // Debug: Log validation passed
            \Log::info('Validation passed', $validated);
        } catch (ValidationException $e) {
            \Log::warning('Checkout validation failed', [
                'errors' => $e->errors(),
                'input' => $request->all(),
            ]);

            throw $e;
        }

        // Calculate total amount (plan amount + additional fees)
        // For paid plans we add ₹5 for browse unlimited; free plans remain free.
        $totalAmount = $validated['amount'] > 0 ? $validated['amount'] + 5 : 0;

        // Calculate discount if coupon exists
        $discount_amount = 0;
        // You can add coupon validation logic here

        // Create order
        $fullAddress = $validated['address'];
        if (!empty($validated['house_number'])) {
            $fullAddress = $validated['house_number'] . ', ' . $validated['address'];
        }

        $order = Order::create([
            'plan_name' => $validated['plan_name'],
            'amount' => $totalAmount, // Store the total amount including fees
            'status' => 'pending',
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'company_name' => $validated['company_name'] ?? null,
            'country' => $validated['country'],
            'address' => $fullAddress,
            'city' => $validated['city'],
            'state' => $validated['state'],
            'pin_code' => $validated['pin_code'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'order_notes' => $validated['order_notes'] ?? null,
            'coupon_code' => $validated['coupon_code'] ?? null,
            'discount_amount' => $discount_amount,
        ]);

        // Redirect to payment page or success page
        if ($totalAmount > 0) {
            return redirect('/payu/checkout/' . $order->id);
        }

        // For free plans, mark as completed and send confirmation email
        $order->status = 'completed';
        $order->save();

        // Send subscription confirmation email for free plan
        try {
            $htmlBody = view('emails.subscription-confirmation', ['order' => $order])->render();
            Mailer::send(
                $order->email,
                trim($order->first_name . ' ' . $order->last_name),
                'Subscription Confirmation - WorldMakers.in',
                $htmlBody
            );
        } catch (\Exception $e) {
            \Log::error('PHPMailer subscription email error: ' . $e->getMessage());
        }

        return redirect('/checkout/success/' . $order->id)->with('success', 'Order placed successfully!');
    }

    /**
     * Show order success page
     */
    public function success($orderId)
    {
        $order = Order::findOrFail($orderId);
        return view('maker.checkout.success', ['order' => $order]);
    }

    /**
     * Show PayU checkout form (auto-submit to PayU)
     */
    public function payuCheckout($orderId)
    {
        $order = Order::findOrFail($orderId);

        // Prepare PayU params
        try {
            $payu = new \App\Services\PayU\PayuService();
        } catch (\Throwable $e) {
            return redirect('/checkout')->with('error', $e->getMessage());
        }

        // Split address into address1/address2 if it has a comma
        $addressParts = explode(',', $order->address, 2);
        $address1 = trim($addressParts[0]);
        $address2 = isset($addressParts[1]) ? trim($addressParts[1]) : '';

        $params = $payu->preparePaymentParams([
            'amount' => number_format($order->amount, 2, '.', ''),
            'productinfo' => "Order #{$order->id} - {$order->plan_name} Plan",
            'firstname' => $order->first_name,
            'lastname' => $order->last_name,
            'email' => $order->email,
            'phone' => $order->phone,
            'address1' => $address1,
            'address2' => $address2,
            'city' => $order->city,
            'state' => $order->state,
            'country' => $order->country,
            'zipcode' => $order->pin_code,
            // Pass order id in udf1 so we can reconcile the payment callback
            'udf1' => $order->id,
        ]);

        return view('payu.payment-form', ['params' => $params]);
    }

    /**
     * PayU success callback
     */
    public function payuSuccess(Request $request)
    {
        // Verify hash and update order status
        $payu = new \App\Services\PayU\PayuService();
        $params = $request->all();

        // Attempt to identify order from udf1
        $orderId = $request->input('udf1');
        if (!$orderId) {
            return redirect('/subscription/plans')->with('error', 'Invalid payment callback.');
        }

        $order = Order::find($orderId);
        if (!$order) {
            return redirect('/subscription/plans')->with('error', 'Order not found.');
        }

        $verified = $payu->verifyHash($params);
        $status = $request->input('status');

        if ($verified && strtolower($status) === 'success') {
            $order->status = 'completed';
            $order->save();

            // Send subscription confirmation email
            try {
                $htmlBody = view('emails.subscription-confirmation', ['order' => $order])->render();
                Mailer::send(
                    $order->email,
                    trim($order->first_name . ' ' . $order->last_name),
                    'Subscription Confirmation - WorldMakers.in',
                    $htmlBody
                );
            } catch (\Exception $e) {
                \Log::error('PHPMailer subscription email error: ' . $e->getMessage());
            }

            return redirect('/checkout/success/' . $order->id)->with('success', 'Payment successful.');
        }

        $order->status = 'failed';
        $order->save();

        return redirect('/checkout/success/' . $order->id)->with('error', 'Payment failed.');
    }

    /**
     * PayU failure callback
     */
    public function payuFailure(Request $request)
    {
        // Treat failure callbacks the same as success callback for status update
        return $this->payuSuccess($request);
    }
}

