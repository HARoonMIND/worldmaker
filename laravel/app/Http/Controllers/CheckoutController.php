<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    /**
     * Show the checkout form with plan details
     */
    public function index(Request $request)
    {
        // Get plan data from request
        $plan_name = $request->query('plan');
        $amount = $request->query('amount', 0);

        // Plan details mapping
        $plans = [
            'FREE' => [
                'name' => 'FREE',
                'amount' => 0,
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
        if (!isset($plans[$plan_name]) || $amount != $plans[$plan_name]['amount']) {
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
        // Validate request
        $validated = $request->validate([
            'plan_name' => 'required|in:FREE,SILVER,GOLD,DIAMOND',
            'amount' => 'required|numeric|min:0',
            'first_name' => 'required|string|min:2|max:50',
            'last_name' => 'required|string|min:2|max:50',
            'company_name' => 'nullable|string|max:100',
            'country' => 'required|string|max:50',
            'address' => 'required|string|min:5|max:100',
            'city' => 'required|string|min:2|max:50',
            'state' => 'required|string|min:2|max:50',
            'pin_code' => 'required|string|max:20',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:100',
            'order_notes' => 'nullable|string|max:500',
            'coupon_code' => 'nullable|string|max:50',
        ]);

        // Calculate discount if coupon exists
        $discount_amount = 0;
        // You can add coupon validation logic here

        // Create order
        $order = Order::create([
            'plan_name' => $validated['plan_name'],
            'amount' => $validated['amount'],
            'status' => 'pending',
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'company_name' => $validated['company_name'],
            'country' => $validated['country'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'pin_code' => $validated['pin_code'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'order_notes' => $validated['order_notes'],
            'coupon_code' => $validated['coupon_code'],
            'discount_amount' => $discount_amount,
        ]);

        // Redirect to payment page or success page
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
}
