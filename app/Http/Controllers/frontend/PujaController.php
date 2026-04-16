<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\AdminModel\SystemFlag;
use App\Models\AstrologerModel\Astrologer;
use App\Models\PujaCategory;
use App\Models\GroupPuja;
use App\Models\Puja;
use App\Models\Pujafaq;
use App\Models\PujaOrder;
use App\Models\Pujapackage;
use App\Models\PujaSubCategory;
use App\Models\UserModel\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use App\Models\UserModel\OrderAddress;
use App\Models\UserModel\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Models\PujaChadhava;
use Illuminate\Support\Facades\Http;
use Session;
use Symfony\Component\HttpFoundation\Session\Session as HttpSession;
use App\Traits\InternalApiTrait;
use App\Service\ZwitchService;


class PujaController extends Controller
{
    use InternalApiTrait;

    public function pujaCategory(Request $request)
    {
        $currentDatetime = \Carbon\Carbon::now();
        $pujaCategories = PujaCategory::where('isActive', 1)->orderBy('sequence', 'ASC')->orderBy('id', 'DESC')->paginate(12);
        $hasGroupPuja = GroupPuja::where('puja_status', 1)->exists();

        return view('frontend.pages.puja-category-list', compact('pujaCategories', 'hasGroupPuja'));
    }
     public function pujaList(Request $request, $id)
    {
        $currentDatetime = \Carbon\Carbon::now();
        $pujaCategory = PujaCategory::find($id);
        $activeCategoryIds = PujaCategory::where('isActive', 1)->pluck('id');
        $activeSubCategoryIds = PujaSubCategory::where('isActive', 1)->pluck('id');

        $pujalists = Puja::where('puja_status', 1)
            ->where('category_id', $id)
            ->whereIn('category_id', $activeCategoryIds)
            ->where('created_by', 'admin')
            ->where(function ($query) use ($activeSubCategoryIds) {
                $query->whereNull('sub_category_id')
                    ->orWhereIn('sub_category_id', $activeSubCategoryIds);
            })
            ->where(function ($query) use ($currentDatetime) {
                $query->where('puja_start_datetime', '>', $currentDatetime)
                    ->orWhereNull('puja_start_datetime')
                    ->orWhereNull('puja_end_datetime');
            })
            ->whereRaw('(puja_start_datetime IS NULL OR puja_end_datetime IS NULL OR puja_start_datetime != puja_end_datetime)')
            ->orderBy('sequence', 'ASC')
            ->orderBy('id', 'DESC')
            ->paginate(12);

        if ($pujalists->isEmpty()) {
            $pujalists = Puja::where('puja_status', 1)
                ->where('category_id', $id)
                ->whereIn('category_id', $activeCategoryIds)
                ->where('created_by', 'admin')
                ->where(function ($query) use ($activeSubCategoryIds) {
                    $query->whereNull('sub_category_id')
                        ->orWhereIn('sub_category_id', $activeSubCategoryIds);
                })
                ->whereRaw('(puja_start_datetime IS NULL OR puja_end_datetime IS NULL OR puja_start_datetime != puja_end_datetime)')
                ->orderBy('sequence', 'ASC')
                ->orderBy('id', 'DESC')
                ->paginate(12);
        }

        return view('frontend.pages.puja-list', compact('pujalists', 'pujaCategory'));
    }

    #------------------------------------------------------------------------------------------------------------------------

    public function pujaDetails($slug)
    {
        $activeCategoryIds = PujaCategory::where('isActive', 1)->pluck('id');
        $activeSubCategoryIds = PujaSubCategory::where('isActive', 1)->pluck('id');

        $puja = Puja::where('slug', $slug)
            ->whereIn('category_id', $activeCategoryIds)
            ->where(function ($query) use ($activeSubCategoryIds) {
                $query->whereNull('sub_category_id')
                    ->orWhereIn('sub_category_id', $activeSubCategoryIds);
            })
            ->first();

        $latestPujalists = Puja::where('slug', '!=', $slug)
            ->whereIn('category_id', $activeCategoryIds)
            ->where(function ($query) use ($activeSubCategoryIds) {
                $query->whereNull('sub_category_id')
                    ->orWhereIn('sub_category_id', $activeSubCategoryIds);
            })
            ->latest()
            ->take(5)
            ->get();


        $currency = SystemFlag::where('name', 'currencySymbol')->first();

        $package = $puja ? $puja->package() : collect();

        $FAQ = Pujafaq::all();


        return view('frontend.pages.puja-details', compact('puja', 'latestPujalists', 'currency', 'package', 'FAQ'));
    }

    #-----------------------------------------------------------------------------------------------------------------------------------
    public function pujacheckout(Request $request, $slug, $id, $package_id = 0)
    {
        Artisan::call('cache:clear');
        if (!authcheck())
            return redirect()->route('front.home');

        $PujaDetails = Puja::findOrFail($id);
        $astrologer = DB::table('astrologers')->where('slug', $slug)->first();

        if (!$astrologer && !empty($PujaDetails->astrologerId)) {
            $astrologer = DB::table('astrologers')->where('id', $PujaDetails->astrologerId)->first();
        }

        if ($PujaDetails && $package_id != 0) {
            $PujaDetails->packages = $PujaDetails->package()->where('id', $package_id)->first();
        }

        $userId = authcheck()['id'];

        $getOrderAddressed = OrderAddress::query()
            ->where('userId', '=', $userId);

        if ($s = $request->input('s')) {
            $getOrderAddressed->whereRaw("name LIKE '%" . $s . "%' ");
        }
        $getOrderAddressed = $getOrderAddressed->get();

        $gstPercentage = DB::table('systemflag')->where('name', 'Gst')->value('value') ?? 0;
        $basePrice = $PujaDetails->packages->package_price ?? $PujaDetails->puja_price;
        
        $user = authcheck();
        $country_check = User::where('id', $user['id'] ?? 0)
            ->where(function($q) { $q->where('countryCode', '+91')->orWhere('countryCode', '91'); })
            ->first();
        $conv_rate = DB::table('systemflag')->where('name', 'UsdtoInr')->value('value') ?? 1;
        
        if(!$country_check && $basePrice) {
            $basePrice = convertusdtoinr($basePrice, $conv_rate);
        }

        $gstAmount = ($basePrice * $gstPercentage) / 100;
        $totalAmount = $basePrice + $gstAmount;
        $currency = SystemFlag::where('name', 'currencySymbol')->first();

        $session = new HttpSession();
        $token = $session->get('token');

        return view('frontend.pages.puja-checkout', [
            'PujaDetails' => $PujaDetails,
            'astrologer' => $astrologer,
            'currency' => $currency,
            'gstPercentage' => $gstPercentage,
            'gstAmount' => $gstAmount,
            'totalAmount' => $totalAmount,
            'basePrice' => $basePrice,
            'getOrderAddressed' => $getOrderAddressed,
            'token' => $token
        ]);
    }

    public function groupPujacheckout(Request $request, $slug, $id)
    {
        Artisan::call('cache:clear');
        if (!authcheck())
            return redirect()->route('front.home');

        $PujaDetails = GroupPuja::findOrFail($id);
        // Map GroupPuja fields for view compatibility
        $PujaDetails->puja_title = $PujaDetails->puja_name;
        $PujaDetails->puja_start_datetime = $PujaDetails->puja_start_time;
        $PujaDetails->puja_images = $PujaDetails->puja_image ? [$PujaDetails->puja_image] : [];
        
        $astrologer = null; // Group pujas are admin-managed, no specific astrologer

        $userId = authcheck()['id'];

        $getOrderAddressed = OrderAddress::query()
            ->where('userId', '=', $userId);

        if ($s = $request->input('s')) {
            $getOrderAddressed->whereRaw("name LIKE '%" . $s . "%' ");
        }
        $getOrderAddressed = $getOrderAddressed->get();

        $gstPercentage = DB::table('systemflag')->where('name', 'Gst')->value('value') ?? 0;
        $basePrice = $PujaDetails->puja_price;
        
        $user = authcheck();
        $country_check = User::where('id', $user['id'] ?? 0)
            ->where(function($q) { $q->where('countryCode', '+91')->orWhere('countryCode', '91'); })
            ->first();
        $conv_rate = DB::table('systemflag')->where('name', 'UsdtoInr')->value('value') ?? 1;
        
        if(!$country_check && $basePrice) {
            $basePrice = convertusdtoinr($basePrice, $conv_rate);
        }

        $gstAmount = ($basePrice * $gstPercentage) / 100;
        $totalAmount = $basePrice + $gstAmount;
        $currency = SystemFlag::where('name', 'currencySymbol')->first();

        $session = new HttpSession();
        $token = $session->get('token');

        return view('frontend.pages.puja-checkout', [
            'PujaDetails' => $PujaDetails,
            'astrologer' => $astrologer,
            'currency' => $currency,
            'gstPercentage' => $gstPercentage,
            'gstAmount' => $gstAmount,
            'totalAmount' => $totalAmount,
            'basePrice' => $basePrice,
            'getOrderAddressed' => $getOrderAddressed,
            'token' => $token,
            'isGroup' => true
        ]);
    }

    #------------------------------------------------------------------------------------------------------------------------------------------------
    public function addUserPujaOrder(Request $req)
{
    try {

        $data = $req->only(
            'pujaId',
            'orderAddressId',
            'astrologer_id',
            'puja_start_datetime',
        );

        $validator = Validator::make($data, [
            'pujaId' => 'required',
            'orderAddressId' => 'nullable',
            
        ]);

        if ($validator->fails()) {
            DB::rollback();
            return response()->json([
                'error' => $validator->messages(),
                'status' => 400,
            ], 400);
        }
        $user = authcheck();
        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Your session has expired. Please login again.',
                'redirect' => route('front.home')
            ], 401);
        }

        $id = $user['id'];

        $user_country = User::where('id', $id)
            ->where(function($q) {
                $q->where('countryCode', '+91')->orWhere('countryCode', '91');
            })->first();

        $inr_usd_conv_rate = DB::table('systemflag')->where('name', 'UsdtoInr')->select('value')->first();
        $conversion_rate = $inr_usd_conv_rate ? $inr_usd_conv_rate->value : 1;

        $gstPercentage = DB::table('systemflag')->where('name', 'Gst')->value('value') ?? 0;
        
        if ($req->group_puja_id) {
            $groupPuja = GroupPuja::findOrFail($req->group_puja_id);
            $payableAmount = $groupPuja->puja_price;
            $payableAmount = $user_country ? $payableAmount : convertusdtoinr($payableAmount, $conversion_rate);
        } elseif ($req->packageId) {
            $Pujapackage = Pujapackage::findOrFail($req->packageId);
            $payableAmount = $Pujapackage->package_price;
            $payableAmount = $user_country ? $payableAmount : convertusdtoinr($payableAmount, $conversion_rate);
        } else {
            $payableAmount = str_replace(',', '', $req->payableAmount);
            $payableAmount = $user_country ? $payableAmount : convertusdtoinr($payableAmount, $conversion_rate);
        }

        // Calculate Chadhava Prices
        $selectedChadhavas = [];
        $chadhavaTotal = 0;
        if ($req->has('chadhava_ids')) {
            $chadhavas = PujaChadhava::whereIn('id', $req->chadhava_ids)->get();
            foreach ($chadhavas as $ch) {
                $p = $ch->chadhava_price;
                $p = $user_country ? $p : convertusdtoinr($p, $conversion_rate);
                $chadhavaTotal += $p;
                $selectedChadhavas[] = [
                    'id' => $ch->id,
                    'name' => $ch->chadhava_name,
                    'price' => $p,
                ];
            }
        }
        $payableAmount += $chadhavaTotal;

        // Apply Coupon Discount if exists
        $couponDiscount = 0;
        $couponAstrologerId = null;
        if ($req->coupon_code) {
            $couponAstro = DB::table('astrologers')->where('coupon_code', $req->coupon_code)->first();
            if ($couponAstro && $couponAstro->coupon_discount_percentage > 0) {
                $couponDiscount = round($payableAmount * ($couponAstro->coupon_discount_percentage / 100), 2);
                $couponAstrologerId = $couponAstro->id;
            }
        }

        // Recalculate totals
        $discountedBase = $payableAmount - $couponDiscount;
        $gstAmount = round($discountedBase * ($gstPercentage / 100), 2);
        $totalPayable = $discountedBase + $gstAmount;

        $req->merge([
            'payableAmount' => $payableAmount,
            'totalPayable' => $totalPayable,
            'gstAmount' => $gstAmount,
            'selected_chadhava' => $selectedChadhavas
        ]);

        $totalwalletchekpayable = $totalPayable;

        $wallet = DB::table('user_wallets')
            ->where('userId', '=', $id)
            ->get();

        if (!$wallet->isEmpty() && $wallet[0]->amount >= $totalwalletchekpayable) {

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
                $wallet = DB::table('user_wallets')->where('userId', '=', $id)->first();
                $walletData = [
                    'amount' => $wallet->amount - $totalPayable,
                ];
                DB::table('user_wallets')->where('id', $wallet->id)->update($walletData);

                $orderRequest = array(
                    'userId' => $id,
                    'orderType' => 'puja',
                    'puja_id' => $req->pujaId,
                    'group_puja_id' => $req->group_puja_id,
                    'package_id' => $req->packageId,
                    'orderAddressId' => $req->orderAddressId,
                    'payableAmount' => $payableAmount,
                    'gstPercent' => $gstPercentage,
                    'totalPayable' => $totalPayable,
                    'orderStatus' => 'Complete',
                    'inr_usd_conversion_rate' => $conversion_rate,
                    'coupon_code' => $req->coupon_code,
                    'coupon_discount_amount' => $couponDiscount,
                    'coupon_astrologer_id' => $couponAstrologerId,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                );

                DB::Table('order_request')->insert($orderRequest);
                $Orderid = DB::getPdo()->lastInsertId();

                $transactionData = [
                    'userId' => $id,
                    'orderId' => $Orderid,
                    'amount' => $totalPayable,
                    'isCredit' => false,
                    'transactionType' => 'pujaOrder',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                    'inr_usd_conversion_rate' => $inr_usd_conv_rate ? $inr_usd_conv_rate->value : 1,
                ];
                DB::table('wallettransaction')->insert($transactionData);

                return response()->json([
                    'message' => 'Order Placed sucessfully!',
                    'recordList' => $order,
                    'status' => 200,
                ], 200);
            }

            return response()->json([
                'error' => false,
                'message' => 'Order Failed!',
                'status' => 500,
            ], 500);
        }

        $payment = Payment::create([
            'amount' => $totalPayable,
            'cashback_amount' => 0,
            'userId' => $id,
            'paymentStatus' => 'pending',
            'payment_for' => 'puja',
            'createdBy' => $id,
            'modifiedBy' => $id,
        ]);

        $lastPayment = $payment;
        $sdkData = null;

        if ($req->payment_method === 'zwitch') {
            $zwitchData = [
                'amount' => $totalPayable,
                'order_id' => 'ORDER_' . $lastPayment->id . '_' . time(),
                'pay_id' => $lastPayment->id,
                'payer_mobile' => authcheck()['contactNo'] ?? '9999999999',
                'payer_email' => authcheck()['email'] ?? 'customer@example.com',
            ];

            $response = app(ZwitchService::class)->processZwitchRequest($zwitchData);

            if ($response['status'] === 'success') {
                $paymentToken = $response['payment_token'];
                $sdkData = [
                    'payment_token' => $paymentToken,
                    'access_key' => $response['access_key'],
                    'environment' => 'live',
                ];

                $lastPayment->update([
                    'orderId' => $response['order_id'] ?? $zwitchData['order_id'],
                    'paymentReference' => $paymentToken,
                    'paymentMode' => 'zwitch_sdk',
                ]);
            } else {
                return response()->json([
                    'status' => 400,
                    'message' => $response['errorMessage'] ?? 'Failed to initiate Zwitch payment',
                ], 400);
            }
        }

        $HttpSession = new HttpSession();
        $HttpSession->set('pujaOrderRequest', ['payment_type' => 'online', ...$req->all()]);

        return response()->json([
            'message' => 'Pay Online.',
            'redirect' => url('/') . "/payment?payid={$lastPayment->id}",
            'recordList' => $lastPayment,
            'zwitch_sdk' => $sdkData,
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

    #---------------------------------------------------------------------------------------------------------------------------------


    public function PujaLists(Request $request)
    {
        if (!astroauthcheck())
            return redirect()->route('front.astrologerlogin');

        $astrologerId = astroauthcheck()['astrologerId'];

        $astrologerPujaList = PujaOrder::with(['user', 'package'])->where('astrologer_id', $astrologerId)->orderBy('id', 'DESC')->get();

        $currency = SystemFlag::where('name', 'currencySymbol')->first();
        $totalPrice = 0;

        $commission = DB::table(table: 'commissions')
            ->where('commissionTypeId', '=', '6')
            ->where('astrologerId', '=', $astrologerId)
            ->get();


        foreach ($astrologerPujaList as $key => $value) {

            $deduction = $value->order_price;

            if ($commission && count($commission) > 0) {
                $adminCommission = ($commission[0]->commission * $deduction) / 100;
            } else {
                $syscommission = DB::table('systemflag')->where('name', 'PujaCommission')->select('value')->get();

                $adminCommission = ($syscommission[0]->value * $deduction) / 100;
            }
            $astrologerCommission = $deduction - $adminCommission;


            $value->astrologerCommission = $astrologerCommission;
        }
        //  dd($value->astrologerCommission);

        return view('frontend.astrologers.pages.puja-list', compact('astrologerPujaList', 'currency'));
    }

    public function getMypujalist(Request $request)
    {
        if (!authcheck())
            return redirect()->route('front.home');

        $Id = authcheck()['id'];

        $astrologerPujaList = PujaOrder::with(['astrologer', 'package'])->where('user_id', $Id)->orderBy('id', 'DESC')->get();

        $currency = SystemFlag::where('name', 'currencySymbol')->first();

        return view('frontend.pages.my-puja-list', compact('astrologerPujaList', 'currency'));
    }


    public function myAstrologerPuja(Request $request)
    {
        if (!authcheck())
            return redirect()->route('front.home');

        $Id = authcheck()['id'];
        $astrologerPujaList = Puja::join('user_pujarequest_by_astrologers', 'user_pujarequest_by_astrologers.puja_id', 'pujas.id')->where('user_pujarequest_by_astrologers.userId', $Id)->join('astrologers', 'astrologers.id', 'user_pujarequest_by_astrologers.AstrologerId')->select('pujas.*', 'astrologers.name as astrologername', 'astrologers.slug as astrologerslug')
            ->where('pujas.puja_start_datetime', '>=', Carbon::now())->orderBy('user_pujarequest_by_astrologers.id', 'DESC')->get();
        $currency = SystemFlag::where('name', 'currencySymbol')->first();
        return view('frontend.pages.my-astrologer-puja', compact('astrologerPujaList', 'currency'));
    }


    // Get Puja Astrologers

    public function pujaAstrologerList(Request $request, $slug, $package_id)
    {

        $puja = Puja::where('slug', $slug)->first();
        if ($puja) {
            $puja->packages = $puja->package()->where('id', $package_id)->first();
        }

        if (!$puja) {
            return redirect()->back();
        }

        // dd($puja);

        $userId = '';
        if (authcheck()) {
            $userId = authcheck()['id'];
        }

        $session = new HttpSession();
        $token = $session->get('token');

        Artisan::call('cache:clear');
        $sortBy = $request->sortBy;
        $astrologerCategoryId = (int)$request->astrologerCategoryId;
        $searchTerm = $request->input('s');

        // dd( $getAstrologer);
        $getAstrologerCategory = $this->getInternalAstrologerCategory();

        $boostCutoff = Carbon::now()->subHours(24);

        // Query to get astrologers
        $astrologerQuery = Astrologer::query()
            ->select('astrologers.*', DB::raw('
                (CASE WHEN abp.astrologer_id IS NOT NULL THEN 1 ELSE 0 END) as is_boosted,
                COALESCE(AVG(user_reviews.rating), 0) as rating
            '))
            ->leftJoin('astrologer_boosted_profiles as abp', function ($join) use ($boostCutoff) {
                $join->on('astrologers.id', '=', 'abp.astrologer_id')
                    ->where('abp.boosted_datetime', '>=', $boostCutoff);
            })
            ->leftJoin('user_reviews', 'astrologers.id', '=', 'user_reviews.astrologerId')
            ->where([
                ['astrologers.isActive', true],
                ['astrologers.isVerified', true],
                ['astrologers.isDelete', false]
            ])
            ->whereNotIn('astrologers.id', function ($query) use ($request) {
                $query->select('astrologerId')
                    ->from('blockastrologer')
                    ->where('userId', '=', $request->userId);
            })
            ->groupBy('astrologers.id');

        // Apply category filter
        if ($astrologerCategoryId) {
            $astrologerQuery->whereRaw("FIND_IN_SET(?, astrologers.astrologerCategoryId)", [$astrologerCategoryId]);
        }

        // Sorting options — placed at the END to override any earlier ordering
        $sortOptions = [
            'experienceHighToLow' => ['astrologers.experienceInYears', 'DESC'],
            'experienceLowToHigh' => ['astrologers.experienceInYears', 'ASC'],
            'priceHighToLow' => ['astrologers.reportRate', 'DESC'],
            'priceLowToHigh' => ['astrologers.reportRate', 'ASC']
        ];

        if ($request->sortBy && isset($sortOptions[$request->sortBy])) {
            [$column, $direction] = $sortOptions[$request->sortBy];
            $astrologerQuery->orderBy($column, $direction);
        } else {
            // Default random + boosted + online + rating order if no sorting is applied
            $astrologerQuery->orderByRaw('
                CASE
                    WHEN abp.astrologer_id IS NOT NULL THEN 1
                    ELSE 2
                END
            ')
                ->orderByRaw('
                CASE
                    WHEN astrologers.chatStatus = "Online" OR astrologers.callStatus = "Online" THEN 1
                    ELSE 2
                END
            ')
                ->orderBy('rating', 'DESC');
        }

        // Search filter
        if ($s = $request->input('s')) {
            $astrologerQuery->where('name', 'LIKE', "%{$s}%");
        }

        // Apply pagination
        $astrologer = $astrologerQuery->paginate(15);

        foreach ($astrologer as $astro) {

            // Fetch and count reviews
            $reviewCount = DB::table('user_reviews')
                ->where('astrologerId', $astro->id)
                ->count();
            $astro->reviews = $reviewCount;

            // Calculate average rating
            $astro->rating = DB::table('user_reviews')
                ->where('astrologerId', $astro->id)
                ->avg('rating') ?? 0;

            // Convert comma-separated values into arrays
            $astrologerCategoryIds = array_map('intval', explode(',', $astro->astrologerCategoryId));
            $allSkillIds = array_map('intval', explode(',', $astro->allSkill));
            $primarySkillIds = array_map('intval', explode(',', $astro->primarySkill));
            $languageIds = array_map('intval', explode(',', $astro->languageKnown));

            // Fetch related data
            $astro->astrologerCategory = DB::table('astrologer_categories')
                ->whereIn('id', $astrologerCategoryIds)
                ->pluck('name')
                ->implode(',');

            $astro->allSkill = DB::table('skills')
                ->whereIn('id', $allSkillIds)
                ->pluck('name')
                ->implode(',');

            $astro->primarySkill = DB::table('skills')
                ->whereIn('id', $primarySkillIds)
                ->pluck('name')
                ->implode(',');

            $astro->languageKnown = DB::table('languages')
                ->whereIn('id', $languageIds)
                ->pluck('languageName')
                ->implode(',');
        }

        if ($request->ajax()) {
            return response()->json([
                'getAstrologer' => $astrologer,
            ]);
        }


        $getsystemflag = $this->getInternalSystemFlag();
        $getsystemflag = SystemFlag::all();
        $currency = $getsystemflag->where('name', 'currencySymbol')->first();

        return view('frontend.pages.puja-checkout-astrologer', [
            'getAstrologer' => $astrologer,
            'getAstrologerCategory' => $getAstrologerCategory,
            'sortBy' => $sortBy,
            'astrologerCategoryId' => $astrologerCategoryId,
            'searchTerm' => $searchTerm,
            'currency' => $currency,
            'userId' => $userId,
            'puja' => $puja,
        ]);
    }
    public function bookGroupChadhava(Request $req)
    {
        try {
            $user = authcheck();
            if (!$user) {
                return response()->json([
                    'status' => 401,
                    'message' => 'Your session has expired. Please login again.',
                    'redirect' => route('front.home')
                ], 401);
            }

            $id = $user['id'];
            $groupPujaId = $req->group_puja_id;
            $groupPuja = GroupPuja::findOrFail($groupPujaId);

            $user_country = User::where('id', $id)
                ->where(function ($q) {
                    $q->where('countryCode', '+91')->orWhere('countryCode', '91');
                })->first();

            $inr_usd_conv_rate = DB::table('systemflag')->where('name', 'UsdtoInr')->select('value')->first();
            $conversion_rate = $inr_usd_conv_rate ? $inr_usd_conv_rate->value : 1;
            $gstPercentage = DB::table('systemflag')->where('name', 'Gst')->value('value') ?? 0;

            // Calculate Chadhava Prices
            $selectedChadhavas = [];
            $chadhavaTotal = 0;
            if ($req->has('chadhava_ids')) {
                $chadhavas = PujaChadhava::whereIn('id', $req->chadhava_ids)->get();
                foreach ($chadhavas as $ch) {
                    $p = $ch->chadhava_price;
                    $p = $user_country ? $p : convertusdtoinr($p, $conversion_rate);
                    $chadhavaTotal += $p;
                    $selectedChadhavas[] = [
                        'id' => $ch->id,
                        'name' => $ch->chadhava_name,
                        'price' => $p,
                    ];
                }
            }

            if ($chadhavaTotal <= 0) {
                return response()->json(['status' => 400, 'message' => 'Please select at least one offering.'], 400);
            }

            $gstAmount = round($chadhavaTotal * ($gstPercentage / 100), 2);
            $totalPayable = $chadhavaTotal + $gstAmount;

            $req->merge([
                'payableAmount' => $chadhavaTotal,
                'totalPayable' => $totalPayable,
                'gstAmount' => $gstAmount,
                'selected_chadhava' => $selectedChadhavas,
                'pujaId' => 0, // No specific individual puja
                'group_puja_id' => $groupPujaId,
                'astrologer_id' => 0, // No specific astrologer
                'orderAddressId' => null, // Independent chadhava might not need address, but helper expects it
                'payment_method' => $req->payment_method ?? 'wallet'
            ]);

            $wallet = DB::table('user_wallets')->where('userId', '=', $id)->first();

            if ($wallet && $wallet->amount >= $totalPayable) {
                $orderData = array_merge($req->all(), [
                    'payment_type' => 'wallet',
                ]);

                $order = PlacePujaOrder($orderData, $id);

                if ($order) {
                    DB::table('user_wallets')->where('id', $wallet->id)->decrement('amount', $totalPayable);

                    $orderRequest = array(
                        'userId' => $id,
                        'orderType' => 'puja',
                        'puja_id' => 0,
                        'group_puja_id' => $groupPujaId,
                        'payableAmount' => $chadhavaTotal,
                        'gstPercent' => $gstPercentage,
                        'totalPayable' => $totalPayable,
                        'orderStatus' => 'Complete',
                        'inr_usd_conversion_rate' => $conversion_rate,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    );
                    DB::Table('order_request')->insert($orderRequest);
                    $Orderid = DB::getPdo()->lastInsertId();

                    $transactionData = [
                        'userId' => $id,
                        'orderId' => $Orderid,
                        'amount' => $totalPayable,
                        'isCredit' => false,
                        'transactionType' => 'pujaOrder',
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                        'inr_usd_conversion_rate' => $conversion_rate,
                    ];
                    DB::table('wallettransaction')->insert($transactionData);

                    return response()->json([
                        'message' => 'Offering Booked sucessfully!',
                        'recordList' => $order,
                        'status' => 200,
                        'redirect' => route('front.getMypujalist'),
                    ], 200);
                }

                return response()->json([
                    'error' => false,
                    'message' => 'Order Failed!',
                    'status' => 500,
                ], 500);
            }

            // Online Payment Flow
            $payment = Payment::create([
                'amount' => $totalPayable,
                'cashback_amount' => 0,
                'userId' => $id,
                'paymentStatus' => 'pending',
                'payment_for' => 'puja',
                'createdBy' => $id,
                'modifiedBy' => $id,
            ]);

            $HttpSession = new HttpSession();
            $HttpSession->set('pujaOrderRequest', ['payment_type' => 'online', ...$req->all()]);

            return response()->json([
                'message' => 'Redirecting to payment...',
                'redirect' => url('/') . "/payment?payid={$payment->id}",
                'status' => 200,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function validateCoupon(Request $request)
    {
        $couponCode = $request->coupon_code;
        $basePrice = (float) ($request->base_price ?? $request->amount ?? 0);
        $gstPercentage = (float) (DB::table('systemflag')->where('name', 'Gst')->value('value') ?? 0);

        $astrologer = DB::table('astrologers')->where('coupon_code', $couponCode)->first();

        if ($astrologer && $astrologer->coupon_discount_percentage > 0) {
            $discountPercentage = (float) $astrologer->coupon_discount_percentage;
            $discountAmount = round($basePrice * ($discountPercentage / 100), 2);
            $discountedBase = $basePrice - $discountAmount;
            $gstAmount = round($discountedBase * ($gstPercentage / 100), 2);
            $totalAmount = $discountedBase + $gstAmount;

            return response()->json([
                'status' => 200,
                'success' => true,
                'recordList' => [
                    'discount_percentage' => $discountPercentage,
                    'discount_amount' => $discountAmount,
                    'gst_amount' => $gstAmount,
                    'total_amount' => $totalAmount,
                ],
                'message' => "Coupon Applied: {$discountPercentage}% off!"
            ]);
        }

        return response()->json([
            'status' => 400,
            'success' => false,
            'message' => 'Invalid Coupon Code'
        ]);
    }
}
