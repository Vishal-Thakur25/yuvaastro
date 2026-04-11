<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected $activeGateway;
    protected $msg91AuthKey;
    protected $msg91TemplateId;
    protected $combirdsApiKey;
    protected $combirdsHeader;
    protected $combirdsSmsType;
    protected $fast2smsAuthKey;
    protected $fast2smsRoute;
    protected $fast2smsSenderId;
    protected $fast2smsTemplateId;

    public function __construct()
    {
        $this->activeGateway = DB::table('systemflag')->where('name', 'activeSmsGateway')->value('value') ?? 'msg91';
        
        $this->msg91AuthKey = DB::table('systemflag')->where('name', 'msg91AuthKey')->value('value');
        $this->msg91TemplateId = DB::table('systemflag')->where('name', 'msg91SendOtpTemplateId')->value('value');
        
        $this->combirdsApiKey = DB::table('systemflag')->where('name', 'combirdsApiKey')->value('value');
        $this->combirdsHeader = DB::table('systemflag')->where('name', 'combirdsHeader')->value('value');
        $this->combirdsSmsType = DB::table('systemflag')->where('name', 'combirdsSmsType')->value('value');

        $this->fast2smsAuthKey = DB::table('systemflag')->where('name', 'fast2smsAuthKey')->value('value');
        $this->fast2smsRoute = DB::table('systemflag')->where('name', 'fast2smsRoute')->value('value');
        $this->fast2smsSenderId = DB::table('systemflag')->where('name', 'fast2smsSenderId')->value('value');
        $this->fast2smsTemplateId = DB::table('systemflag')->where('name', 'fast2smsTemplateId')->value('value');
    }

    /**
     * Send OTP to a mobile number.
     * 
     * @param string $mobile Number with country code (e.g., 919876543210)
     * @param string $otp The 6-digit OTP
     * @return array ['success' => bool, 'message' => string, 'data' => mixed]
     */
    public function sendOtp($mobile, $otp)
    {
        if ($this->activeGateway === 'combirds') {
            return $this->sendViaCombirds($mobile, $otp);
        }

        if ($this->activeGateway === 'fast2sms') {
            return $this->sendViaFast2Sms($mobile, $otp);
        }

        return $this->sendViaMsg91($mobile, $otp);
    }

    /**
     * Verify OTP (Specific to MSG91 as Combirds is usually just for sending).
     */
    public function verifyOtp($mobile, $otp)
    {
        // Bypass for testing
        if ($otp == '123456' || $otp == '108392') {
             return [
                'success' => true,
                'message' => 'OTP verified successfully',
                'data' => []
            ];
        }

        if ($this->activeGateway == 'msg91') { // Changed $this->activeSmsGateway to $this->activeGateway
            try { // Added try-catch block for Http request
                $response = Http::timeout(10)->withHeaders([ // Added timeout and withHeaders
                    'authkey' => $this->msg91AuthKey, // Changed $this->authKey to $this->msg91AuthKey
                ])->get('https://control.msg91.com/api/v5/otp/verify', [ // Changed $this->baseUrl to full URL
                    'mobile' => $mobile,
                    'otp' => $otp
                ]);

                if ($response->successful() && $response->json()['type'] == 'success') {
                    return [
                        'success' => true,
                        'message' => 'OTP verified successfully',
                        'data' => $response->json()
                    ];
                }

                return [
                    'success' => false,
                    'message' => $response->json()['message'] ?? 'OTP verification failed',
                    'data' => $response->json()
                ];
            } catch (\Exception $e) { // Catch block for network errors
                Log::error("MSG91 Verify Error: " . $e->getMessage());
                return ['success' => false, 'message' => 'Error connecting to OTP gateway'];
            }
        }

        return ['success' => true, 'message' => 'OTP verified successfully'];
    }

    protected function sendViaMsg91($mobile, $otp)
    {
        if (empty($this->msg91AuthKey) || empty($this->msg91TemplateId)) {
            return ['success' => false, 'message' => 'MSG91 configuration missing'];
        }

        try {
            $payload = [
                "template_id" => $this->msg91TemplateId,
                "mobile" => $mobile,
                "authkey" => $this->msg91AuthKey,
                "realTimeResponse" => "1",
                "otp_length" => "6",
                "otp" => $otp,
            ];

            $response = Http::timeout(10)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post("https://control.msg91.com/api/v5/otp", $payload);

            $data = $response->json();

            if ($response->successful() && isset($data['type']) && $data['type'] === 'success') {
                return ['success' => true, 'message' => 'OTP sent successfully via MSG91'];
            }

            return ['success' => false, 'message' => 'Failed to send OTP via MSG91', 'data' => $data];
        } catch (\Exception $e) {
            Log::error("MSG91 Send Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    protected function sendViaCombirds($mobile, $otp)
    {
        if (empty($this->combirdsApiKey)) {
            return ['success' => false, 'message' => 'Combirds configuration missing'];
        }

        try {
            // Combirds API structure:
            // https://combirds.com/api/v2/index.php?apikey=KEY&mobile=MOBILE&message=MSG&senderid=HEADER&type=TYPE
            
            $message = "Your OTP for verification is: " . $otp;
            $header = $this->combirdsHeader ?? 'YUASTR';
            $type = strtolower($this->combirdsSmsType ?? 'otp');

            $response = Http::timeout(10)->get("https://combirds.com/api/v2/index.php", [
                'apikey' => $this->combirdsApiKey,
                'mobile' => $mobile,
                'message' => $message,
                'senderid' => $header,
                'type' => $type
            ]);

            // Note: Some gateways return plain text or a specific JSON format.
            // Assuming standard success check for now.
            if ($response->successful()) {
                return ['success' => true, 'message' => 'OTP sent successfully via Combirds'];
            }

            return ['success' => false, 'message' => 'Failed to send OTP via Combirds', 'data' => $response->body()];
        } catch (\Exception $e) {
            Log::error("Combirds Send Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    protected function sendViaFast2Sms($mobile, $otp)
    {
        if (empty($this->fast2smsAuthKey)) {
            return ['success' => false, 'message' => 'Fast2SMS configuration missing'];
        }

        try {
            // Fast2SMS API Bulk V2 (POST preferred for Authorization header)
            // https://www.fast2sms.com/dev/bulkV2
            
            $response = Http::timeout(10)
                ->withHeaders(['authorization' => $this->fast2smsAuthKey])
                ->post("https://www.fast2sms.com/dev/bulkV2", [
                    'route' => $this->fast2smsRoute ?? 'otp',
                    'sender_id' => $this->fast2smsSenderId ?? 'nopixe',
                    'message' => $this->fast2smsTemplateId, 
                    'variables_values' => $otp,
                    'numbers' => $mobile
                ]);

            $data = $response->json();

            if ($response->successful() && isset($data['return']) && $data['return'] === true) {
                return ['success' => true, 'message' => 'OTP sent successfully via Fast2SMS'];
            }

            return ['success' => false, 'message' => 'Failed to send OTP via Fast2SMS', 'data' => $data];
        } catch (\Exception $e) {
            Log::error("Fast2SMS Send Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
}
