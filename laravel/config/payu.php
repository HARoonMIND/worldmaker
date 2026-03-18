<?php

return [
    /*
    |--------------------------------------------------------------------------
    | PayU Merchant Key
    |--------------------------------------------------------------------------
    |
    | Your PayU merchant key. You can find this in your PayU dashboard.
    | Use test key for sandbox environment and production key for live.
    |
    */
    // Uses the environment keys configured in .env (PAYU_KEY/PAYU_SALT)
    'merchant_key' => env('PAYU_KEY', env('PAYU_MERCHANT_KEY', '')),

    /*
    |--------------------------------------------------------------------------
    | PayU Salt
    |--------------------------------------------------------------------------
    |
    | Your PayU salt key. You can find this in your PayU dashboard.
    | Use test salt for sandbox environment and production salt for live.
    |
    */
    'salt' => env('PAYU_SALT', ''),

    /*
    |--------------------------------------------------------------------------
    | Environment
    |--------------------------------------------------------------------------
    |
    | Set the environment for PayU gateway.
    | 0 = Sandbox/Test Environment
    | 1 = Production/Live Environment
    |
    */
    'env' => env('PAYU_ENV', 0),

    /*
    |--------------------------------------------------------------------------
    | Success URL
    |--------------------------------------------------------------------------
    |
    | The URL where users will be redirected after successful payment.
    | This can be overridden per transaction if needed.
    |
    */
    'success_url' => env('PAYU_SUCCESS_URL', '/payment/success'),

    /*
    |--------------------------------------------------------------------------
    | Failure URL
    |--------------------------------------------------------------------------
    |
    | The URL where users will be redirected after failed payment.
    | This can be overridden per transaction if needed.
    |
    */
    'failure_url' => env('PAYU_FAILURE_URL', '/payment/failure'),

    /*
    |--------------------------------------------------------------------------
    | Auto Redirect
    |--------------------------------------------------------------------------
    |
    | Automatically redirect to PayU gateway when payment is initiated
    |
    */
    'auto_redirect' => env('PAYU_AUTO_REDIRECT', true),

    /*
    |--------------------------------------------------------------------------
    | Logging
    |--------------------------------------------------------------------------
    |
    | Enable/disable logging of PayU transactions and API calls
    |
    */
    'logging' => env('PAYU_LOGGING', true),
];
