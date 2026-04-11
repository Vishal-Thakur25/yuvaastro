<?php

namespace App\Http\Controllers\API\User;

use App\AgoraToken\RtmTokenBuilder;
use App\AgoraToken\RtcTokenBuilder;
use App\AgoraToken\RtmTokenBuilder2;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;


use App\services\ZegoCloudService;

class TokenGeneratorController extends Controller
{
    protected $zegoApi;

    public function __construct(ZegoCloudService $zegoApi)
    {
        $this->zegoApi = $zegoApi;
    }

    #Old Way Of Rtm Token
    public function generateToken(Request $req)
    {
        try {
            $privilegeExpiredTs = Carbon::now()->timestamp + 7200;
            $rtmTokenController = new RtmTokenBuilder;
            $rtmToken = $rtmTokenController->buildToken($req->appID, $req->appCertificate, $req->user, $privilegeExpiredTs);

            return response()->json([
                'rtmToken' => $rtmToken,
                'status' => 200,
            ], 200);
        } catch (\Exception$e) {
            return response()->json([
                'message' => $e->getMessage(),
                'status' => 500,
            ], 500);
        }
    }


    #New Way Of Rtm Token

    public function generateRtmToken(Request $req)
    {
        try {
            $privilegeExpiredTs = Carbon::now()->timestamp + 7200;
            $rtmTokenController = new RtmTokenBuilder2;
            $rtmToken = $rtmTokenController->buildToken($req->appID, $req->appCertificate, $req->user, $privilegeExpiredTs);
                // dd($rtmToken);
            return response()->json([
                'rtmToken' => $rtmToken,
                'status' => 200,
            ], 200);
        } catch (\Exception$e) {
            return response()->json([
                'message' => $e->getMessage(),
                'status' => 500,
            ], 500);
        }
    }

    public function generateRtcToken(Request $req)
    {
        try {
            if (!$req->appID || !$req->appCertificate) {
                return response()->json([
                    'message' => 'Agora App ID or Certificate is missing in the request.',
                    'status' => 500,
                ], 500);
            }

            $privilegeExpiredTs = Carbon::now()->timestamp + 7200;
            $rtcTokenController = new RtcTokenBuilder;
            $rtcToken = $rtcTokenController->buildTokenWithUid($req->appID, $req->appCertificate, $req->channelName, $req->user, 1, $privilegeExpiredTs);

            if (!$rtcToken) {
                return response()->json([
                    'message' => 'Failed to generate Agora token. Check credentials and parameters.',
                    'status' => 500,
                ], 500);
            }

            return response()->json([
                'rtcToken' => $rtcToken,
                'status' => 200,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'status' => 500,
            ], 500);
        }
    }

    public function generateZegoToken(Request $req)
    {
        try {
            if (!$req->userId) {
                return response()->json([
                    'message' => 'Zego user ID is missing.',
                    'status' => 500,
                ], 500);
            }

            $token = $this->zegoApi->generateToken($req->userId);

            if (!$token) {
                return response()->json([
                    'message' => 'Failed to generate Zego token.',
                    'status' => 500,
                ], 500);
            }

            return response()->json([
                'token' => $token,
                'status' => 200,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'status' => 500,
            ], 500);
        }
    }
}
