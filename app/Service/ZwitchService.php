<?php

namespace App\Service;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ZwitchService
{
    public function processZwitchRequest($request)
    {
        try {
            // Fetch credentials from DB config
            $configData   = getConfig();
            $zwitchConfig = $configData['techAppConfig']['payments']['gateway_configuration']['zwitch'] ?? [];

            $accessKey = trim($zwitchConfig['accessKey'] ?? '');
            $apiSecret = trim($zwitchConfig['apiSecret'] ?? '');

            if (empty($accessKey) || empty($apiSecret)) {
                return [
                    'status'       => 'error',
                    'errorMessage' => 'Access Key or API Secret missing.'
                ];
            }

            $amount        = $request['amount'] ?? 0;
            $payId         = $request['pay_id'] ?? null;
            // Use DB pay_id for a guaranteed-unique merchant_reference_id, avoiding 422 duplicates
            $orderId       = $payId ? 'ORDER_' . $payId . '_' . time() : ($request['order_id'] ?? ('ORDER_' . uniqid()));
            $email         = $request['payer_email'] ?? 'customer@example.com';
            $contactNumber = $request['payer_mobile'] ?? '9999999999';
            $currency      = $zwitchConfig['currency'] ?? 'INR';

            // LIVE MODE - hardcoded, bypassing DB testMode flag
            $url = 'https://api.zwitch.io/v1/pg/payment_token';

            Log::info('Zwitch Initiation (LIVE)', ['url' => $url, 'order_id' => $orderId, 'amount' => $amount]);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessKey . ':' . $apiSecret,
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json'
            ])->timeout(15)->post($url, [
                'amount'                => (string) number_format((float)$amount, 2, '.', ''),
                'currency'              => $currency,
                'merchant_reference_id' => $orderId,
                'customer' => [
                    'email_id'       => $email,
                    'contact_number' => $contactNumber,
                ]
            ]);

            $responseData = $response->json();

            if ($response->successful() && isset($responseData['id'])) {
                return [
                    'status'        => 'success',
                    'payment_token' => $responseData['id'],
                    'access_key'    => $accessKey,
                    'order_id'      => $orderId,
                    'amount'        => $amount,
                    'pay_id'        => $payId
                ];
            }

            Log::error('Zwitch Initiation Failed', [
                'status'   => $response->status(),
                'response' => $responseData,
                'url'      => $url
            ]);

            return [
                'status'        => 'error',
                'paymentOption' => 'zwitch',
                'errorMessage'  => ($responseData['message'] ?? 'Payment gateway connection failed') . ' (Status: ' . $response->status() . ')'
            ];

        } catch (\Exception $e) {
            Log::error('Zwitch Top Level Exception', ['message' => $e->getMessage()]);
            return [
                'status'       => 'error',
                'errorMessage' => 'System Error: ' . $e->getMessage()
            ];
        }
    }

    public function verifyZwitchPayment($paymentId)
    {
        try {
            $configData   = getConfig();
            $zwitchConfig = $configData['techAppConfig']['payments']['gateway_configuration']['zwitch'] ?? [];

            $accessKey = trim($zwitchConfig['accessKey'] ?? '');
            $apiSecret = trim($zwitchConfig['apiSecret'] ?? '');

            // LIVE MODE - hardcoded, bypassing DB testMode flag
            $url = 'https://api.zwitch.io/v1/pg/payments/' . $paymentId;

            Log::info('Zwitch Verify Payment (LIVE)', ['url' => $url, 'payment_id' => $paymentId]);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessKey . ':' . $apiSecret,
                'Accept'        => 'application/json'
            ])->get($url);

            $responseData = $response->json();
            Log::info('Zwitch Verify Response', ['http_status' => $response->status(), 'data' => $responseData]);

            if ($response->successful()) {
                return ['status' => 'success', 'data' => $responseData];
            }

            Log::error('Zwitch Verification Failed', [
                'http_status' => $response->status(),
                'response'    => $responseData
            ]);

            return [
                'status'       => 'error',
                'errorMessage' => $responseData['message'] ?? 'Verification failed (HTTP ' . $response->status() . ')'
            ];

        } catch (\Exception $e) {
            Log::error('Zwitch Verify Exception', ['message' => $e->getMessage()]);
            return ['status' => 'error', 'errorMessage' => $e->getMessage()];
        }
    }

    /**
     * Verify payment using the payment_token (pt_...) stored in the DB.
     * Used as fallback when the mobile app sends a fake payment_id.
     * Queries /pg/payment_token/{token} to retrieve payment details.
     */
    public function verifyByPaymentToken($paymentToken)
    {
        try {
            $configData   = getConfig();
            $zwitchConfig = $configData['techAppConfig']['payments']['gateway_configuration']['zwitch'] ?? [];

            $accessKey = trim($zwitchConfig['accessKey'] ?? '');
            $apiSecret = trim($zwitchConfig['apiSecret'] ?? '');

            // LIVE MODE - query the payment_token endpoint to get payment details
            $url = 'https://api.zwitch.io/v1/pg/payment_token/' . $paymentToken;

            Log::info('Zwitch Verify By Token (LIVE)', ['url' => $url, 'token' => $paymentToken]);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessKey . ':' . $apiSecret,
                'Accept'        => 'application/json'
            ])->get($url);

            $responseData = $response->json();
            Log::info('Zwitch Token Response', ['http_status' => $response->status(), 'data' => $responseData]);

            if ($response->successful()) {
                // The payment_token response contains payment info including status
                // Map it to the same format as verifyZwitchPayment
                $paymentData = $responseData;
                // If the token response has a nested payment object, use it
                if (isset($responseData['payment'])) {
                    $paymentData = $responseData['payment'];
                }
                return ['status' => 'success', 'data' => $paymentData];
            }

            Log::error('Zwitch Token Verification Failed', [
                'http_status' => $response->status(),
                'response'    => $responseData
            ]);

            return [
                'status'       => 'error',
                'errorMessage' => $responseData['message'] ?? 'Token verification failed (HTTP ' . $response->status() . ')'
            ];

        } catch (\Exception $e) {
            Log::error('Zwitch Token Verify Exception', ['message' => $e->getMessage()]);
            return ['status' => 'error', 'errorMessage' => $e->getMessage()];
        }
    }
}
