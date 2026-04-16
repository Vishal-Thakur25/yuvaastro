<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ShiprocketService
{
    private $baseUrl = 'https://apiv2.shiprocket.in/v1/external';
    private $token;

    public function __construct()
    {
        $this->token = $this->getToken();
    }

    /**
     * Authenticate and get Token
     */
    private function getToken()
    {
        try {
            $email = systemflag('shiprocketEmail');
            $password = systemflag('shiprocketPassword');

            if (!$email || !$password || $email == 'YOUR_SHIPROCKET_EMAIL') {
                return null;
            }

            $response = Http::post($this->baseUrl . '/auth/login', [
                'email' => $email,
                'password' => $password,
            ]);

            if ($response->successful()) {
                return $response->json()['token'];
            }
            
            Log::error('Shiprocket Login Failed: ' . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error('Shiprocket Login Exception: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Create Order in Shiprocket
     */
    public function createOrder($order, $address)
    {
        if (!$this->token) {
            return ['success' => false, 'message' => 'Shiprocket Token Missing or Invalid'];
        }

        try {
            $product = DB::table('astromall_products')->where('id', $order->productId)->first();
            $user = DB::table('users')->where('id', $order->userId)->first();

            // Fetch names for IDs to avoid 'mobile number missing' or 'incomplete address' issues in Shiprocket
            $cityName = DB::table('cities')->where('id', $address->city)->value('name') ?: ($address->city ?: 'Unknown');
            $stateName = DB::table('states')->where('id', $address->state)->value('name') ?: ($address->state ?: 'Unknown');
            $countryName = DB::table('countries')->where('id', $address->country)->value('nicename') ?: ($address->country ?? 'India');

            $items = [[
                'name' => $product->name,
                'sku' => 'PROD-' . ($product->id ?? $order->productId),
                'units' => (int)($order->quantity ?? 1),
                'selling_price' => (float)($order->payableAmount ?? 0),
                'discount' => (float)($order->coupon_discount_amount ?? 0),
                'tax' => 0,
                'hsn' => '',
            ]];

            $payload = [
                'order_id' => 'ORD-' . $order->id,
                'order_date' => Carbon::parse($order->created_at)->format('Y-m-d H:i'),
                'pickup_location' => systemflag('shiprocketPickupLocation') ?: 'Primary',
                'billing_customer_name' => $address->name,
                'billing_last_name' => '',
                'billing_address' => $address->flatNo . ' ' . $address->locality,
                'billing_address_2' => $address->landmark ?: '',
                'billing_city' => $cityName,
                'billing_pincode' => (int)$address->pincode,
                'billing_state' => $stateName,
                'billing_country' => $countryName,
                'billing_email' => $user->email ?? 'customer@yuvaastro.com',
                'billing_phone' => $address->phoneNumber,
                'shipping_is_billing' => true,
                'shipping_customer_name' => $address->name,
                'shipping_last_name' => '',
                'shipping_address' => $address->flatNo . ' ' . $address->locality,
                'shipping_address_2' => $address->landmark ?: '',
                'shipping_city' => $cityName,
                'shipping_pincode' => (int)$address->pincode,
                'shipping_state' => $stateName,
                'shipping_country' => $countryName,
                'shipping_email' => $user->email ?? 'customer@yuvaastro.com',
                'shipping_phone' => $address->phoneNumber,
                'order_items' => $items,
                'payment_method' => 'Prepaid',
                'sub_total' => (float)($order->totalPayable ?? $order->payableAmount),
                'length' => 10,
                'breadth' => 10,
                'height' => 10,
                'weight' => 0.5,
            ];

            $response = Http::withToken($this->token)->post($this->baseUrl . '/orders/create/adhoc', $payload);
            $data = $response->json();

            if ($response->successful()) {
                Log::info('Shiprocket Create Order Success Response: ' . json_encode($data));
                DB::table('order_request')->where('id', $order->id)->update([
                    'shiprocket_order_id' => $data['order_id'] ?? ($data['id'] ?? null),
                    'shiprocket_shipment_id' => $data['shipment_id'] ?? null,
                    'tracking_status' => 'Order Created'
                ]);
                return ['success' => true, 'data' => $data];
            }

            Log::error('Shiprocket Create Order Failed: ' . $response->body() . ' | Payload: ' . json_encode($payload));
            return ['success' => false, 'message' => $data['message'] ?? 'API Error'];
        } catch (\Exception $e) {
            Log::error('Shiprocket Create Order Exception: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Get Tracking details by AWB
     */
    public function getTracking($awbCode)
    {
        if (!$this->token) return null;

        try {
            $response = Http::withToken($this->token)->get($this->baseUrl . '/courier/track/awb/' . $awbCode);
            return $response->json();
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Generate and Get Label URL
     */
    public function getLabel($shipmentId)
    {
        if (!$this->token) return null;

        try {
            $response = Http::withToken($this->token)->post($this->baseUrl . '/courier/generate/label', [
                'shipment_id' => [$shipmentId]
            ]);

            if ($response->successful()) {
                return $response->json()['label_url'];
            }
            return null;
        } catch (\Exception $e) {
            return null;
        }
    }
}
