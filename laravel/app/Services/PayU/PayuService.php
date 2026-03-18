<?php

namespace App\Services\PayU;

use Exception;

class PayuService
{
    protected $payu;
    protected $key;
    protected $salt;
    protected $env;
    
    const SUCCESS_URL = '/payu/success';
    const FAILURE_URL = '/payu/failure';
    
    // API Commands
    const GET_TRANSACTION_INFO_API = 'get_Transaction_Info';
    const GET_TRANSACTION_DETAILS_API = 'get_transaction_details';
    const VALIDATE_UPI_HANLE_API = 'validateVPA';
    const CANCEL_REFUND_API = 'cancel_refund_transaction';
    const CHECK_ACTION_STATUS = 'check_action_status';
    const GET_NETBANKING_STATUS_API = 'getNetbankingStatus';
    const GET_ISSUING_BANK_STATUS_API = 'getIssuingBankStatus';
    const GET_CARD_BIN_API = 'check_isDomestic';
    const CREATE_INVOICE_API = 'create_invoice';
    const EXPIRE_INVOICE_API = 'expire_invoice';
    const CHECK_ELIGIBLE_BIN_FOR_EMI_API = 'eligibleBinsForEMI';
    const GET_EMI_AMOUNT_ACCORDING_TO_INTEREST_API = 'getEmiAmountAccordingToInterest';
    const GET_SETTLEMENT_DETAILS_API = 'get_Settlement_details';
    const GET_CHECKOUT_DETAILS_API = 'get_checkout_details';

    public function __construct()
    {
        $this->key = config('payu.merchant_key');
        $this->salt = config('payu.salt');
        $this->env = config('payu.env'); // 0 for sandbox, 1 for production

        if (empty($this->key) || empty($this->salt)) {
            throw new \RuntimeException(
                'PayU configuration is incomplete. Please set PAYU_MERCHANT_KEY and PAYU_SALT in your .env file (and clear config cache if needed).'
            );
        }

        // Uncomment and adjust when you have the actual PayU SDK
        // require_once(base_path('vendor/payu/PayU.php'));
        // $this->payu = new \PayU();
        // $this->payu->env_prod = $this->env;
        // $this->payu->key = $this->key;
        // $this->payu->salt = $this->salt;
        // $this->payu->initGateway();
    }

    /**
     * Get PayU gateway URL based on environment
     */
    protected function getGatewayUrl()
    {
        return $this->env == 1 
            ? 'https://secure.payu.in/_payment' 
            : 'https://test.payu.in/_payment';
    }

    /**
     * Get API URL based on environment
     */
    protected function getApiUrl()
    {
        return $this->env == 1 
            ? 'https://info.payu.in/merchant/postservice.php?form=2' 
            : 'https://test.payu.in/merchant/postservice.php?form=2';
    }

    /**
     * Generate hash for payment
     */
    protected function generateHash($params)
    {
        $hashSequence = $this->key . '|' 
            . $params['txnid'] . '|' 
            . $params['amount'] . '|' 
            . $params['productinfo'] . '|' 
            . $params['firstname'] . '|' 
            . $params['email'] . '|' 
            . (isset($params['udf1']) ? $params['udf1'] : '') . '|' 
            . (isset($params['udf2']) ? $params['udf2'] : '') . '|' 
            . (isset($params['udf3']) ? $params['udf3'] : '') . '|' 
            . (isset($params['udf4']) ? $params['udf4'] : '') . '|' 
            . (isset($params['udf5']) ? $params['udf5'] : '') . '||||||' 
            . $this->salt;
            
        return hash('sha512', $hashSequence);
    }

    /**
     * Verify hash on payment response
     */
    public function verifyHash($params)
    {
        $hashSequence = $this->salt . '|' 
            . $params['status'] . '|||||||||||' 
            . (isset($params['udf5']) ? $params['udf5'] : '') . '|' 
            . (isset($params['udf4']) ? $params['udf4'] : '') . '|' 
            . (isset($params['udf3']) ? $params['udf3'] : '') . '|' 
            . (isset($params['udf2']) ? $params['udf2'] : '') . '|' 
            . (isset($params['udf1']) ? $params['udf1'] : '') . '|' 
            . $params['email'] . '|' 
            . $params['firstname'] . '|' 
            . $params['productinfo'] . '|' 
            . $params['amount'] . '|' 
            . $params['txnid'] . '|' 
            . $this->key;
            
        $hash = hash('sha512', $hashSequence);
        
        return ($hash === $params['hash']);
    }

    /**
     * Prepare payment form data
     */
    public function preparePaymentParams($data)
    {
        $params = [
            'key' => $this->key,
            'txnid' => $data['txnid'] ?? $this->generateTxnId(),
            'amount' => $data['amount'],
            'productinfo' => $data['productinfo'],
            'firstname' => $data['firstname'],
            'lastname' => $data['lastname'] ?? '',
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address1' => $data['address1'] ?? '',
            'address2' => $data['address2'] ?? '',
            'city' => $data['city'] ?? '',
            'state' => $data['state'] ?? '',
            'country' => $data['country'] ?? 'India',
            'zipcode' => $data['zipcode'] ?? '',
            'surl' => url(self::SUCCESS_URL),
            'furl' => url(self::FAILURE_URL),
            'udf1' => $data['udf1'] ?? '',
            'udf2' => $data['udf2'] ?? '',
            'udf3' => $data['udf3'] ?? '',
            'udf4' => $data['udf4'] ?? '',
            'udf5' => $data['udf5'] ?? '',
        ];
        
        $params['hash'] = $this->generateHash($params);
        $params['action'] = $this->getGatewayUrl();
        
        return $params;
    }

    /**
     * Generate unique transaction ID
     */
    protected function generateTxnId()
    {
        return 'TXN' . time() . rand(1000, 9999);
    }

    /**
     * Execute API request
     */
    protected function executeApiRequest($command, $var1 = '', $var2 = '', $var3 = '')
    {
        $hash = hash('sha512', $this->key . '|' . $command . '|' . $var1 . '|' . $this->salt);
        
        $postData = [
            'key' => $this->key,
            'command' => $command,
            'var1' => $var1,
            'var2' => $var2,
            'var3' => $var3,
            'hash' => $hash
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->getApiUrl());
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        return json_decode($response, true);
    }

    /**
     * Verify payment by transaction ID
     */
    public function verifyPaymentByTxnId($txnId)
    {
        return $this->executeApiRequest(self::GET_TRANSACTION_INFO_API, $txnId);
    }

    /**
     * Verify payment by PayU ID
     */
    public function verifyPaymentByPayuId($payuId)
    {
        return $this->executeApiRequest(self::GET_TRANSACTION_DETAILS_API, $payuId);
    }

    /**
     * Get transactions between date range
     */
    public function getTransactions($fromDate, $toDate)
    {
        return $this->executeApiRequest(self::GET_TRANSACTION_DETAILS_API, $fromDate, $toDate);
    }

    /**
     * Validate UPI VPA
     */
    public function validateUpi($vpa, $autoPayVpa = '')
    {
        return $this->executeApiRequest(self::VALIDATE_UPI_HANLE_API, $vpa, $autoPayVpa);
    }

    /**
     * Initiate refund
     */
    public function initiateRefund($payuId, $txnId, $amount)
    {
        return $this->executeApiRequest(self::CANCEL_REFUND_API, $payuId, $txnId, $amount);
    }

    /**
     * Check refund status by request ID
     */
    public function checkRefundStatus($requestId)
    {
        return $this->executeApiRequest(self::CHECK_ACTION_STATUS, $requestId);
    }

    /**
     * Check refund status by PayU ID
     */
    public function checkRefundStatusByPayuId($payuId)
    {
        return $this->executeApiRequest(self::CHECK_ACTION_STATUS, $payuId, 'payuid');
    }

    /**
     * Get netbanking status
     */
    public function getNetbankingStatus($netbankingCode)
    {
        return $this->executeApiRequest(self::GET_NETBANKING_STATUS_API, $netbankingCode);
    }

    /**
     * Get issuing bank status by card number
     */
    public function getIssuingBankStatus($cardNumber)
    {
        return $this->executeApiRequest(self::GET_ISSUING_BANK_STATUS_API, $cardNumber);
    }

    /**
     * Get card BIN information
     */
    public function getCardBin($cardNumber)
    {
        return $this->executeApiRequest(self::GET_CARD_BIN_API, $cardNumber);
    }

    /**
     * Create payment invoice
     */
    public function createInvoice($details)
    {
        return $this->executeApiRequest(self::CREATE_INVOICE_API, json_encode($details));
    }

    /**
     * Expire payment invoice
     */
    public function expireInvoice($txnId)
    {
        return $this->executeApiRequest(self::EXPIRE_INVOICE_API, $txnId);
    }

    /**
     * Check eligible bins for EMI
     */
    public function checkEligibleEMIBins($bin, $cardNum = '', $bankName = '')
    {
        return $this->executeApiRequest(self::CHECK_ELIGIBLE_BIN_FOR_EMI_API, $bin, $cardNum, $bankName);
    }

    /**
     * Get EMI amount according to interest
     */
    public function getEmiAmount($amount)
    {
        return $this->executeApiRequest(self::GET_EMI_AMOUNT_ACCORDING_TO_INTEREST_API, $amount);
    }

    /**
     * Get settlement details
     */
    public function getSettlementDetails($data)
    {
        return $this->executeApiRequest(self::GET_SETTLEMENT_DETAILS_API, $data);
    }

    /**
     * Get checkout details
     */
    public function getCheckoutDetails($data)
    {
        return $this->executeApiRequest(self::GET_CHECKOUT_DETAILS_API, json_encode($data));
    }
}
