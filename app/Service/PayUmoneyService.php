<?php

namespace App\Service;

/**
 * PayUmoney Payment Process Service
 *
 *---------------------------------------------------------------- */
class PayUmoneyService
{
    /**
     * @var configData - configData
     */
    protected $configData;

    /**
     * @var configItem - configItem
     */
    protected $configItem;

    /**
     * Constructor.
     *
     *-----------------------------------------------------------------------*/
    public function __construct()
    {
        $this->configData       = configItem();
        $this->configItem       = getArrayItem($this->configData, 'payments.gateway_configuration.payumoney', []);
    }

    /**
     * Process PayUmoney payment data
     * @param  string $ordderData - Order ID
     * @param  string -$instamojoPyamentId - Instamojo Payment Id

     * request to Instamojo checkout
     *---------------------------------------------------------------- */
    public function processPayUmoneyRequest($request)
    {

         $session = new \Symfony\Component\HttpFoundation\Session\Session;
        $pay_id=$session->get('pay_id');

        // Check if payment gateway is enable
        if ($this->configItem['enable'] == true) {
            if ($this->configItem['testMode'] == true) {
                $merchantKey = $this->configItem['merchantTestKey'];
                $merchantSalt = $this->configItem['merchantTestSalt'];
                $payUTxnUrl = 'https://test.payu.in/_payment';
            } else {
                $merchantKey = $this->configItem['merchantLiveKey'];
                $merchantSalt = $this->configItem['merchantLiveSalt'];
                $payUTxnUrl = '	https://secure.payu.in/_payment';
            }

            $txnid = $request['order_id'];
            $amount = $request['amounts'][$this->configItem['currency']];
            $productInfo = $request['item_name'];
            $firstname = $request['payer_name'];
            $email = $request['payer_email'];
            $udf5 = 'BOLT_KIT_PHP7`'.$pay_id;

            $hash = hash('sha512', $merchantKey . '|' . $txnid . '|' . $amount . '|' . $productInfo . '|' . $firstname . '|' . $email . '|||||' . $udf5 . '||||||' . $merchantSalt);

            return [
                'status'        => true,
                'key'           => $merchantKey,
                'txnid'         => $txnid,
                'hash'          => $hash,
                'amount'        => $amount,
                'firstname'     => $firstname,
                'email'         => $email,
                'phone'         => $request['payer_mobile'],
                'productinfo'   => $productInfo,
                'udf5'          => $udf5,
                'surl'          => getAppUrl($this->configItem['callbackUrl']) . '?paymentOption=payumoney&order_id=' . $request['order_id'],
                'furl'          => getAppUrl($this->configItem['callbackUrl']) . '?paymentOption=payumoney&order_id=' . $request['order_id'] . '&status=failed',
                'mode'          => 'dropout',
                'payUTxnUrl'     => $payUTxnUrl,
            ];
        }

        return [
            'status' => false
        ];
    }

    /**
     * Process PayUmoney payment data
     * @param  string $ordderData - Order ID
     * @param  string -$instamojoPyamentId - Instamojo Payment Id

     * request to Instamojo checkout
     *---------------------------------------------------------------- */
    public function preparePayUmoneyPaymentResponse($requestData)
    {
        if ($this->configItem['testMode'] == true) {
            $merchantKey = $this->configItem['merchantTestKey'];
            $merchantSalt = $this->configItem['merchantTestSalt'];
        } else {
            $merchantKey = $this->configItem['merchantLiveKey'];
            $merchantSalt = $this->configItem['merchantLiveSalt'];
        }

        $responseHash = $requestData['hash'];
        $keyString = $merchantKey . '|' . $requestData['txnid'] . '|' . $requestData['amount'] . '|' . $requestData['productinfo'] . '|' . $requestData['firstname'] . '|' . $requestData['email'] . '|||||' . $requestData['udf5'] . '|||||';
        $keyArray = explode("|", $keyString);
        $reverseKeyArray = array_reverse($keyArray);
        $reverseKeyString = implode("|", $reverseKeyArray);
        $calcHashString = strtolower(hash('sha512', $merchantSalt . '|' . $requestData['status'] . '|' . $reverseKeyString));

        // Check if status is success
        if ($requestData['status'] == 'success' and $responseHash == $calcHashString) {
            return [
                'status'    => 'success',
                'order_id'  => $requestData['order_id'],
                'txn_id'    => $requestData['txnid'],
                'amount'    => $requestData['amount'],
                'raw_Data' => $requestData
            ];
        } else {
            return [
                'status' => 'failed',
                'order_id'  => $requestData['order_id'],
                'txn_id'    => $requestData['txnid'],
                'amount'    => $requestData['amount'],
                'raw_Data' => $requestData
            ];
        }
    }
}
