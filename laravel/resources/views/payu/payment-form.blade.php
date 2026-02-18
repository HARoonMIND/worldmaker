<!DOCTYPE html>
<html>
<head>
    <title>Processing Payment - PayU</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .loader-container {
            text-align: center;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .loader {
            border: 5px solid #f3f3f3;
            border-top: 5px solid #667eea;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        h2 {
            color: #333;
            margin: 0 0 10px;
        }
        p {
            color: #666;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="loader-container">
        <div class="loader"></div>
        <h2>Processing Payment</h2>
        <p>Please wait while we redirect you to PayU payment gateway...</p>
        <p style="margin-top: 20px; font-size: 12px;">Do not close this window or press back button.</p>
    </div>

    <form action="{{ $params['action'] }}" id="payu_payment_form" method="post">
        <input type="hidden" name="key" value="{{ $params['key'] }}" />
        <input type="hidden" name="txnid" value="{{ $params['txnid'] }}" />
        <input type="hidden" name="amount" value="{{ $params['amount'] }}" />
        <input type="hidden" name="productinfo" value="{{ $params['productinfo'] }}" />
        <input type="hidden" name="firstname" value="{{ $params['firstname'] }}" />
        <input type="hidden" name="lastname" value="{{ $params['lastname'] }}" />
        <input type="hidden" name="email" value="{{ $params['email'] }}" />
        <input type="hidden" name="phone" value="{{ $params['phone'] }}" />
        <input type="hidden" name="address1" value="{{ $params['address1'] }}" />
        <input type="hidden" name="address2" value="{{ $params['address2'] }}" />
        <input type="hidden" name="city" value="{{ $params['city'] }}" />
        <input type="hidden" name="state" value="{{ $params['state'] }}" />
        <input type="hidden" name="country" value="{{ $params['country'] }}" />
        <input type="hidden" name="zipcode" value="{{ $params['zipcode'] }}" />
        <input type="hidden" name="surl" value="{{ $params['surl'] }}" />
        <input type="hidden" name="furl" value="{{ $params['furl'] }}" />
        <input type="hidden" name="hash" value="{{ $params['hash'] }}" />
        <input type="hidden" name="udf1" value="{{ $params['udf1'] }}" />
        <input type="hidden" name="udf2" value="{{ $params['udf2'] }}" />
        <input type="hidden" name="udf3" value="{{ $params['udf3'] }}" />
        <input type="hidden" name="udf4" value="{{ $params['udf4'] }}" />
        <input type="hidden" name="udf5" value="{{ $params['udf5'] }}" />
    </form>

    <script type="text/javascript">
        // Auto-submit form
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('payu_payment_form').submit();
        });
    </script>
</body>
</html>
