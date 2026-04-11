<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use App\Models\Puja;
use App\Models\Pujafaq;
use Illuminate\Http\Request;
use App\Models\PujaCategory;
use App\Models\PujaSubCategory;
use App\Models\UserModel\Payment;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Pujapackage;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Session\Session as HttpSession;
use Illuminate\Support\Facades\Cache;
use App\Models\ProfileBoost;
use App\Models\ProfileBoosted;
use App\Models\PujaOrder;
use App\Models\UserModel\User;

class PujaController extends Controller
{
    public function getPujaCategory(Request $request)
    {
        try {
            $pujaCategory = PujaCategory::where('isActive', 1)->orderBy('sequence', 'ASC')->get();

            // Convert image paths to full URL
            foreach ($pujaCategory as $category) {
                if ($category->image) {
                    $category->image = asset($category->image);
                }
            }

            return response()->json([
                'recordList' => $pujaCategory,
                'status' => 200
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => false,
                'message' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }



    public function getPujaSubCategory(Request $request)
    {
        try {

            $data = $request->only('category_id');
            $validator = Validator::make($data, [
                'category_id' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->messages(), 'status' => 400], 400);
            }
            $activeCategoryIds = PujaCategory::where('isActive', 1)->pluck('id');
            $pujaSubCategory = PujaSubCategory::where('category_id', $request->category_id)
                ->whereIn('category_id', $activeCategoryIds)
                ->where('isActive', 1)
                ->get();

            return response()->json([
                'recordList' => $pujaSubCategory,
                'status' => 200
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => false,
                'message' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }

    public function getPujaList(Request $request)
    {
        try {
            $currentDatetime = \Carbon\Carbon::now();
            $activeCategoryIds = PujaCategory::where('isActive', 1)->pluck('id');
            $activeSubCategoryIds = PujaSubCategory::where('isActive', 1)->pluck('id');

            // Upcoming puja fetch
            $query = Puja::where('puja_status', 1)
                ->where('created_by', 'admin')
                ->whereIn('category_id', $activeCategoryIds);

            if ($request->category_id) {
                $query->where('category_id', $request->category_id);
            }

            $Pujalist = $query->where(function ($query) use ($activeSubCategoryIds) {
                    $query->whereNull('sub_category_id')
                        ->orWhereIn('sub_category_id', $activeSubCategoryIds);
                })
                ->where(function ($query) use ($currentDatetime) {
                    $query->where('puja_end_datetime', '>=', $currentDatetime)
                        ->orWhereNull('puja_end_datetime');
                })
                ->whereRaw('(puja_start_datetime IS NULL OR puja_end_datetime IS NULL OR puja_start_datetime != puja_end_datetime)')
                ->orderBy('sequence', 'ASC')
                ->get()
                ->filter(function ($puja) {
                    // Skip if start and end datetime are equal
                    if ($puja->puja_start_datetime && $puja->puja_end_datetime && $puja->puja_start_datetime == $puja->puja_end_datetime) {
                        return false;
                    }
                    return true;
                })
                ->map(function ($puja) {
                    $puja->packages = $puja->package(); // Assuming relation or method

                    // Convert puja_images paths to full URLs
                    if ($puja->puja_images && is_array($puja->puja_images)) {
                        $puja->puja_images = array_map(function ($image) {
                            return asset($image);
                        }, $puja->puja_images);
                    }

                    return $puja;
                });

            // Fallback if upcoming puja is empty
            if ($Pujalist->isEmpty()) {
                $fallbackQuery = Puja::where('puja_status', 1)
                    ->where('created_by', 'admin')
                    ->whereIn('category_id', $activeCategoryIds);

                if ($request->category_id) {
                    $fallbackQuery->where('category_id', $request->category_id);
                }

                $Pujalist = $fallbackQuery->where(function ($query) use ($activeSubCategoryIds) {
                        $query->whereNull('sub_category_id')
                            ->orWhereIn('sub_category_id', $activeSubCategoryIds);
                    })
                    ->whereRaw('(puja_start_datetime IS NULL OR puja_end_datetime IS NULL OR puja_start_datetime != puja_end_datetime)')
                    ->orderBy('sequence', 'ASC')
                    ->get()
                    ->filter(function ($puja) {
                        if ($puja->puja_start_datetime && $puja->puja_end_datetime && $puja->puja_start_datetime == $puja->puja_end_datetime) {
                            return false;
                        }
                        return true;
                    })
                    ->map(function ($puja) {
                        $puja->packages = $puja->package();

                        if ($puja->puja_images && is_array($puja->puja_images)) {
                            $puja->puja_images = array_map(function ($image) {
                                return asset($image);
                            }, $puja->puja_images);
                        }

                        return $puja;
                    });
            }

            return response()->json([
                'recordList' => $Pujalist,
                'status' => 200
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }



    public function getPujaDeatails(Request $request)
    {
        try {

            $data = $request->only('id');
            $validator = Validator::make($data, [
                'id' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->messages(), 'status' => 400], 400);
            }

            $activeCategoryIds = PujaCategory::where('isActive', 1)->pluck('id');
            $activeSubCategoryIds = PujaSubCategory::where('isActive', 1)->pluck('id');

            $PujaDetails = Puja::where('id', $request->id)
                ->whereIn('category_id', $activeCategoryIds)
                ->where(function ($query) use ($activeSubCategoryIds) {
                    $query->whereNull('sub_category_id')
                        ->orWhereIn('sub_category_id', $activeSubCategoryIds);
                })
                ->first();
            if ($PujaDetails) {
                $PujaDetails->packages = $PujaDetails->package();
            }


            return response()->json([
                'recordList' => $PujaDetails,
                'status' => 200
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => false,
                'message' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }


    #-------------------------------------------------------------------------------------------------------------------------------


    public function getPujafaq(Request $request)
    {
        try {
            $pujafaq = Pujafaq::all();

            return response()->json([
                'recordList' => $pujafaq,
                'status' => 200
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => false,
                'message' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }

    #-------------------------------------------------------------------------------------------------------------------------------------

    public function placedPujaOrder(Request $req)
    {

        try {

            if (!Auth::guard('api')->user()) {
                return response()->json(['error' => 'Unauthorized', 'status' => 401], 401);
            } else {
                $id = Auth::guard('api')->user()->id;
            }


            $data = $req->only(
                'pujaId',
                'orderAddressId',
                'packageId'

            );

            $validator = Validator::make($req->all(), [
                'pujaId' => 'required',
                'orderAddressId' => 'required',
                'puja_start_datetime' => 'nullable|date',
            ]);



            if ($validator->fails()) {
                DB::rollback();
                return response()->json([
                    'error' => $validator->messages(),
                    'status' => 400,
                ], 400);
            }

            // $user_country=User::where('id',$id)->where('country','India')->first();  // commented
            $user_country = User::where('id', $id)->where('countryCode', '+91')->first(); // added
            $inr_usd_conv_rate = DB::table('systemflag')->where('name', 'UsdtoInr')->select('value')->first();


            $gst_flag = DB::table('systemflag')->where('name', 'Gst')->first();
            $gst_percentage = $gst_flag ? (float)$gst_flag->value : 0;

            if ($req->packageId) {
                $Pujapackage = Pujapackage::findOrFail($req->packageId);
                $payableAmount = $Pujapackage->package_price;
                $payableAmount = $user_country ? $payableAmount : convertusdtoinr($payableAmount);
            } else {
                $payableAmount = (float)str_replace(',', '', $req->payableAmount);
            }

            $couponDiscount = 0;
            $couponAstrologerId = null;
            if ($req->coupon_code) {
                $couponAstro = DB::table('astrologers')
                    ->where('coupon_code', $req->coupon_code)
                    ->where('isDelete', false)
                    ->where('isVerified', 1)
                    ->first();
                if (!$couponAstro || $couponAstro->coupon_discount_percentage <= 0) {
                    return response()->json(['message' => 'Invalid or inactive coupon code', 'status' => 400], 400);
                }
                $couponDiscount = round($payableAmount * ($couponAstro->coupon_discount_percentage / 100), 2);
                $couponAstrologerId = $couponAstro->id;
            }

            $discountedBase = $payableAmount - $couponDiscount;
            $gstAmount = round($discountedBase * ($gst_percentage / 100), 2);
            $totalPayable = $discountedBase + $gstAmount;




            $req->merge([
                'payableAmount' => $payableAmount,
                'totalPayable' => $totalPayable,
                'gstAmount' => $gstAmount
            ]);
            $totalwalletchekpayable = $totalPayable;


            // commented by bhushan borse on 03 june 2025
            /*
            if($user_country){
                $req['payableAmount']=convertinrtousd($req['payableAmount']);
                $req['totalPayable']=convertinrtousd($req['totalPayable']);
            }
            */

            // $req['gstPercent'] =  $gstPercent;

            $wallet = DB::table('user_wallets')
                ->where('userId', '=', $id)
                ->get();

            // dd($wallet[0]->amount);

            if (!$wallet->isEmpty()  && $wallet[0]->amount >= $totalwalletchekpayable) {
                $orderData = array_merge($req->all(), [
                    'payment_type' => 'wallet',
                    'payableAmount' => $payableAmount,
                    'totalPayable' => $totalPayable,
                    'gstAmount' => $gstAmount,
                    'coupon_code' => $req->coupon_code,
                    'coupon_discount_amount' => $couponDiscount,
                    'coupon_astrologer_id' => $couponAstrologerId,
                ]);
                $order = PlacePujaOrder($orderData, $id);

                if ($order) {
                    // Update user wallet balance
                    $wallet = DB::table('user_wallets')->where('userId', '=', $id)->first();
                    $walletData = [
                        // 'amount' => $wallet->amount - ($user_country ? ($totalPayable * $inr_usd_conv_rate->value) : $totalPayable),
                        'amount' => $wallet->amount - ($totalPayable),
                    ];

                    DB::table('user_wallets')->where('id', $wallet->id)->update($walletData);

                    // Prepare transaction data as an array
                    $orderRequest = array(
                        'userId' => $id,
                        'orderType' => 'puja',
                        'puja_id' => $req->pujaId,
                        'package_id' => $req->packageId,
                        'orderAddressId' => $req->orderAddressId,
                        'payableAmount' => $payableAmount,
                        // 'gstPercent' => $Gstpersantage->value,
                        'totalPayable' => $totalPayable,
                        'orderStatus' => 'Complete',
                        'inr_usd_conversion_rate' => $inr_usd_conv_rate->value,
                        'order_gst_amount' => $gstAmount,
                        'coupon_code' => $req->coupon_code,
                        'coupon_discount_amount' => $couponDiscount,
                        'coupon_astrologer_id' => $couponAstrologerId,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),

                    );
                    DB::Table('order_request')->insert($orderRequest);
                    $Orderid = DB::getPdo()->lastInsertId();
                    // Prepare transaction data as an array
                    $transactionData = [
                        'userId' => $id,
                        'orderId' => $Orderid,
                        'amount' => $totalPayable,
                        'isCredit' => false,
                        'transactionType' => 'pujaOrder',
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                        'inr_usd_conversion_rate' => $inr_usd_conv_rate->value,
                    ];
                    DB::table('wallettransaction')->insert($transactionData);


                    return response()->json([
                        'message' => 'Order Placed sucessfully!',
                        'recordList' => [
                            'order' => $order,
                            'payableAmount' => $payableAmount,
                            'discountAmount' => $couponDiscount,
                            'gstAmount' => $gstAmount,
                            'totalPayable' => $totalPayable,
                        ],
                        'status' => 200,
                    ], 200);
                }

                return response()->json([
                    'error' => false,
                    'message' => 'Order Failed!',
                    'status' => 500,
                ], 500);
            }

            // Create a new payment record
            $payment = Payment::create([
                // 'amount' => $user_country ? ($totalPayable * $inr_usd_conv_rate->value) : $totalPayable,
                'amount' => $totalPayable,
                'cashback_amount' => 0,
                'userId' => $id,
                'paymentStatus' => 'pending',
                'payment_for' => 'puja',
                'payment_order_info' => ['payment_type' => 'online', ...$req->all()],
                'createdBy' => $id,
                'modifiedBy' => $id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

            $lastPayment = Payment::where('userId', $id)->latest()->first();

            $HttpSession = new HttpSession();

            $HttpSession->set('pujaOrderRequest', ['payment_type' => 'online', ...$req->all()]);


            return response()->json([
                'message' => 'Pay Online.',
                'redirect' => url('/') . "/payment?payid={$lastPayment->id}",
                'status' => 200,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => false,
                'message' => $e->getMessage(),
                'status' => 500,
            ], 500);
        }
    }

    #-----------------------------------------------------------------------------------------------------------------------------------
    public function getProfileboost(Request $request)
    {
        try {
            if (!Auth::guard('api')->user()) {
                return response()->json(['error' => 'Unauthorized', 'status' => 401], 401);
            }
            $profileboostListing = ProfileBoost::first();

            $monthlyBoostCount = ProfileBoosted::where('astrologer_id', $request->astrologer_id)
                ->whereYear('boosted_datetime', Carbon::now()->year)
                ->whereMonth('boosted_datetime', Carbon::now()->month)
                ->count();

            $profileboostListing->remaining_boost = $profileboostListing->profile_boost - $monthlyBoostCount;

            return response()->json([
                'recordList' => $profileboostListing,
                'status' => 200
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => false,
                'message' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }
    #-----------------------------------------------------------------------------------------------------------------------------------
    public function boostProfile(Request $request)
    {
        try {
            if (!Auth::guard('api')->user()) {
                return response()->json(['error' => 'Unauthorized', 'status' => 401], 401);
            }
            $data = $request->only(
                'astrologer_id'
            );

            $validator = Validator::make($data, [
                'astrologer_id' => 'required'
            ]);

            if ($validator->fails()) {
                DB::rollback();
                return response()->json([
                    'error' => $validator->messages(),
                    'status' => 400,
                ], 400);
            }

            $astrologerId = $request->astrologer_id;
            $lastBoostedProfile = ProfileBoosted::where('astrologer_id', $astrologerId)->latest()->first();
            if ($lastBoostedProfile) {
                $lastBoostedTime = Carbon::parse($lastBoostedProfile->boosted_datetime);
                if ($lastBoostedTime->diffInHours(Carbon::now()) < 24) {
                    return response()->json([
                        'error' => 'You can only boost your profile once after 24 hours.',
                        'status' => 400,
                    ], 400);
                }
            }


            $profileBoost = ProfileBoost::first();


            if (!$profileBoost) {
                return response()->json(['message' => 'Profile boost not found.'], 404);
            }
            $currentMonth = Carbon::now()->format('Y-m');
            $monthlyBoostCount = ProfileBoosted::where('astrologer_id', $astrologerId)
                ->whereYear('boosted_datetime', Carbon::now()->year)
                ->whereMonth('boosted_datetime', Carbon::now()->month)
                ->count();

            $monthlyBoostLimit = $profileBoost->profile_boost;



            if ($monthlyBoostCount >= $monthlyBoostLimit) {
                return response()->json([
                    'error' => 'You have exceeded your monthly boost limit.',
                    'status' => 400,
                ], 400);
            }


            // Create a new ProfileBoosted record
            $profileBoosted = ProfileBoosted::create([
                'astrologer_id' => $astrologerId,
                'chat_commission' => $profileBoost->chat_commission,
                'call_commission' => $profileBoost->call_commission,
                'video_call_commission' => $profileBoost->video_call_commission,
                'boosted_datetime' => Carbon::now(),
            ]);

            return response()->json([
                'massage' => 'Your Profile Boosted Successfully !',
                'status' => 200
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => false,
                'message' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }
    #-----------------------------------------------------------------------------------------------------------------------------------------------------
    public function Profileboosthistory(Request $request)
    {
        try {
            if (!Auth::guard('api')->user()) {
                return response()->json(['error' => 'Unauthorized', 'status' => 401], 401);
            }
            $data = $request->only(
                'astrologer_id'
            );

            $validator = Validator::make($data, [
                'astrologer_id' => 'required'
            ]);

            if ($validator->fails()) {
                DB::rollback();
                return response()->json([
                    'error' => $validator->messages(),
                    'status' => 400,
                ], 400);
            }

            $profileboostListing = ProfileBoosted::where('astrologer_id', $request->astrologer_id)->latest()
                ->get();

            return response()->json([
                'recordList' => $profileboostListing,
                'status' => 200
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => false,
                'message' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }

    // Get Puja Refund

    public function getPujaRefund(Request $request)
    {
        try {
            $data = $request->only('id');
            $validator = Validator::make($data, [
                'id' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->messages(), 'status' => 400], 400);
            }

            $pujaorder = DB::table('puja_orders')->where('id', $request->id)
                ->where('puja_order_status', 'placed')
                ->where('puja_start_datetime', '<', Carbon::now())
                ->where('puja_refund_status', false)
                ->first();

            if (!$pujaorder) {
                return response()->json([
                    'error' => 'Puja order not found, already refunded, or does not meet refund conditions.',
                    'status' => 404
                ], 404);
            }

            // $user_country = User::where('id', $pujaorder->user_id)->where('country', 'India')->first();  // commented
            $user_country = User::where('id', $pujaorder->user_id)->where('countryCode', '+91')->first(); // added
            $inr_usd_conv_rate = DB::table('systemflag')->where('name', 'UsdtoInr')->select('value')->first();
            $wallet = DB::table('user_wallets')
                ->where('userId', '=', $pujaorder->user_id)
                ->first();

            if (!$wallet) {
                return response()->json([
                    'error' => 'User wallet not found.',
                    'status' => 404
                ], 404);
            }
            // dd($user_country);
            $wallets = [
                // 'amount' => $wallet->amount + ($user_country ? ($pujaorder->order_total_price * $inr_usd_conv_rate->value) : $pujaorder->order_total_price),
                'amount' => $wallet->amount + $pujaorder->order_total_price,
            ];

            DB::table('user_wallets')
                ->where('id', $wallet->id)
                ->update($wallets);

            $transaction = [
                'userId' => $pujaorder->user_id,
                'amount' => $pujaorder->order_total_price,
                'isCredit' => true,
                "transactionType" => 'pujaRefund',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'inr_usd_conversion_rate' => $inr_usd_conv_rate->value,
            ];

            DB::table('wallettransaction')->insert($transaction);

            // Update puja_refund_status inside the function
            DB::table('puja_orders')
                ->where('id', $request->id)
                ->update([
                    'puja_refund_status' => true
                ]);

            return response()->json([
                'message' => 'Puja Amount Refunded Successfully',
                'status' => 200
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }
}
