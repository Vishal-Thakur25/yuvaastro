<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use App\Models\UserModel\User;
use App\Models\UserModel\UserOrder;
use App\Models\UserModel\AstromallProduct;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class UserOrderController extends Controller
{
 public function addUserOrder(Request $req)
    {
        try {
            if (!Auth::guard('api')->user()) {
                return response()->json(['error' => 'Unauthorized', 'status' => 401], 401);
            } else {
                $id = Auth::guard('api')->user()->id;
            }

            DB::beginTransaction();

            $data = $req->only(
                'productCategoryId',
                'productId',
                'orderAddressId',
                'quantity',
                'payableAmount',
                'gstPercent',
                'paymentMethod',
                'totalPayable'
            );

            $validator = Validator::make($data, [
                'productCategoryId' => 'required',
                'productId' => 'required',
                'orderAddressId' => 'required',
                'quantity' => 'required|integer|min:1',
                'paymentMethod' => 'required',
            ]);

            if ($validator->fails()) {
                DB::rollback();
                return response()->json([
                    'error' => $validator->messages(),
                    'status' => 400,
                ], 400);
            }

            $inr_usd_conv_rate = DB::table('systemflag')->where('name','UsdtoInr')->select('value')->first();
            $product = AstromallProduct::findOrFail($req->productId);
            $quantity = max(1, (int) $req->quantity);
            $deals = $product->quantity_deals ?? [];
            if (is_string($deals)) {
                $deals = json_decode($deals, true) ?? [];
            }
            $matchedDeal = collect(is_array($deals) ? $deals : [])->first(function ($deal) use ($quantity) {
                return (int) ($deal['quantity'] ?? 0) === $quantity;
            });
            $discountPercent = (float) ($matchedDeal['discount'] ?? 0);
            $payableAmount = (float) $product->getRawOriginal('amount');
            $totalPayable = round($payableAmount * $quantity * (1 - ($discountPercent / 100)), 2);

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
                $couponDiscount = round($totalPayable * ($couponAstro->coupon_discount_percentage / 100), 2);
                $totalPayable = $totalPayable - $couponDiscount;
                $couponAstrologerId = $couponAstro->id;
            }

            $wallet = DB::table('user_wallets')
            ->where('userId', '=', $id)
            ->get();
            if ($wallet->isEmpty()  || $wallet[0]->amount < $totalPayable) {
                return response()->json([
                    'message' => 'Insufficient Balance in Your Wallet !',
                    'status' => 400,
                ], 400);
            }

            $pro_reccommend=DB::table('product_recommends')->where('userId',$id)->where('productId',$req->productId)->where('recommDateTime', '>=', Carbon::now()->subDay())->latest()->first();


            $order = new UserOrder([
                'userId' => $id,
                'productCategoryId' => $req->productCategoryId,
                'productId' => $req->productId,
                'quantity' => $req->quantity,
                'orderAddressId' => $req->orderAddressId,
                'pro_recommend_id'=> $pro_reccommend ? $pro_reccommend->id : null,
                'payableAmount' => $payableAmount,
                'orderType' => 'astromall',
                'gstPercent' => $req->gstPercent,
                'totalPayable' => $totalPayable,
                'paymentMethod' => $req->paymentMethod,
                'orderStatus' => 'Pending',
                'inr_usd_conversion_rate'=>$inr_usd_conv_rate->value,
                'coupon_code' => $req->coupon_code,
                'coupon_discount_amount' => $couponDiscount,
                'coupon_astrologer_id' => $couponAstrologerId,
            ]);
            $order->created_at = now();
            $order->updated_at = now();
            $order->save();

            $wallet = DB::table('user_wallets')
                ->where('userId', '=', $id)
                ->get();
                $wallets = array(
                    'amount' => $wallet[0]->amount - $totalPayable,
                );

            DB::table('user_wallets')
                ->where('id', $wallet[0]->id)
                ->update($wallets);

            // Credit discount to astrologer
            if ($couponDiscount > 0 && $couponAstrologerId) {
                $astro = DB::table('astrologers')->where('id', $couponAstrologerId)->first();
                if ($astro && $astro->userId) {
                    $astroWallet = DB::table('user_wallets')->where('userId', $astro->userId)->first();
                    if ($astroWallet) {
                        DB::table('user_wallets')->where('id', $astroWallet->id)->increment('amount', $couponDiscount);
                    } else {
                        DB::table('user_wallets')->insert([
                            'userId' => $astro->userId,
                            'amount' => $couponDiscount,
                            'createdBy' => $astro->userId,
                            'modifiedBy' => $astro->userId,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    // Add credit transaction for astrologer
                    DB::table('wallettransaction')->insert([
                        'userId' => $astro->userId,
                        'astrologerId' => $couponAstrologerId,
                        'amount' => $couponDiscount,
                        'isCredit' => true,
                        'transactionType' => 'couponDiscountCredit',
                        'orderId' => $order->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            $transaction = array(
                'userId' => $id,
                'orderId' => $order->id,
                'amount' => $totalPayable,
                'isCredit' => false,
                "transactionType" => 'astromallOrder',
				'created_at' => Carbon::now(),
				'updated_at' => Carbon::now(),
                'inr_usd_conversion_rate' => $inr_usd_conv_rate->value,
            );
            DB::table('wallettransaction')->insert($transaction);

            DB::commit();

            // Shiprocket Integration
            try {
                $shiprocketService = new \App\Services\ShiprocketService();
                $address = DB::table('order_addresses')->where('id', $order->orderAddressId)->first();
                if ($address) {
                    $shiprocketService->createOrder($order, $address);
                }
            } catch (\Exception $e) {
                // Log and continue, do not break the order flow
                \Illuminate\Support\Facades\Log::error('Shiprocket Order Creation Error: ' . $e->getMessage());
            }

            return response()->json([
                'message' => 'User Order add sucessfully',
                'recordList' => $order,
                'status' => 200,
            ], 200);
        } catch (\Exception$e) {
            DB::rollback();
            return response()->json([
                'error' => false,
                'message' => $e->getMessage(),
                'status' => 500,
            ], 500);
        }

    }

    public function cancelOrder(Request $req)
    {
        try {
            if (!Auth::guard('api')->user()) {
                return response()->json(['error' => 'Unauthorized', 'status' => 401], 401);
            } else {
                $id = Auth::guard('api')->user()->id;
            }

            // $user_country=User::where('id',$id)->where('country','India')->first();  // commented
            $user_country=User::where('id',$id)->where('country','+91')->first();   // added
            $inr_usd_conv_rate = DB::table('systemflag')->where('name','UsdtoInr')->select('value')->first();

            $order = DB::table('order_request')->where('id', '=', $req->id)->get();
            $data = array(
                'orderStatus' => 'Cancelled',
            );
            DB::table('order_request')->where('id', '=', $req->id)->update($data);
            $wallet = DB::table('user_wallets')
                ->where('userId', '=', $id)
                ->get();
            $wallets = array(
                // 'amount' => $wallet[0]->amount + ($user_country ? ($order[0]->totalPayable * $inr_usd_conv_rate->value) : $order[0]->totalPayable),
                'amount' => $wallet[0]->amount + $order[0]->totalPayable,
            );
            DB::table('user_wallets')
                ->where('id', $wallet[0]->id)
                ->update($wallets);

            $transaction = array(
                'userId' => $id,
                'amount' => $order[0]->totalPayable,
                'isCredit' => true,
                "transactionType" => 'astromallOrder',
				'created_at' => Carbon::now(),
				'updated_at' => Carbon::now(),
                'inr_usd_conversion_rate'=>$inr_usd_conv_rate->value,
            );
            $res = array('totalPayable' => $order[0]->totalPayable);
            DB::table('wallettransaction')->insert($transaction);
            return response()->json([
                'message' => 'User Order Cancel sucessfully',
                'recordList' => [$res],
                'status' => 200,
            ], 200);
        } catch (\Exception$e) {
            return response()->json([
                'error' => false,
                'message' => $e->getMessage(),
                'status' => 500,
            ], 500);
        }
    }

    public function validateCoupon(Request $req)
    {
        try {
            $validator = Validator::make($req->all(), [
                'coupon_code' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->messages(), 'status' => 400], 400);
            }

            $couponCode = $req->coupon_code ?? $req->couponCode;
            if (!$couponCode) {
                return response()->json(['message' => 'Coupon code is required', 'status' => 400], 400);
            }

            $astrologer = DB::table('astrologers')
                ->where('coupon_code', $couponCode)
                ->where('isDelete', false)
                ->where('isVerified', 1)
                ->first();

            if (!$astrologer) {
                return response()->json([
                    'message' => 'Invalid Coupon Code',
                    'status' => 404,
                ], 404);
            }

            if ($astrologer->coupon_discount_percentage <= 0) {
                return response()->json([
                    'message' => 'This coupon is not active',
                    'status' => 400,
                ], 400);
            }

            $discountAmount = 0;
            $finalAmount = 0;
            $originalAmount = $req->amount ?? $req->total_payable ?? $req->payable_amount;
            
            if ($originalAmount) {
                $discountAmount = round($originalAmount * ($astrologer->coupon_discount_percentage / 100), 2);
                $finalAmount = $originalAmount - $discountAmount;
            }

            return response()->json([
                'message' => 'Coupon applied successfully',
                'recordList' => [
                    'coupon_code' => $astrologer->coupon_code,
                    'couponCode' => $astrologer->coupon_code,
                    'discount_percentage' => $astrologer->coupon_discount_percentage,
                    'discount_amount' => $discountAmount,
                    'discountAmount' => $discountAmount,
                    'total_payable' => $finalAmount,
                    'totalPayable' => $finalAmount,
                    'payableAmount' => $finalAmount,
                    'amount' => $finalAmount,
                    'astrologer_id' => $astrologer->id,
                    'astrologer_name' => $astrologer->name,
                ],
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
}
