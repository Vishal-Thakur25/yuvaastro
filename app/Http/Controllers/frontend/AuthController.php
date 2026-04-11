<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\UserModel\UserDeviceDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Session\Session;
use App\services\SmsService;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function logout(Request $request)
    {
        $session = new Session();
        $userId = null;

        try {
            $authUser = authcheck();
            $userId = $authUser['id'] ?? null;

            if ($userId) {
                $userDeviceDetail = UserDeviceDetail::where('userId', $userId)->first();
                if ($userDeviceDetail) {
                    $userDeviceDetail->subscription_id_web = null;
                    $userDeviceDetail->fcmToken = null;
                    $userDeviceDetail->updated_at = Carbon::now();
                    $userDeviceDetail->save();
                }
            }

            $session->remove('token');
            $session->remove('astrotoken');
            $session->remove('referrel_token');
            $session->migrate(true);

            return response()->json([
                'message' => 'Logout User Successfully',
                'status' => 200,
            ], 200);
        } catch (\Throwable $e) {
            Log::error('Frontend logout failed', [
                'message' => $e->getMessage(),
                'user_id' => $userId ?? null,
            ]);

            $session->remove('token');
            $session->remove('astrotoken');
            $session->remove('referrel_token');

            return response()->json([
                'message' => 'Logout User Successfully',
                'status' => 200,
            ], 200);
        }
    }

    public function userLogin(Request $request)
    {

       return view('frontend.pages.user-login');
    }


    public function verifyOTL(Request $request)
    {
        if(!empty($request->fromWeb)) {
            
            $countryCode = !empty($request->countryCode) ? $request->countryCode : '+91';
            $session = new Session();
            $reftoken = $session->get('referrel_token');
            
            $userController = new \App\Http\Controllers\API\User\UserController();

            if (!empty($request->isGoogleLogin)) {
                $loginReq = new Request([
                    'email' => $request->email,
                    'name' => $request->name,
                    'countryCode' => $countryCode,
                    'country'=> $countryCode == '+91' ? 'india' : $request->country,
                    'referral_token' => $reftoken,
                    'roleId' => 3,
                ]);

                \Illuminate\Support\Facades\Log::info('Google Login Internal Request: ', $loginReq->all());

                $loginRes = $userController->loginAppUser($loginReq);
                $login = json_decode($loginRes->getContent(), true);

                \Illuminate\Support\Facades\Log::info('Google Login Internal Response: ', (array)$login);

                if($login['status'] == 200){
                    $session = new Session();
                    $session->set('token',$login['token']);
                    return response()->json([
                        'status' => 200,
                        'message' => "Login Successfully",
                    ], 200);
                }else{
                    return response()->json([
                        'status' => 400,
                        'message' => $login['error']['email'][0] ?? $login['message'] ?? 'Login failed',
                    ], 400);
                }

            } else {
                $countryCode = ltrim($request->countryCode, '+');
                $fullMobile = (string)$countryCode.$request->contactNo;
                
                $smsService = new SmsService();
                $result = $smsService->verifyOtp($fullMobile, $request->otp);

                if ($result['success']) {
                    $loginReq = new Request([
                        'contactNo' => $request->contactNo,
                        'countryCode' => $countryCode,
                        'country'=> ($countryCode == '91' || $countryCode == '+91') ? 'india' : $request->country,
                        'referral_token' => $reftoken,
                        'roleId' => 3,
                    ]);

                \Illuminate\Support\Facades\Log::info('OTP Login Internal Request: ', $loginReq->all());

                $loginRes = $userController->loginAppUser($loginReq);
                $login = json_decode($loginRes->getContent(), true);
                
                \Illuminate\Support\Facades\Log::info('OTP Login Internal Response: ', (array)$login);

                if($login['status'] == 200){
                    $session = new Session();
                    $session->set('token',$login['token']);
                    return response()->json([
                        'status' => 200,
                        'message' => "Login Successfully",
                    ], 200);
                }else{
                    return response()->json([
                        'status' => 400,
                        'message' => $login['error']['contactNo'][0] ?? $login['message'] ?? 'Login failed',
                    ], 400);
                }
                }else {
                    // Log or handle error
                    return response()->json([
                        'status' => 400,
                        'message' => $result['message'],
                        'details' => $result['data'] ?? null
                    ], 400);
                }
            }
                
        } 

    }


}
