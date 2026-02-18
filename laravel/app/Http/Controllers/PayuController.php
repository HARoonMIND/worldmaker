<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PayU\PayuService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PayuController extends Controller
{
    protected $payuService;

    public function __construct(PayuService $payuService)
    {
        $this->payuService = $payuService;
    }

    /**
     * Initiate payment
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function initiatePayment(Request $request)
    {
        // Validate request
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:1',
            'firstname' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'productinfo' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Prepare payment parameters
        $paymentData = [
            'amount' => $request->input('amount'),
            'firstname' => $request->input('firstname'),
            'lastname' => $request->input('lastname', ''),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'productinfo' => $request->input('productinfo'),
            'address1' => $request->input('address1', ''),
            'address2' => $request->input('address2', ''),
            'city' => $request->input('city', ''),
            'state' => $request->input('state', ''),
            'country' => $request->input('country', 'India'),
            'zipcode' => $request->input('zipcode', ''),
            'udf1' => $request->input('udf1', ''),
            'udf2' => $request->input('udf2', ''),
            'udf3' => $request->input('udf3', ''),
            'udf4' => $request->input('udf4', ''),
            'udf5' => $request->input('udf5', ''),
        ];

        $params = $this->payuService->preparePaymentParams($paymentData);

        // Log transaction initiation
        if (config('payu.logging')) {
            Log::info('PayU Payment Initiated', [
                'txnid' => $params['txnid'],
                'amount' => $params['amount'],
                'email' => $params['email']
            ]);
        }

        // Return payment form view
        return view('payu::payment-form', compact('params'));
    }

    /**
     * Handle successful payment callback
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function paymentSuccess(Request $request)
    {
        $response = $request->all();

        // Log the response
        if (config('payu.logging')) {
            Log::info('PayU Success Response', $response);
        }

        // Verify hash
        if (isset($response['hash']) && $this->payuService->verifyHash($response)) {
            
            // Verify transaction status
            $verification = $this->payuService->verifyPaymentByTxnId($response['txnid']);
            
            if ($verification && isset($verification['status']) && $verification['status'] == 1) {
                $transactionDetails = $verification['transaction_details'][$response['txnid']]] ?? [];
                
                // Payment successful
                // Here you can update your database, send confirmation emails, etc.
                
                return view('payu::success', [
                    'response' => $response,
                    'details' => $transactionDetails
                ]);
            }
        }

        // Hash verification failed or transaction not found
        Log::error('PayU Success Response - Hash Verification Failed', $response);
        
        return view('payu::failure', [
            'response' => $response,
            'message' => 'Payment verification failed. Please contact support.'
        ]);
    }

    /**
     * Handle failed payment callback
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function paymentFailure(Request $request)
    {
        $response = $request->all();

        // Log the response
        if (config('payu.logging')) {
            Log::error('PayU Failure Response', $response);
        }

        // Verify hash
        if (isset($response['hash']) && $this->payuService->verifyHash($response)) {
            
            return view('payu::failure', [
                'response' => $response,
                'message' => $response['error_Message'] ?? 'Payment failed. Please try again.'
            ]);
        }

        // Hash verification failed
        Log::error('PayU Failure Response - Hash Verification Failed', $response);
        
        return view('payu::failure', [
            'response' => $response,
            'message' => 'Payment verification failed. Please contact support.'
        ]);
    }

    /**
     * Verify payment status
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verifyPayment(Request $request)
    {
        $txnId = $request->input('txnid');
        $payuId = $request->input('payuid');

        if ($txnId) {
            $result = $this->payuService->verifyPaymentByTxnId($txnId);
        } elseif ($payuId) {
            $result = $this->payuService->verifyPaymentByPayuId($payuId);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction ID or PayU ID is required'
            ], 400);
        }

        return response()->json($result);
    }

    /**
     * Initiate refund
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function initiateRefund(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'payuid' => 'required|string',
            'txnid' => 'required|string',
            'amount' => 'required|numeric|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 400);
        }

        $result = $this->payuService->initiateRefund(
            $request->input('payuid'),
            $request->input('txnid'),
            $request->input('amount')
        );

        if (config('payu.logging')) {
            Log::info('PayU Refund Initiated', [
                'payuid' => $request->input('payuid'),
                'txnid' => $request->input('txnid'),
                'amount' => $request->input('amount'),
                'response' => $result
            ]);
        }

        return response()->json($result);
    }

    /**
     * Check refund status
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkRefundStatus(Request $request)
    {
        $requestId = $request->input('request_id');
        $payuId = $request->input('payuid');

        if ($requestId) {
            $result = $this->payuService->checkRefundStatus($requestId);
        } elseif ($payuId) {
            $result = $this->payuService->checkRefundStatusByPayuId($payuId);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Request ID or PayU ID is required'
            ], 400);
        }

        return response()->json($result);
    }

    /**
     * Validate UPI VPA
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function validateUpi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'vpa' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 400);
        }

        $result = $this->payuService->validateUpi(
            $request->input('vpa'),
            $request->input('auto_pay_vpa', '')
        );

        return response()->json($result);
    }

    /**
     * Get EMI details
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getEmiDetails(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 400);
        }

        $result = $this->payuService->getEmiAmount($request->input('amount'));

        return response()->json($result);
    }

    /**
     * Create invoice
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createInvoice(Request $request)
    {
        $details = $request->input('details');

        if (empty($details)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invoice details are required'
            ], 400);
        }

        $result = $this->payuService->createInvoice($details);

        return response()->json($result);
    }
}
