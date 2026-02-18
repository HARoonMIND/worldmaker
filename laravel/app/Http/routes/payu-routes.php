<?php

/*
|--------------------------------------------------------------------------
| PayU Routes
|--------------------------------------------------------------------------
|
| These routes handle all PayU payment gateway operations including
| payment initiation, callbacks, verification, and refunds.
|
*/

Route::group(['prefix' => 'payu', 'middleware' => ['web']], function () {
    
    // Payment initiation
    Route::post('initiate', [
        'as' => 'payu.initiate',
        'uses' => 'PayuController@initiatePayment'
    ]);

    // Payment callbacks
    Route::post('success', [
        'as' => 'payu.success',
        'uses' => 'PayuController@paymentSuccess'
    ]);

    Route::post('failure', [
        'as' => 'payu.failure',
        'uses' => 'PayuController@paymentFailure'
    ]);

    // Payment verification
    Route::post('verify', [
        'as' => 'payu.verify',
        'uses' => 'PayuController@verifyPayment'
    ]);

    // Refund operations
    Route::post('refund/initiate', [
        'as' => 'payu.refund.initiate',
        'uses' => 'PayuController@initiateRefund'
    ]);

    Route::post('refund/status', [
        'as' => 'payu.refund.status',
        'uses' => 'PayuController@checkRefundStatus'
    ]);

    // UPI operations
    Route::post('upi/validate', [
        'as' => 'payu.upi.validate',
        'uses' => 'PayuController@validateUpi'
    ]);

    // EMI operations
    Route::post('emi/details', [
        'as' => 'payu.emi.details',
        'uses' => 'PayuController@getEmiDetails'
    ]);

    // Invoice operations
    Route::post('invoice/create', [
        'as' => 'payu.invoice.create',
        'uses' => 'PayuController@createInvoice'
    ]);
});
