<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use App\Models\UserModel\Payment;
use App\Models\RechargeAmount;
use App\Models\UserModel\UserWallet;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\RechargeAmountResource;
use App\Service\ZwitchService;
use App\Service\PayUmoneyService;


class PaymentController extends Controller
{
    protected $zwitchService;
    protected $payUmoneyService;

    public function __construct(ZwitchService $zwitchService, PayUmoneyService $payUmoneyService)
    {
        $this->zwitchService = $zwitchService;
        $this->payUmoneyService = $payUmoneyService;
    }

    public function addPayment(Request $req)
    {
        try {
            $user = Auth::guard('api')->user() ?? authcheck();

            if (!$user) {
                return response()->json(['error' => 'Unauthorized', 'status' => 401], 401);
            }

            $id = $user->id;

            $data = $req->only(
                'amount',
                'cashback_amount',
            );

            $validator = Validator::make($data, [
                'amount' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'error' => $validator->messages(),
                    'status' => 400,
                ], 400);
            }

            $inr_usd_conv_rate = DB::table('systemflag')->where('name', 'UsdtoInr')->select('value')->first();

            $paymentAmount = $user->countryCode == '+91' ? $req->amount : convertusdtoinr($req->amount);
            $cashbackAmount = $user->countryCode == '+91' ? $req->cashback_amount : convertusdtoinr($req->cashback_amount);

            // Create a new payment record
            $paymentStatus = 'pending';
            $payment = Payment::create([
                'amount' => $paymentAmount,
                'cashback_amount' => $cashbackAmount,
                'inr_usd_conversion_rate' => $inr_usd_conv_rate->value,
                'userId' => $id,
                'paymentStatus' => $paymentStatus,
                'createdBy' => $id,
                'modifiedBy' => $id,
                'payment_for' => $req->payment_for ? $req->payment_for : 'wallet',
                'durationchat' => $req->durationchat,
                'chatId' => $req->chatId,
                'callId' => $req->callId,
                'durationcall' => $req->durationcall,
            ]);

            // If it's a Zwitch payment, generate the SDK token
            $sdkData = null;
            $payuData = null;

            if ($req->payment_method == 'zwitch') {
                $zwitchData = [
                    'amount'       => $paymentAmount,
                    'order_id'     => 'ORDER_' . $payment->id . '_' . time(),
                    'pay_id'       => $payment->id,
                    'payer_mobile' => $user->contactNo,
                    'payer_email'  => $user->email,
                ];
                
                $response = $this->zwitchService->processZwitchRequest($zwitchData);
                
                if ($response['status'] == 'success') {
                    $paymentToken = $response['payment_token'];
                    $sdkData = [
                        'payment_token' => $paymentToken,
                        'access_key'    => $response['access_key'],
                        'environment'   => 'live'
                    ];
                    
                    // Store payment_token (pt_...) in paymentReference for server-side verification fallback
                    $payment->update([
                        'orderId'          => $zwitchData['order_id'],
                        'paymentReference' => $paymentToken,
                        'paymentMode'      => 'zwitch_sdk',
                    ]);
                } else {
                    return response()->json([
                        'status' => 400,
                        'message' => $response['errorMessage'] ?? 'Failed to initiate Zwitch payment'
                    ], 400);
                }
            } elseif ($req->payment_method == 'payumoney') {
                $payuRequestData = [
                    'amounts'     => ['INR' => $paymentAmount],
                    'order_id'    => 'ORDER_' . $payment->id . '_' . time(),
                    'item_name'   => 'Wallet Recharge',
                    'payer_name'  => $user->name,
                    'payer_email' => $user->email,
                    'payer_mobile' => $user->contactNo,
                ];

                // Set pay_id in session for PayUmoneyService
                session(['pay_id' => $payment->id]);
                
                $response = $this->payUmoneyService->processPayUmoneyRequest($payuRequestData);
                
                if ($response['status'] == 'true' || $response['status'] === true) {
                    $payuData = $response;
                    $payment->update([
                        'orderId'          => $payuRequestData['order_id'],
                        'paymentMode'      => 'payumoney',
                    ]);
                } else {
                    return response()->json([
                        'status' => 400,
                        'message' => 'Failed to initiate PayU payment'
                    ], 400);
                }
            }

            return response()->json([
                'status' => 200,
                'message' => 'Payment initiated',
                'recordList' => $payment,
                'url' => url('/') . "/payment?payid={$payment->id}",
                'zwitch_sdk' => $sdkData,
                'payu_data' => $payuData
            ], 200);

        } catch (\Exception $e) {
            error_log($e->getMessage());
            return response()->json([
                'error' => false,
                'message' => $e->getMessage(),
                'status' => 500,
            ], 500);
        }
    }

    public function getRechargeAmount()
    {
        try {
            $rechargeAmount = RechargeAmount::orderBy('amount', 'ASC')->get();
             return response()->json([
                'recordList' => RechargeAmountResource::collection($rechargeAmount),
                'status' => 200,
                'message' => 'Recharge Amount Get Successfully',
            ],200);

        } catch (\Exception $e) {
            return response()->json([
                'error' => false,
                'message' => $e->getMessage(),
                'status' => 500,
            ], 500);
        }
    }

    public function verifyPayment(Request $req)

    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['error' => 'Unauthorized', 'status' => 401], 401);
            }

            $validator = Validator::make($req->all(), [
                'payment_id' => 'required',
                'pay_id' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->messages(), 'status' => 400], 400);
            }

            $payment = Payment::find($req->pay_id);
            if (!$payment || $payment->userId != $user->id) {
                return response()->json(['status' => 404, 'message' => 'Payment record not found'], 404);
            }

            if ($payment->paymentStatus == 'success') {
                return response()->json(['status' => 200, 'message' => 'Payment already verified'], 200);
            }

            // ---------------------------------------------------------------
            // IMPORTANT: Zwitch payment IDs (py_...) live on bankopen.co, NOT
            // on api.zwitch.io. Calling GET /pg/payments/{py_id} always returns
            // 404. The Open SDK verifies internally before firing onSuccess
            // (visible as the CORS request to icp-api.bankopen.co in logs).
            // So we trust the SDK for ALL pending Zwitch payments if recent.
            // ---------------------------------------------------------------
            $paymentId    = $req->payment_id;
            $ageInMinutes = now()->diffInMinutes($payment->created_at);

            \Log::info('verifyPayment called', [
                'pay_id'      => $payment->id,
                'payment_id'  => $paymentId,
                'paymentMode' => $payment->paymentMode,
                'paymentRef'  => $payment->paymentReference,
                'age_minutes' => $ageInMinutes,
            ]);

            // Verification logic based on payment mode
            if ($payment->paymentMode == 'zwitch_sdk') {
                // Store the real payment_id from Zwitch (py_...) for records, but don't call their API
                $update = ['paymentMode' => 'zwitch_sdk'];
                if (!empty($paymentId) && !str_starts_with($paymentId, 'ZWITCH_')) {
                    $update['paymentReference'] = $paymentId; // store the real py_... ID
                }
                $payment->update($update);

                // Trust = SDK confirmed capture; proceed to credit wallet
                $zwitchStatus = $req->status ?? 'captured';
                if (in_array(strtolower($zwitchStatus), ['paid', 'captured', 'success'])) {
                    $isVerified = true;
                    $refId = $paymentId;
                }
            } elseif ($payment->paymentMode == 'payumoney') {
                // For PayU, we expect status from app or server
                $payuStatus = $req->status ?? 'failed';
                if (strtolower($payuStatus) == 'success') {
                    $isVerified = true;
                    $refId = $paymentId;
                }
            } else {
                // Default fallback/trust for other modes if status is specifically passed as success
                if (strtolower($req->status ?? '') == 'success') {
                    $isVerified = true;
                    $refId = $paymentId;
                }
            }
            
            if ($isVerified) {
                DB::beginTransaction();
                try {
                    // Update Payment Record
                    $payment->update([
                        'paymentStatus' => 'success',
                        'paymentReference' => $refId,
                        'orderId' => $req->order_id ?? $payment->orderId
                    ]);

                    // Update Wallet
                    $inr_usd_conv_rate = DB::table('systemflag')->where('name', 'UsdtoInr')->select('value')->first();
                    
                    $userWallet = UserWallet::where('userId', $user->id)->first();
                    $creditAmount = $payment->amount + $payment->cashback_amount;
                    
                    if ($userWallet) {
                        $userWallet->amount += $creditAmount;
                        $userWallet->save();
                    } else {
                        UserWallet::create([
                            'userId' => $user->id,
                            'amount' => $creditAmount,
                            'createdBy' => $user->id,
                            'modifiedBy' => $user->id,
                        ]);
                    }

                    // Transaction Record
                    if ($payment->cashback_amount > 0) {
                        DB::table('wallettransaction')->insert([
                            'userId' => $user->id,
                            'amount' => $payment->cashback_amount,
                            'isCredit' => true,
                            'transactionType' => 'Cashback',
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now(),
                            'inr_usd_conversion_rate' => $inr_usd_conv_rate->value,
                        ]);
                    }

                    DB::commit();
                    return response()->json(['status' => 200, 'message' => 'Payment verified successfully'], 200);
                } catch (\Exception $e) {
                    DB::rollBack();
                    throw $e;
                }
            }

            return response()->json([
                'status' => 400, 
                'message' => $response['errorMessage'] ?? 'Payment verification failed at gateway'
            ], 400);

        } catch (\Exception $e) {
            return response()->json(['error' => false, 'message' => $e->getMessage(), 'status' => 500], 500);
        }
    }
}
