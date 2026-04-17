<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;
use App\Models\AdminModel\SystemFlag;
use App\Models\AstrologerModel\Astrologer;
use App\Models\UserModel\User;
use App\Models\UserModel\UserWallet;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\AgoraToken\RtmTokenBuilder;
use App\AgoraToken\RtcTokenBuilder;
use App\Models\AstrologerModel\WithdrawRequest;
use App\Models\WalletTransaction;
use App\Models\UserModel\ReportType;
use App\Models\UserModel\UserReport;
use App\Models\UserModel\Gift;
use App\Models\AstrologerModel\LiveAstro;
use App\Models\UserModel\ChatRequest;
use App\Models\UserModel\CallRequest;
use App\Models\PujaOrder;
use App\Models\AstrologerModel\AstrologerCategory;
use App\Models\Skill;
use App\Models\Language;
use App\Models\AstrologerModel\AstrologerAvailability;
use App\Models\UserModel\UserReview;
use App\Models\UserModel\OrderRequest;
use App\AgoraToken\RtmTokenBuilder2;


trait InternalApiTrait
{
    /**
     * Get Intake Form data internally
     */
    public function getInternalIntakeForm($userId)
    {
        try {
            $intakeData = DB::table('intakeform')
                ->where('userId', '=', $userId)
                ->get();

            $default_time = DB::table('systemflag')
                ->where('name', '=', 'defaultcalltime')
                ->value('value');

            return json_decode(json_encode([
                'message' => 'Chat Intake Form Get Successfully',
                'status' => 200,
                'recordList' => $intakeData,
                'default_time' => $default_time
            ]), true);
        } catch (\Exception $e) {
            return ['message' => $e->getMessage(), 'status' => 500, 'error' => false];
        }
    }

    /**
     * Get Astrologer by ID internally (Detailed version)
     */
    public function getInternalAstrologerById($astrologerId, $userId = null)
    {
        try {
            $astrologer = Astrologer::where('id', '=', $astrologerId)->get();
            if (count($astrologer) == 0) {
                return ['message' => 'No Astrologer Found', 'status' => 404];
            }

            $isFreeAvailable = true;
            $isFreeChat = DB::table('systemflag')->where('name', 'FirstFreeChat')->select('value')->first();
            if ($isFreeChat && $isFreeChat->value == 1) {
                if ($userId) {
                    $isChatRequest = DB::table('chatrequest')->where('userId', $userId)->where('chatStatus', '=', 'Completed')->first();
                    $isCallRequest = DB::table('callrequest')->where('userId', $userId)->where('callStatus', '=', 'Completed')->first();
                    $isFreeAvailable = !($isChatRequest || $isCallRequest);
                }
            } else {
                $isFreeAvailable = false;
            }

            $block = null;
            if ($userId) {
                $block = DB::table('blockastrologer')
                    ->where('userId', '=', $userId)
                    ->where('astrologerId', '=', $astrologerId)
                    ->get();
            }

            foreach ($astrologer as $astro) {
                $astro->isFreeAvailable = $isFreeAvailable;
            }

            $astro = $astrologer[0];
            $astro->allSkill = array_map('intval', explode(',', $astro->allSkill));
            $astro->primarySkill = array_map('intval', explode(',', $astro->primarySkill));
            $astro->languageKnown = array_map('intval', explode(',', $astro->languageKnown));
            $astro->astrologerCategoryId = array_map('intval', explode(',', $astro->astrologerCategoryId));

            $allSkill = DB::table('skills')->whereIn('id', $astro->allSkill)->select('name', 'id')->get();
            $primarySkill = DB::table('skills')->whereIn('id', $astro->primarySkill)->select('name', 'id')->get();
            $languageKnown = DB::table('languages')->whereIn('id', $astro->languageKnown)->select('languageName', 'id')->get();
            $category = DB::table('astrologer_categories')->whereIn('id', $astro->astrologerCategoryId)->select('name', 'id')->get();

            $astro->isBlock = ($block && count($block) > 0);
            $astro->allSkill = $allSkill;
            $astro->primarySkill = $primarySkill;
            $astro->languageKnown = $languageKnown;
            $astro->astrologerCategoryId = $category;

            $astrologerAvailability = DB::table('astrologer_availabilities')->where('astrologerId', '=', $astrologerId)->get();
            if ($astrologerAvailability && count($astrologerAvailability) > 0) {
                $dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                $working = [];
                foreach ($dayNames as $days) {
                    $result = array_filter(json_decode($astrologerAvailability), function ($event) use ($days) {
                        return $event->day === $days;
                    });
                    $ti = [];
                    foreach ($result as $available) {
                        $ti[] = [
                            'fromTime' => $available->fromTime,
                            'toTime' => $available->toTime,
                        ];
                    }
                    $working[] = [
                        'day' => $days,
                        'time' => $ti,
                    ];
                }
                $astro->astrologerAvailability = $working;
            } else {
                $astro->astrologerAvailability = [];
            }

            $chatHistory = ChatRequest::join('users', 'users.id', '=', 'chatrequest.userId')
                ->join('astrologers as astr', 'astr.id', '=', 'chatrequest.astrologerId')
                ->select(
                    'chatrequest.*',
                    'users.name',
                    'users.contactNo',
                    'users.profile',
                    'astr.name as astrologerName',
                    'astr.charge',
                    DB::raw("CONVERT_TZ(chatrequest.created_at, '+00:00', '+00:00') as created_at")
                )
                ->where('chatrequest.astrologerId', '=', $astrologerId)
                ->where('chatrequest.chatStatus', '=', "Completed")
                ->orderBy('chatrequest.id', 'DESC')
                ->get();

            $callHistory = CallRequest::join('users as us', 'us.id', '=', 'callrequest.userId')
                ->join('astrologers as ae', 'ae.id', '=', 'callrequest.astrologerId')
                ->select(
                    'callrequest.*',
                    'us.name',
                    'us.contactNo',
                    'us.profile',
                    'ae.name as astrologerName',
                    'ae.charge'
                )
                ->where('callrequest.astrologerId', '=', $astrologerId)
                ->where('callrequest.callStatus', '=', "Completed")
                ->orderBy('callrequest.id', 'DESC')
                ->get();

            $wallet = WalletTransaction::leftjoin('order_request', 'order_request.id', '=', 'wallettransaction.orderId')
                ->leftjoin('users', 'users.id', '=', 'order_request.userId')
                ->leftJoin('users as user_wallet', 'user_wallet.id', '=', 'wallettransaction.createdBy')
                ->select(
                    'wallettransaction.*',
                    'users.name',
                    'order_request.totalMin',
                    'user_wallet.name as productRefName',
                    DB::raw("CONVERT_TZ(wallettransaction.created_at, '+00:00', '+00:00') as created_at")
                )
                ->where('wallettransaction.userId', '=', $astro->userId)
                ->orderBy('wallettransaction.id', 'DESC')
                ->get();

            if ($wallet && count($wallet) > 0) {
                foreach ($wallet as $w) {
                    if ($w->transactionType == 'Gift') {
                        $user = DB::table('users')->where('id', $w->createdBy)->select('name')->first();
                        $w->name = $user ? $user->name : 'Unknown';
                    }
                }
            }

            $review = DB::table('user_reviews as ur')
                ->leftJoin('users as us', 'us.id', '=', 'ur.userId')
                ->where('ur.astrologerId', '=', $astrologerId)
                ->select(
                    'ur.*',
                    'us.profile',
                    DB::raw('IFNULL(us.name, ur.user_name) as userName')
                )
                ->orderBy('ur.id', 'DESC')
                ->get();

            $reports = UserReport::join('users as u', 'u.id', '=', 'user_reports.userId')
                ->join('report_types', 'report_types.id', '=', 'user_reports.reportType')
                ->where('astrologerId', '=', $astrologerId)
                ->select('user_reports.*', 'u.name', 'u.profile', 'u.contactNo', 'report_types.reportImage', 'report_types.title as reportType')
                ->orderBy('user_reports.id', 'DESC')
                ->get();

            $callMin = DB::table('callrequest')->where('astrologerId', '=', $astrologerId)->sum('totalMin');
            $chatMin = DB::table('chatrequest')->where('astrologerId', '=', $astrologerId)->sum('totalMin');

            $payment = DB::table('payment')
                ->join('astrologers', 'astrologers.userId', 'payment.userId')
                ->where('astrologers.id', $astrologerId)
                ->select('payment.*')
                ->orderBy('payment.id', 'DESC')
                ->get();

            $pujalist = PujaOrder::join('astrologers', 'astrologers.id', 'puja_orders.astrologer_id')
                ->leftjoin('puja_package', 'puja_package.id', 'puja_orders.package_id')
                ->leftjoin('pujas', 'pujas.id', 'puja_orders.puja_id')
                ->where('astrologers.id', $astrologerId)
                ->select('puja_orders.*', 'puja_package.description', 'pujas.puja_images', 'puja_package.title')
                ->orderBy('puja_orders.id', 'DESC')
                ->get();

            $pujalist = $pujalist->map(function ($item) {
                $item->puja_images = json_decode($item->puja_images, true);
                $item->package = [
                    'title' => $item->title,
                    'description' => $item->description
                ];
                unset($item->description, $item->title);
                return $item;
            });

            // Image Path Conversion
            $convertToAsset = function ($value) {
                if (empty($value))
                    return null;
                if (Str::startsWith($value, ['http://', 'https://'])) {
                    return $value;
                }
                return asset($value);
            };

            $fieldsToConvert = ['profileImage', 'aadhar_card', 'pan_card', 'certificate', 'profile', 'astro_video'];
            foreach ($fieldsToConvert as $field) {
                if (isset($astro->$field)) {
                    $astro->$field = $convertToAsset($astro->$field);
                }
            }

            foreach ($pujalist as $puja) {
                if (!empty($puja->puja_images) && is_array($puja->puja_images)) {
                    $puja->puja_images = array_map($convertToAsset, $puja->puja_images);
                }
            }

            foreach ($reports as $r) {
                $r->reportFile = $convertToAsset($r->reportFile ?? '');
                $r->reportImage = $convertToAsset($r->reportImage ?? '');
            }

            foreach ($review as $rv) {
                $rv->profile = $convertToAsset($rv->profile ?? '');
            }
            foreach ($chatHistory as $ch) {
                $ch->profile = $convertToAsset($ch->profile ?? '');
            }
            foreach ($callHistory as $cl) {
                $cl->profile = $convertToAsset($cl->profile ?? '');
            }

            $one = $two = $three = $four = $five = 0;
            foreach ($review as $r) {
                if ($r->rating >= 1 && $r->rating <= 5) {
                    ${['one', 'two', 'three', 'four', 'five'][$r->rating - 1]}++;
                }
            }
            $total = count($review);
            $rating = [
                'oneStarRating' => $total ? $one * 100 / $total : 0,
                'twoStarRating' => $total ? $two * 100 / $total : 0,
                'threeStarRating' => $total ? $three * 100 / $total : 0,
                'fourStarRating' => $total ? $four * 100 / $total : 0,
                'fiveStarRating' => $total ? $five * 100 / $total : 0,
            ];
            $avg = $total ? ($one + 2 * $two + 3 * $three + 4 * $four + 5 * $five) / $total : 0;

            $astro->chatHistory = $chatHistory;
            $astro->callHistory = $callHistory;
            $astro->wallet = $wallet;
            $astro->pujaOrder = $pujalist;
            $astro->payment = $payment;
            $astro->review = $review;
            $astro->report = $reports;
            $astro->chatMin = $chatMin;
            $astro->callMin = $callMin;
            $astro->astrologerRating = $rating;
            $astro->rating = $avg;
            $astro->ratingcount = $total;
            $astro->call_method = (function_exists('getCallMethod') ? getCallMethod() : null);

            return json_decode(json_encode([
                'message' => 'Astrologer Get Successfully',
                'status' => 200,
                'recordList' => $astrologer
            ]), true);
        } catch (\Exception $e) {
            return ['message' => $e->getMessage(), 'status' => 500, 'error' => false, 'recordList' => []];
        }
    }

    /**
     * Get User by ID internally (Full structure including transactional data)
     */
    public function getInternalUserById($userId, $startIndex = null, $fetchRecord = null)
    {
        try {
            $user = DB::table('users')->where('id', '=', $userId)->get();
            if (count($user) == 0) {
                return ['message' => 'User not found', 'status' => 404, 'recordList' => []];
            }

            $follower = DB::table('astrologer_followers')
                ->join('astrologers', 'astrologer_followers.astrologerId', '=', 'astrologers.id')
                ->where('astrologer_followers.userId', '=', $userId)
                ->select('astrologers.*', 'astrologer_followers.created_at as followingDate')
                ->orderBy('astrologer_followers.id', 'DESC')
                ->get();
            if ($follower && count($follower) > 0) {
                foreach ($follower as $follow) {
                    $languages = DB::table('languages')->whereIn('id', explode(',', $follow->languageKnown))->select('languageName')->get();
                    $allSkill = DB::table('skills')->whereIn('id', explode(',', $follow->allSkill))->get('name');
                    $follow->languageKnown = $languages;
                    $follow->allSkill = $allSkill;
                }
            }

            $orderRequest = DB::table('order_request')->join('product_categories', 'product_categories.id', '=', 'order_request.productCategoryId')
                ->join('astromall_products', 'astromall_products.id', '=', 'order_request.productId')
                ->join('order_addresses', 'order_addresses.id', '=', 'order_request.orderAddressId')
                ->where('order_request.userId', '=', $userId)
                ->where('order_request.orderType', '=', 'astromall');

            $orderRequestCount = $orderRequest->count();
            $orderRequest->select('order_request.*', 'product_categories.name as productCategory',
                'astromall_products.productImage', 'astromall_products.amount as productAmount',
                'astromall_products.description', 'order_addresses.name as orderAddressName',
                'order_addresses.phoneNumber', 'order_addresses.flatNo', 'order_addresses.locality',
                'order_addresses.landmark', 'order_addresses.city', 'order_addresses.state',
                'order_addresses.country', 'order_addresses.pincode', 'astromall_products.name as productName'
            )->addSelect(
                DB::raw("CONCAT('" . route('order.invoice', '') . "/', order_request.id) as invoice_link")
            );
            $orderRequest->orderBy('order_request.id', 'DESC');
            if ($startIndex && $fetchRecord) {
                $orderRequest->skip($startIndex)->take($fetchRecord);
            }
            $orders = $orderRequest->get();

            $giftList = DB::table('astrologer_gifts')->join('gifts', 'gifts.id', 'astrologer_gifts.giftId')
                ->join('astrologers as astro', 'astro.id', '=', 'astrologer_gifts.astrologerId')
                ->where('astrologer_gifts.userId', '=', $userId);

            $giftListCount = $giftList->count();
            $giftList->select('gifts.name as giftName', 'astrologer_gifts.*', 'astro.id as astrologerId', 'astro.name as astrolgoerName', 'astro.contactNo');
            $giftList->orderBy('astrologer_gifts.id', 'DESC');
            if ($startIndex && $fetchRecord) {
                $giftList->skip($startIndex)->take($fetchRecord);
            }
            $gifts = $giftList->get();

            $chatHistory = ChatRequest::join('astrologers as astro', 'astro.id', '=', 'chatrequest.astrologerId')
                ->where('chatrequest.userId', '=', $userId)
                ->where('chatrequest.chatStatus', '=', 'Completed');

            $chatHistoryCount = $chatHistory->count();
            $chatHistory->select('chatrequest.*', 'astro.id as astrologerId', 'astro.name as astrologerName', 'astro.contactNo', 'astro.profileImage', 'astro.charge');
            $chatHistory->orderBy('chatrequest.id', 'DESC');
            if ($startIndex && $fetchRecord) {
                $chatHistory->skip($startIndex)->take($fetchRecord);
            }
            $chats = $chatHistory->get();

            $aiChatHistory = DB::table('order_request')
                ->join('ai_astrologers', 'ai_astrologers.id', '=', 'order_request.aiAstrologerId')
                ->where('order_request.userId', '=', $userId)
                ->where('order_request.orderType', '=', 'aiChat');
            
            $aiChatHistoryCount = $aiChatHistory->count();
            $aiChatHistory->select('order_request.*', 'ai_astrologers.name as astrologerName', 'ai_astrologers.image as profileImage');
            $aiChatHistory->orderBy('order_request.id', 'DESC');
            if ($startIndex && $fetchRecord) {
                $aiChatHistory->skip($startIndex)->take($fetchRecord);
            }
            $aiChats = $aiChatHistory->get();

            $callHistory = CallRequest::join('astrologers', 'astrologers.id', '=', 'callrequest.astrologerId')
                ->where('callrequest.userId', '=', $userId)
                ->where('callrequest.callStatus', '=', 'Completed');
            $callHistoryCount = $callHistory->count();
            $callHistory->select('callrequest.*', 'astrologers.id as astrologerId', 'astrologers.name as astrologerName', 'astrologers.contactNo', 'astrologers.profileImage', 'astrologers.charge');
            $callHistory->orderBy('callrequest.id', 'DESC');
            if ($startIndex && $fetchRecord) {
                $callHistory->skip($startIndex)->take($fetchRecord);
            }
            $calls = $callHistory->get();

            $Pendingcall = CallRequest::join('astrologers', 'astrologers.id', '=', 'callrequest.astrologerId')
                ->where('callrequest.userId', '=', $userId)
                ->where('callrequest.callStatus', '=', 'Pending');
            $PendingcallCount = $Pendingcall->count();
            $Pendingcall->select('callrequest.*', 'astrologers.id as astrologerId', 'astrologers.name as astrologerName', 'astrologers.contactNo', 'astrologers.profileImage', 'astrologers.charge');
            $Pendingcall->orderBy('callrequest.id', 'DESC');
            if ($startIndex && $fetchRecord) {
                $Pendingcall->skip($startIndex)->take($fetchRecord);
            }
            $pendingCalls = $Pendingcall->get();

            $reportHistory = UserReport::join('astrologers', 'astrologers.id', '=', 'user_reports.astrologerId')
                ->join('report_types', 'report_types.id', '=', 'user_reports.reportType')
                ->where('user_reports.userId', '=', $userId);
            $reportHistoryCount = $reportHistory->count();
            $reportHistory->select('user_reports.*', 'astrologers.id as astrologerId', 'astrologers.name as astrologerName', 'astrologers.contactNo', 'report_types.title', 'astrologers.profileImage', 'astrologers.charge');
            $reportHistory->orderBy('user_reports.id', 'DESC');
            if ($startIndex && $fetchRecord) {
                $reportHistory->skip($startIndex)->take($fetchRecord);
            }
            $reports = $reportHistory->get();

            $wallet = WalletTransaction::leftjoin('order_request', 'order_request.id', '=', 'wallettransaction.orderId')
                ->leftjoin('astrologers', 'astrologers.id', '=', 'wallettransaction.astrologerId')
                ->where('wallettransaction.userId', '=', $userId);
            $walletCount = $wallet->count();
            $wallet->select('wallettransaction.*', 'astrologers.name', 'order_request.totalMin');
            $wallet->orderBy('wallettransaction.id', 'DESC');
            if ($startIndex && $fetchRecord) {
                $wallet->skip($startIndex)->take($fetchRecord);
            }
            $walletTransactions = $wallet->get();

            $payment = DB::table('payment')->where('userId', '=', $userId)->orderBy('id', 'DESC');
            $paymentCount = $payment->count();
            if ($startIndex && $fetchRecord) {
                $payment->skip($startIndex)->take($fetchRecord);
            }
            $payments = $payment->get();

            $user[0]->follower = $follower;
            $user[0]->orders = ['totalCount' => $orderRequestCount, 'order' => $orders];
            $user[0]->sendGifts = ['totalCount' => $giftListCount, 'gifts' => $gifts];
            $user[0]->chatRequest = ['totalCount' => $chatHistoryCount, 'chatHistory' => $chats];
            $user[0]->AichatRequest = ['totalCount' => $aiChatHistoryCount, 'chatHistory' => $aiChats];
            $user[0]->callRequest = ['totalCount' => $callHistoryCount, 'callHistory' => $calls];
            $user[0]->reportRequest = ['totalCount' => $reportHistoryCount, 'reportHistory' => $reports];
            $user[0]->walletTransaction = ['totalCount' => $walletCount, 'wallet' => $walletTransactions];
            $user[0]->paymentLogs = ['totalCount' => $paymentCount, 'payment' => $payments];
            $user[0]->Pendingcall = ['totalCount' => $PendingcallCount, 'Pendingcall' => $pendingCalls];

            return json_decode(json_encode([
                'message' => 'User Get Successfully',
                'status' => 200,
                'recordList' => $user
            ]), true);
        } catch (\Exception $e) {
            return ['message' => $e->getMessage(), 'status' => 500, 'error' => false, 'recordList' => []];
        }
    }

    /**
     * Get User Profile internally
     */
    public function getInternalProfile($userId)
    {
        try {
            $user = User::find($userId);
            if (!$user) {
                return ['error' => 'User not found', 'status' => 404];
            }

            // Wallet info
            $userWallet = UserWallet::where('userId', $userId)->first();
            $walletAmount = $userWallet ? $userWallet->amount : 0;

            // Currency conversion
            $user->totalWalletAmount = ($user->countryCode === '+91')
                ? $walletAmount
                : (function_exists('convertinrtousd') ? convertinrtousd($walletAmount) : $walletAmount);

            // Profile image URL
            if (!empty($user->profile)) {
                $user->profile = asset(str_replace('\\', '/', $user->profile));
            } else {
                $user->profile = asset('build/assets/images/person.png');
            }

            // System Flags
            $systemFlag = DB::table('systemflag')->get();
            $modifiedSystemFlag = $systemFlag->map(function ($flag) use ($user) {
                if ($flag->name === 'currencySymbol') {
                    $flag->value = ($user->countryCode === '+91') ? '₹' : '$';
                }
                if (isset($flag->valueType) && strtolower($flag->valueType) === 'file' && !empty($flag->value)) {
                    $flag->value = asset(str_replace('\\', '/', $flag->value));
                }
                return $flag;
            });

            $user->systemFlag = $modifiedSystemFlag;

            return json_decode(json_encode([
                'success' => true,
                'data' => $user,
                'status' => 200
            ]), true);
        } catch (\Exception $e) {
            return ['error' => true, 'message' => $e->getMessage(), 'status' => 500, 'data' => []];
        }
    }

    /**
     * Get User Details internally (for Account page)
     */
    public function getInternalUserDetail($userId)
    {
        try {
            $user = User::find($userId);
            if (!$user) {
                return ['message' => 'User not found', 'status' => 404];
            }

            $userWallet = UserWallet::where('userId', $userId)->first();
            $user->totalWalletAmount = $userWallet ? $userWallet->amount : 0;

            return json_decode(json_encode([
                'status' => 200,
                'message' => 'Get Profile Successfully',
                'userDetails' => $user,
            ]), true);
        } catch (\Exception $e) {
            return ['message' => $e->getMessage(), 'status' => 500, 'error' => false];
        }
    }

    /**
     * Get Following Astrologers internally
     */
    public function getInternalFollowing($userId, $startIndex = null, $fetchRecord = null)
    {
        try {
            $query = DB::table('astrologer_followers')
                ->join('astrologers', 'astrologer_followers.astrologerId', '=', 'astrologers.id')
                ->where('astrologer_followers.userId', '=', $userId)
                ->select('astrologers.*');

            if ($startIndex !== null && $fetchRecord !== null) {
                $query->skip($startIndex)->take($fetchRecord);
            }

            $followers = $query->get();

            $isFreeAvailable = true;
            $isFreeChat = DB::table('systemflag')->where('name', 'FirstFreeChat')->value('value');
            if ($isFreeChat == 1) {
                $isChatRequest = DB::table('chatrequest')->where('userId', $userId)->where('chatStatus', '=', 'Completed')->exists();
                $isCallRequest = DB::table('callrequest')->where('userId', $userId)->where('callStatus', '=', 'Completed')->exists();
                $isFreeAvailable = !($isChatRequest || $isCallRequest);
            } else {
                $isFreeAvailable = false;
            }

            foreach ($followers as $follow) {
                $follow->isFreeAvailable = $isFreeAvailable;
                
                $languageKnown = DB::table('languages')
                    ->whereIn('id', explode(',', $follow->languageKnown))
                    ->pluck('languageName')->all();
                $follow->languageKnown = implode(",", $languageKnown);

                $allSkill = DB::table('skills')
                    ->whereIn('id', explode(',', $follow->allSkill))
                    ->pluck('name')->all();
                $follow->allSkill = implode(",", $allSkill);

                $primarySkill = DB::table('skills')
                    ->whereIn('id', explode(',', $follow->primarySkill))
                    ->pluck('name')->all();
                $follow->primarySkill = implode(",", $primarySkill);

                $avgRating = DB::table('user_reviews')
                    ->where('astrologerId', '=', $follow->id)
                    ->avg('rating');
                $follow->rating = $avgRating ?? 0;
                
                if (!empty($follow->profileImage)) {
                    $follow->profileImage = asset($follow->profileImage);
                }
            }

            $totalFollower = DB::table('astrologer_followers')->where('userId', $userId)->count();

            return json_decode(json_encode([
                'recordList' => $followers,
                'status' => 200,
                'totalFollower' => $totalFollower,
            ]), true);
        } catch (\Exception $e) {
            return ['message' => $e->getMessage(), 'status' => 500, 'error' => false, 'recordList' => []];
        }
    }

    /**
     * Get Blocked Astrologers internally
     */
    public function getInternalBlockAstrologer($userId)
    {
        try {
            $blocked = DB::table('blockastrologer')->where('userId', '=', $userId)->get();

            foreach ($blocked as $block) {
                $astrologer = Astrologer::find($block->astrologerId);
                if ($astrologer) {
                    $langNames = DB::table('languages')->whereIn('id', explode(',', $astrologer->languageKnown))->pluck('languageName')->all();
                    $skillNames = DB::table('skills')->whereIn('id', explode(',', $astrologer->allSkill))->pluck('name')->all();
                    $primarySkillNames = DB::table('skills')->whereIn('id', explode(',', $astrologer->primarySkill))->pluck('name')->all();
                    $catNames = DB::table('astrologer_categories')->whereIn('id', explode(',', $astrologer->astrologerCategoryId))->pluck('name')->all();

                    $block->languageKnown = implode(",", $langNames);
                    $block->astrologerCategoryId = implode(",", $catNames);
                    $block->allSkill = implode(",", $skillNames);
                    $block->primarySkill = implode(",", $primarySkillNames);
                    $block->profile = $astrologer->profileImage ? asset($astrologer->profileImage) : null;
                    $block->astrologerName = $astrologer->name;
                    $block->experienceInYears = $astrologer->experienceInYears;
                }
            }

            return json_decode(json_encode([
                'message' => 'Get Block Astrologer',
                'status' => 200,
                'recordList' => $blocked,
            ]), true);
        } catch (\Exception $e) {
            return ['message' => $e->getMessage(), 'status' => 500, 'error' => false, 'recordList' => []];
        }
    }

    /**
     * Get Profile Boost internally
     */
    public function getInternalProfileboost($astrologerId)
    {
        try {
            $profileboostListing = \App\Models\ProfileBoost::first();
            if (!$profileboostListing) {
                return ['recordList' => null, 'status' => 200, 'message' => 'Profile boost not found'];
            }

            $monthlyBoostCount = \App\Models\ProfileBoosted::where('astrologer_id', $astrologerId)
                ->whereYear('boosted_datetime', Carbon::now()->year)
                ->whereMonth('boosted_datetime', Carbon::now()->month)
                ->count();

            $profileboostListing->remaining_boost = $profileboostListing->profile_boost - $monthlyBoostCount;

            return json_decode(json_encode([
                'recordList' => $profileboostListing,
                'status' => 200
            ]), true);
        } catch (\Exception $e) {
            return ['error' => false, 'message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Get Kundali Price internally
     */
    public function getInternalKundaliPrice($userId)
    {
        try {
            $kundaliCount = \App\Models\UserModel\Kundali::where('createdBy', '=', $userId)->count();
            $kundaliPrice = \App\Models\KundaliPrice::all();

            return json_decode(json_encode([
                'recordList' => $kundaliPrice,
                'isFreeSession' => $kundaliCount > 0 ? false : true,
                'status' => 200,
            ]), true);
        } catch (\Exception $e) {
            return ['error' => false, 'message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Get Kundalis internally
     */
    public function getInternalKundalis($userId, $search = null)
    {
        try {
            $query = \App\Models\UserModel\Kundali::where('createdBy', $userId)
                ->where('forMatch', 0)
                ->orderByDesc('created_at');

            if ($search) {
                $query->where('name', 'LIKE', '%' . $search . '%');
            }

            return json_decode(json_encode([
                'recordList' => $query->get(),
                'status' => 200,
            ]), true);
        } catch (\Exception $e) {
            return ['error' => false, 'message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Get Gifts internally
     */
    public function getInternalGifts($params = [])
    {
        try {
            $giftQuery = Gift::query();
            if (!empty($params['s'])) {
                $giftQuery->where('name', 'LIKE', "%" . $params['s'] . "%");
            }
            $giftCount = $giftQuery->count();
            $giftQuery->orderBy('id', 'DESC');

            if (isset($params['startIndex']) && isset($params['fetchRecord'])) {
                $giftQuery->skip($params['startIndex'])->take($params['fetchRecord']);
            }

            $gifts = $giftQuery->get();
            $convertToAsset = function ($value) {
                if (empty($value))
                    return null;
                if (Str::startsWith($value, ['http://', 'https://']))
                    return $value;
                return asset($value);
            };

            foreach ($gifts as $gift) {
                if (isset($gift->image)) {
                    $gift->image = $convertToAsset($gift->image);
                }
            }

            return json_decode(json_encode([
                'recordList' => $gifts,
                'status' => 200,
                'totalRecords' => $giftCount,
            ]), true);
        } catch (\Exception $e) {
            return ['error' => true, 'message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Get Live Astrologers internally
     */
    public function getInternalLiveAstrologer($userId = null)
    {
        try {
            $liveAstrologer = Astrologer::join('liveastro', 'liveastro.astrologerId', '=', 'astrologers.id')
                ->where('liveastro.isActive', true)
                ->orderBy('liveastro.id', 'DESC')
                ->get();

            if ($userId) {
                foreach ($liveAstrologer as $astrologer) {
                    $isFollow = DB::table('astrologer_followers')
                        ->where('userId', $userId)
                        ->where('astrologerId', $astrologer->astrologerId)
                        ->exists();

                    $astrologer->isFollow = $isFollow;
                    $astrologer->chat_discounted_rate = $astrologer->isDiscountedPrice
                        ? ($astrologer->charge - ($astrologer->charge * $astrologer->chat_discount / 100))
                        : 0;
                    $astrologer->audio_discounted_rate = $astrologer->isDiscountedPrice
                        ? ($astrologer->charge - ($astrologer->charge * $astrologer->audio_discount / 100))
                        : 0;
                    $astrologer->video_discounted_rate = $astrologer->isDiscountedPrice
                        ? ($astrologer->videoCallRate - ($astrologer->videoCallRate * $astrologer->video_discount / 100))
                        : 0;
                }
            }

            $convertToAsset = function ($value) {
                if (empty($value))
                    return null;
                if (Str::startsWith($value, ['http://', 'https://']))
                    return $value;
                return asset($value);
            };

            $fieldsToConvert = ['profileImage', 'aadhar_card', 'pan_card', 'certificate', 'astro_video'];
            foreach ($liveAstrologer as $astrologer) {
                foreach ($fieldsToConvert as $field) {
                    if (isset($astrologer->$field)) {
                        $astrologer->$field = $convertToAsset($astrologer->$field);
                    }
                }
            }

            return json_decode(json_encode([
                'message' => 'Get Live Astrologer Successfully',
                'status' => 200,
                'recordList' => $liveAstrologer,
                'call_method' => (function_exists('getCallMethod') ? getCallMethod() : null)
            ]), true);
        } catch (\Exception $e) {
            return ['message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Get Live Users internally
     */
    public function getInternalLiveUser($channelName)
    {
        try {
            $liveUser = DB::table('liveuser')
                ->join('users', 'users.id', '=', 'liveuser.userId')
                ->where('channelName', '=', $channelName)
                ->select('liveuser.*', 'users.name as userName', 'users.profile')
                ->get();

            return json_decode(json_encode([
                'recordList' => $liveUser,
                'message' => 'LiveUser get successfully',
                'status' => 200,
            ]), true);
        } catch (\Exception $e) {
            return ['error' => false, 'message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Generate RTM Token internally
     */
    public function getInternalGenerateRtmToken($appID, $appCertificate, $user, $channelName)
    {
        try {
            $privilegeExpiredTs = Carbon::now()->timestamp + 7200;
            $rtmTokenController = new RtmTokenBuilder2;
            $rtmToken = $rtmTokenController->buildToken($appID, $appCertificate, $user, $privilegeExpiredTs);

            return [
                'rtmToken' => $rtmToken,
                'status' => 200,
            ];
        } catch (\Exception $e) {
            return ['message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Get Kundali Match Report internally
     */
    public function getInternalKundaliMatchReport($male_kundli_id, $female_kundli_id)
    {
        try {
            $api_key = DB::table('systemflag')->where('name', 'vedicAstroAPI')->first();
            if (!$api_key) {
                return ['message' => 'API Key not found', 'status' => 500];
            }
            $maleRcd = \App\Models\UserModel\Kundali::find($male_kundli_id);
            $femaleRcd = \App\Models\UserModel\Kundali::find($female_kundli_id);

            if (!$maleRcd || !$femaleRcd) {
                return ['message' => 'Kundali not found', 'status' => 404];
            }

            $boy_dob = date('d/m/Y', strtotime($maleRcd->birthDate));
            $boy_tob = date('H:i', strtotime($maleRcd->birthTime));
            $girl_dob = date('d/m/Y', strtotime($femaleRcd->birthDate));
            $girl_tob = date('H:i', strtotime($femaleRcd->birthTime));

            $girlMangalikRpt = \Illuminate\Support\Facades\Http::timeout(10)->get('https://api.vedicastroapi.com/v3-json/dosha/manglik-dosh', [
                'dob' => $boy_dob,
                'tob' => $boy_tob,
                'tz' => $maleRcd->timezone,
                'lat' => $maleRcd->latitude,
                'lon' => $maleRcd->longitude,
                'api_key' => $api_key->value,
                'lang' => 'en'
            ])->json();

            $boyManaglikRpt = \Illuminate\Support\Facades\Http::timeout(10)->get('https://api.vedicastroapi.com/v3-json/dosha/manglik-dosh', [
                'dob' => $girl_dob,
                'tob' => $girl_tob,
                'tz' => $femaleRcd->timezone,
                'lat' => $femaleRcd->latitude,
                'lon' => $femaleRcd->longitude,
                'api_key' => $api_key->value,
                'lang' => 'en'
            ])->json();

            if (strtolower($femaleRcd->match_type) == strtolower('North')) {
                $matching = \Illuminate\Support\Facades\Http::timeout(10)->get('https://api.vedicastroapi.com/v3-json/matching/ashtakoot', [
                    'boy_dob' => $boy_dob,
                    'boy_tob' => $boy_tob,
                    'boy_tz' => $maleRcd->timezone,
                    'boy_lat' => $maleRcd->latitude,
                    'boy_lon' => $maleRcd->longitude,
                    'girl_dob' => $girl_dob,
                    'girl_tob' => $girl_tob,
                    'girl_tz' => $femaleRcd->timezone,
                    'girl_lat' => $femaleRcd->latitude,
                    'girl_lon' => $femaleRcd->longitude,
                    'api_key' => $api_key->value,
                    'lang' => 'en'
                ])->json();
            } else {
                $matching = \Illuminate\Support\Facades\Http::timeout(10)->get('https://api.vedicastroapi.com/v3-json/matching/dashakoot', [
                    'boy_dob' => $boy_dob,
                    'boy_tob' => $boy_tob,
                    'boy_tz' => $maleRcd->timezone,
                    'boy_lat' => $maleRcd->latitude,
                    'boy_lon' => $maleRcd->longitude,
                    'girl_dob' => $girl_dob,
                    'girl_tob' => $girl_tob,
                    'girl_tz' => $femaleRcd->timezone,
                    'girl_lat' => $femaleRcd->latitude,
                    'girl_lon' => $femaleRcd->longitude,
                    'api_key' => $api_key->value,
                    'lang' => 'en'
                ])->json();
            }

            return [
                'message' => 'Boys and girls matching details fetched successfully',
                'recordList' => $matching,
                'girlMangalikRpt' => $girlMangalikRpt,
                'boyManaglikRpt' => $boyManaglikRpt,
                'status' => 200,
            ];
        } catch (\Exception $e) {
            return ['error' => false, 'message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Get Kundali Report internally
     */
    public function getInternalKundaliReport($params)
    {
        try {
            $kundali_id = $params['kundali_id'] ?? null;
            $lang = $params['lang'] ?? 'en';
            $userId = $params['userId'] ?? null;

            $api_key = DB::table('systemflag')->where('name', 'vedicAstroAPI')->first();
            if (!$api_key) {
                return ['message' => 'API Key not found', 'status' => 500];
            }
            $maleRcd = \App\Models\UserModel\Kundali::find($kundali_id);

            if ($userId) {
                $intakeForm = DB::table('intakeform')->where('userId', $userId)->latest()->first();
                if ($intakeForm && $intakeForm->latitude && $intakeForm->longitude && $intakeForm->timezone) {
                    $maleRcd = (object) [
                        'name' => $intakeForm->name,
                        'gender' => $intakeForm->gender,
                        'birthDate' => $intakeForm->birthDate,
                        'birthTime' => date('H:i', strtotime($intakeForm->birthTime)),
                        'latitude' => $intakeForm->latitude,
                        'longitude' => $intakeForm->longitude,
                        'birthPlace' => $intakeForm->birthPlace,
                        'timezone' => $intakeForm->timezone,
                    ];
                }

                // Fallback 2: If still no record or incomplete record, try user's saved Kundalis
                if (!$maleRcd) {
                    $savedKundali = \App\Models\UserModel\Kundali::where('createdBy', $userId)
                        ->whereNotNull('latitude')
                        ->whereNotNull('longitude')
                        ->latest()
                        ->first();
                    if ($savedKundali) {
                        $maleRcd = $savedKundali;
                    }
                }
            }

            if (!$maleRcd) {
                return ['message' => 'Kundali not found', 'status' => 404];
            }

            // Charts
            $divs = ['D1', 'D2', 'D3', 'D4', 'D5', 'D7', 'D8', 'D9', 'D10', 'D12', 'D16', 'D20', 'D24', 'D27', 'D40', 'D45', 'D60', 'D30', 'chalit', 'sun', 'moon', 'kp_chalit'];
            $apiUrl = 'https://api.vedicastroapi.com/v3-json/horoscope/chart-image?';
            $results = [];

            foreach ($divs as $div) {
                $queryParams = http_build_query([
                    'name' => $maleRcd->name,
                    'dob' => date('d/m/Y', strtotime($maleRcd->birthDate)),
                    'tob' => date('H:i', strtotime($maleRcd->birthTime)),
                    'lat' => $maleRcd->latitude,
                    'lon' => $maleRcd->longitude,
                    'tz' => $maleRcd->timezone,
                    'div' => $div,
                    'api_key' => $api_key->value,
                    'lang' => $lang,
                    'font_size' => 14,
                    'font_style' => 'roboto',
                    'style' => 'north',
                    'color' => '#F0D08D',
                    'size' => '300',
                    'stroke' => 2,
                    'colorful_planets' => 1
                ]);

                $response = \Illuminate\Support\Facades\Http::timeout(10)->get($apiUrl . $queryParams)->body();
                if (preg_match('/<svg.*?<\/svg>/s', $response, $matches)) {
                    $svg = $matches[0];

                    preg_match('/<svg\b[^>]*\bwidth=["\']?([\d.]+)(px)?["\']?/i', $svg, $widthMatch);
                    preg_match('/<svg\b[^>]*\bheight=["\']?([\d.]+)(px)?["\']?/i', $svg, $heightMatch);

                    $viewBox = preg_match('/<svg\b[^>]*\bviewBox=/i', $svg);
                    $rootWidth = $widthMatch[1] ?? null;
                    $rootHeight = $heightMatch[1] ?? null;

                    $svg = preg_replace_callback('/<svg\b([^>]*)>/i', function ($svgMatch) use ($viewBox, $rootWidth, $rootHeight) {
                        $attributes = $svgMatch[1];
                        $attributes = preg_replace('/\s(width|height|style)=["\'][^"\']*["\']/i', '', $attributes);

                        if (!$viewBox && $rootWidth && $rootHeight) {
                            $attributes .= ' viewBox="0 0 ' . $rootWidth . ' ' . $rootHeight . '"';
                        }

                        $attributes .= ' width="100%" height="100%" preserveAspectRatio="xMidYMid meet" style="display:block;max-width:100%;height:auto;"';

                        return '<svg' . $attributes . '>';
                    }, $svg, 1);

                    $results[$div] = $svg;
                } else {
                    $results[$div] = "No SVG found for div $div";
                }
            }

            // Other details
            $baseUrl = 'https://api.vedicastroapi.com/v3-json/';
            $commonParams = [
                'dob' => date('d/m/Y', strtotime($maleRcd->birthDate)),
                'tob' => date('H:i', strtotime($maleRcd->birthTime)),
                'tz' => $maleRcd->timezone,
                'lat' => $maleRcd->latitude,
                'lon' => $maleRcd->longitude,
                'api_key' => $api_key->value,
                'lang' => $lang
            ];

            $personal = \Illuminate\Support\Facades\Http::timeout(10)->get($baseUrl . 'horoscope/personal-characteristics', $commonParams)->json();
            $ascendant = \Illuminate\Support\Facades\Http::timeout(10)->get($baseUrl . 'horoscope/ascendant-report', $commonParams)->json();
            $ashtakvarga = \Illuminate\Support\Facades\Http::timeout(10)->get($baseUrl . 'horoscope/ashtakvarga', $commonParams)->json();

            $binnashtakvargaParams = array_merge($commonParams, ['planet' => 'Sun']);
            $binnashtakvarga = \Illuminate\Support\Facades\Http::timeout(10)->get($baseUrl . 'horoscope/binnashtakvarga', $binnashtakvargaParams)->json();

            $planet = \Illuminate\Support\Facades\Http::timeout(10)->get($baseUrl . 'horoscope/planet-details', $commonParams)->json();
            $maha_dasha = \Illuminate\Support\Facades\Http::timeout(10)->get($baseUrl . 'dashas/maha-dasha', $commonParams)->json();
            $maha_dasha_predictions = \Illuminate\Support\Facades\Http::timeout(10)->get($baseUrl . 'dashas/maha-dasha-predictions', $commonParams)->json();
            $antar_dasha = \Illuminate\Support\Facades\Http::timeout(10)->get($baseUrl . 'dashas/antar-dasha', $commonParams)->json();
            $char_dasha = \Illuminate\Support\Facades\Http::timeout(10)->get($baseUrl . 'dashas/char-dasha-current', $commonParams)->json();
            $char_dasha_main = \Illuminate\Support\Facades\Http::timeout(10)->get($baseUrl . 'dashas/char-dasha-main', $commonParams)->json();
            $yogini_dasha_main = \Illuminate\Support\Facades\Http::timeout(10)->get($baseUrl . 'dashas/yogini-dasha-main', $commonParams)->json();
            $paryantar_dasha = \Illuminate\Support\Facades\Http::timeout(10)->get($baseUrl . 'dashas/paryantar-dasha', $commonParams)->json();
            $mangal_dosh = \Illuminate\Support\Facades\Http::timeout(10)->get($baseUrl . 'dosha/mangal-dosh', $commonParams)->json();
            $kaalsarp_dosh = \Illuminate\Support\Facades\Http::timeout(10)->get($baseUrl . 'dosha/kaalsarp-dosh', $commonParams)->json();
            $manglik_dosh = \Illuminate\Support\Facades\Http::timeout(10)->get($baseUrl . 'dosha/manglik-dosh', $commonParams)->json();
            $pitra_dosh = \Illuminate\Support\Facades\Http::timeout(10)->get($baseUrl . 'dosha/pitra-dosh', $commonParams)->json();
            $papasamaya = \Illuminate\Support\Facades\Http::timeout(10)->get($baseUrl . 'dosha/papasamaya', $commonParams)->json();

            $planetss = ['Sun', 'Moon', 'Mercury', 'Venus', 'Mars', 'Saturn', 'Jupiter', 'Rahu', 'Ketu'];
            $planet_reports = [];
            foreach ($planetss as $p) {
                $p_params = array_merge($commonParams, ['planet' => $p]);
                $planet_reports[$p] = \Illuminate\Support\Facades\Http::timeout(10)->get($baseUrl . 'horoscope/planet-report', $p_params)->json();
            }

            return [
                'message' => 'Kundali Report Fetched Successfully',
                'recordList' => $maleRcd,
                'personal' => $personal,
                'ashtakvarga' => $ashtakvarga,
                'binnashtakvarga' => $binnashtakvarga,
                'planet' => $planet,
                'charts' => $results,
                'mahaDasha' => $maha_dasha,
                'mahaDashaPrediction' => $maha_dasha_predictions,
                'antarDasha' => $antar_dasha,
                'charDashaCurrent' => $char_dasha,
                'charDashaMain' => $char_dasha_main,
                'yoginiDashaMain' => $yogini_dasha_main,
                'paryantarDasha' => $paryantar_dasha,
                'mangalDosh' => $mangal_dosh,
                'kaalsarpDosh' => $kaalsarp_dosh,
                'manglikDosh' => $manglik_dosh,
                'pitraDosh' => $pitra_dosh,
                'papasamayaDosh' => $papasamaya,
                'ascendantReport' => $ascendant,
                'planetReport' => $planet_reports,
                'status' => 200,
            ];
        } catch (\Exception $e) {
            return ['error' => true, 'message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Get User Notifications internally
     */
    public function getInternalUserNotification($userId)
    {
        try {
            $notifications = DB::table('user_notifications')
                ->where('userId', '=', $userId)
                ->orderBy('id', 'DESC')
                ->get();

            return [
                'recordList' => $notifications,
                'status' => 200,
            ];
        } catch (\Exception $e) {
            return ['error' => false, 'message' => $e->getMessage(), 'status' => 500];
        }
    }
    /**
     * Get Horoscope Signs internally
     */
    public function getInternalHoroscopeSign($search = null, $startIndex = null, $fetchRecord = null)
    {
        try {
            $query = \App\Models\UserModel\HororscopeSign::query();
            if ($search) {
                $query->where('name', 'LIKE', '%' . $search . '%');
            }
            $count = $query->count();
            $query->orderBy('id', 'DESC');
            if ($startIndex !== null && $fetchRecord !== null) {
                $query->skip($startIndex)->take($fetchRecord);
            }
            $list = $query->get();
            foreach ($list as $sign) {
                if ($sign->image) {
                    if (!preg_match('/^https?:\/\//', $sign->image)) {
                        $imagePath = str_replace('public/', '', $sign->image);
                        $sign->image = asset($imagePath);
                    }
                }
            }
            return ['recordList' => $list, 'status' => 200, 'totalRecords' => $count];
        } catch (\Exception $e) {
            return ['error' => false, 'message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Get Daily Horoscope internally
     */
    public function getInternalDailyHoroscope($horoscopeSignId, $langcode = 'en')
    {
        try {
            $dt = \Carbon\Carbon::now()->format('Y-m-d');
            $mstData = \App\Models\MstControl::first();
            $astroApiCallType = $mstData->astro_api_call_type ?? null;

            $signRcd = \Illuminate\Support\Facades\DB::table('hororscope_signs')->where('id', $horoscopeSignId)->first();
            if (!$signRcd)
                return ['message' => 'Sign not found', 'status' => 404];
            $signName = $signRcd->name;

            $todayHoroscope = \App\Models\Horoscope::selectRaw('horoscopes.*, REPLACE(lucky_color_code, "#", "0xff") AS color_code')
                ->where('zodiac', $signName)
                ->where('date', $dt)
                ->where('type', 'Daily')
                ->where('langcode', $langcode)
                ->get();

            if ($todayHoroscope->isEmpty() && $langcode !== 'en') {
                $todayHoroscope = \App\Models\Horoscope::selectRaw('horoscopes.*, REPLACE(lucky_color_code, "#", "0xff") AS color_code')
                    ->where('zodiac', $signName)
                    ->where('date', $dt)
                    ->where('type', 'Daily')
                    ->where('langcode', 'en')
                    ->get();
            }

            return [
                "message" => "get daily Horoscope",
                'astroApiCallType' => $astroApiCallType,
                'vedicList' => ['todayHoroscope' => $todayHoroscope],
                'status' => 200,
            ];
        } catch (\Exception $e) {
            return ['error' => false, 'message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Get Astrologer Followers internally
     */
    public function getInternalAstrologerFollowers($astrologerId)
    {
        try {
            $followers = DB::table('astrologer_followers')
                ->join('users', 'users.id', '=', 'astrologer_followers.userId')
                ->where('astrologerId', '=', $astrologerId)
                ->select('users.*')
                ->get();

            return [
                'recordList' => $followers,
                'status' => 200,
                'message' => "Get Follower Successfully",
                'totalCount' => $followers->count(),
            ];
        } catch (\Exception $e) {
            return ['error' => false, 'message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Get User History Review internally
     */
    /**
     * Get History Review internally
     */
    public function getInternalUserHistoryReview($userId, $astrologerId)
    {
        try {
            $review = DB::table('user_reviews')
                ->where('userId', '=', $userId)
                ->where('astrologerId', '=', $astrologerId)
                ->first();

            return [
                'recordList' => $review,
                'status' => 200,
            ];
        } catch (\Exception $e) {
            return ['error' => false, 'message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Get Recharge Amount internally
     */
    public function getInternalRechargeAmount()
    {
        try {
            $rechargeAmount = DB::table('rechargeamount')->orderBy('amount', 'ASC')->get();

            // Map to match RechargeAmountResource structure
            $formatted = $rechargeAmount->map(function ($item) {
                return [
                    'id' => $item->id,
                    'amount' => $item->amount,
                    'amount_usd' => $item->amount_usd,
                    'cashback' => $item->cashback,
                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at,
                ];
            });

            return [
                'recordList' => $formatted,
                'status' => 200,
                'message' => 'Recharge Amount Get Successfully',
            ];
        } catch (\Exception $e) {
            return ['error' => false, 'message' => $e->getMessage(), 'status' => 500, 'recordList' => []];
        }
    }

    /**
     * Get Astrologer Category internally
     */
    public function getInternalAstrologerCategory()
    {
        try {
            $categories = DB::table('astrologer_categories')->where('isActive', 1)->get();

            return [
                'recordList' => $categories,
                'status' => 200,
                'message' => 'Category fetch success',
            ];
        } catch (\Exception $e) {
            return ['error' => false, 'message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Get Product Category internally
     */
    public function getInternalProductCategory()
    {
        try {
            $categories = DB::table('product_categories')->where('isActive', 1)->get();

            return json_decode(json_encode([
                'recordList' => $categories,
                'status' => 200,
                'message' => 'Product Category Get Successfully',
            ]), true);
        } catch (\Exception $e) {
            return ['error' => false, 'message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Get Astromall Product internally
     */
    public function getInternalAstromallProduct()
    {
        try {
            $products = DB::table('astromall_products')->where('isActive', 1)->get();

            return json_decode(json_encode([
                'recordList' => $products,
                'status' => 200,
                'message' => 'Astromall Product Get Successfully',
            ]), true);
        } catch (\Exception $e) {
            return ['error' => false, 'message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Get Order Address internally
     */
    public function getInternalOrderAddress($userId)
    {
        try {
            $addresses = DB::table('order_addresses')->where('userId', '=', $userId)->get();

            return json_decode(json_encode([
                'recordList' => $addresses,
                'status' => 200,
                'message' => 'Order Address Get Successfully',
            ]), true);
        } catch (\Exception $e) {
            return ['error' => false, 'message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Get Profile Boost History internally
     */
    public function getInternalProfileBoostHistory($astrologerId)
    {
        try {
            $history = DB::table('astrologer_boosted_profiles')
                ->where('astrologer_id', $astrologerId)
                ->latest()
                ->get();

            return [
                'recordList' => $history,
                'status' => 200,
            ];
        } catch (\Exception $e) {
            return ['error' => false, 'message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Internal Boost Profile
     */
    public function getInternalProfileBoostStore($astrologerId)
    {
        try {
            $lastBoostedProfile = DB::table('astrologer_boosted_profiles')
                ->where('astrologer_id', $astrologerId)
                ->latest()
                ->first();

            if ($lastBoostedProfile) {
                $lastBoostedTime = Carbon::parse($lastBoostedProfile->boosted_datetime);
                if ($lastBoostedTime->diffInHours(Carbon::now()) < 24) {
                    return [
                        'error' => 'You can only boost your profile once after 24 hours.',
                        'status' => 400,
                    ];
                }
            }

            $profileBoost = DB::table('astrologer_profile_boosts')->first();

            if (!$profileBoost) {
                return ['message' => 'Profile boost not found.', 'status' => 404];
            }

            $monthlyBoostCount = DB::table('astrologer_boosted_profiles')
                ->where('astrologer_id', $astrologerId)
                ->whereYear('boosted_datetime', Carbon::now()->year)
                ->whereMonth('boosted_datetime', Carbon::now()->month)
                ->count();

            $monthlyBoostLimit = $profileBoost->profile_boost;

            if ($monthlyBoostCount >= $monthlyBoostLimit) {
                return [
                    'error' => 'You have exceeded your monthly boost limit.',
                    'status' => 400,
                ];
            }

            // Create a new record
            DB::table('astrologer_boosted_profiles')->insert([
                'astrologer_id' => $astrologerId,
                'chat_commission' => $profileBoost->chat_commission,
                'call_commission' => $profileBoost->call_commission,
                'video_call_commission' => $profileBoost->video_call_commission,
                'boosted_datetime' => Carbon::now(),
            ]);

            return [
                'message' => 'Your Profile Boosted Successfully !',
                'status' => 200
            ];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Internal Astrologer Login
     */
    public function getInternalLoginAstrologer($params)
    {
        try {
            $dummyPassword = 'dummy@123';
            $contactNo = $params['contactNo'] ?? null;
            $email = $params['email'] ?? null;

            if ($contactNo) {
                $astrologer = DB::table('astrologers')
                    ->join('user_roles', 'astrologers.userId', '=', 'user_roles.userId')
                    ->where('contactNo', $contactNo)
                    ->where('user_roles.roleId', 2)
                    ->where('astrologers.isDelete', false)
                    ->select('astrologers.*')
                    ->first();

                if (!$astrologer) {
                    return ['status' => 400, 'message' => 'Contact No is Not Registered'];
                }
            } elseif ($email) {
                $astrologer = DB::table('astrologers')
                    ->join('user_roles', 'astrologers.userId', '=', 'user_roles.userId')
                    ->where('email', $email)
                    ->where('user_roles.roleId', 2)
                    ->where('astrologers.isDelete', false)
                    ->select('astrologers.*')
                    ->first();

                if (!$astrologer) {
                    return ['status' => 400, 'message' => 'Email is Not Registered'];
                }
            } else {
                return ['status' => 400, 'message' => 'Credentials missing'];
            }

            if (!$astrologer->isVerified) {
                return ['status' => 400, 'message' => 'Your Account is not verified by admin'];
            }

            $user = User::where('id', $astrologer->userId)->first();
            if ($user && !$user->password) {
                $user->password = Hash::make($dummyPassword);
                $user->save();
            }

            $credentials = $contactNo ? ['contactNo' => $contactNo, 'password' => $dummyPassword] : ['email' => $email, 'password' => $dummyPassword];

            if (!$token = Auth::guard('api')->attempt($credentials)) {
                return ['status' => 401, 'message' => 'Invalid login credentials'];
            }

            return json_decode(json_encode([
                'status' => 200,
                'token' => $token,
                'recordList' => [$astrologer],
                'message' => 'Astrologer login Successfully',
            ]), true);
        } catch (\Exception $e) {
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }

    /**
     * Internal Token Generation
     */
    public function getInternalGenerateToken($params)
    {
        try {
            $privilegeExpiredTs = Carbon::now()->timestamp + 7200;
            $rtmTokenController = new RtmTokenBuilder;
            $rtmToken = $rtmTokenController->buildToken($params['appID'], $params['appCertificate'], $params['user'], $privilegeExpiredTs);

            return [
                'rtmToken' => $rtmToken,
                'status' => 200,
            ];
        } catch (\Exception $e) {
            return [
                'message' => $e->getMessage(),
                'status' => 500,
            ];
        }
    }

    /**
     * Internal Withdrawal Request Retrieval
     */
    public function getInternalWithdrawalRequest($params)
    {
        try {
            $withdrawRequestQuery = WithdrawRequest::join('astrologers', 'astrologers.id', '=', 'withdrawrequest.astrologerId')
                ->select('withdrawrequest.*', 'astrologers.name', 'astrologers.contactNo', 'astrologers.profileImage', 'astrologers.userId');

            $mergedData = collect();

            if (isset($params['astrologerId'])) {
                $withdrawRequestQuery->where('astrologers.id', $params['astrologerId']);

                $walletTransaction = WalletTransaction::join('astrologers', 'astrologers.userId', '=', 'wallettransaction.userId')
                    ->select('wallettransaction.*')
                    ->where('astrologers.id', $params['astrologerId'])
                    ->get();

                $payment = DB::table('payment')
                    ->join('astrologers', 'astrologers.userId', '=', 'payment.userId')
                    ->select('payment.*', DB::raw("'recharge' as transactionType"))
                    ->where('astrologers.id', $params['astrologerId'])
                    ->orderBy('payment.id', 'DESC')
                    ->get();

                $mergedData = collect($walletTransaction)
                    ->merge($payment)
                    ->sortByDesc('created_at')
                    ->values();
            }

            if (isset($params['startIndex']) && isset($params['fetchRecord'])) {
                $withdrawRequestQuery->skip($params['startIndex'])->take($params['fetchRecord']);
            }

            $withdrawRequests = $withdrawRequestQuery->orderBy('withdrawrequest.id', 'DESC')->get();

            $amount = 0;
            $totalPending = 0;
            $totalEarning = 0;
            $totalWithdrawn = 0;

            if (isset($params['astrologerId'])) {
                $astroUserId = Astrologer::where('id', $params['astrologerId'])->pluck('userId')->first();
                $amount = UserWallet::where('userId', $astroUserId)->pluck('amount')->first();

                $totalWithdrawn = WithdrawRequest::where('astrologerId', $params['astrologerId'])
                    ->where('status', 'Released')
                    ->sum('withdrawAmount');

                $totalPending = WithdrawRequest::where('status', 'Pending')
                    ->where('astrologerId', $params['astrologerId'])
                    ->sum('withdrawAmount');

                $totalEarning = WithdrawRequest::where('astrologerId', $params['astrologerId'])
                    ->where('status', '!=', 'Cancelled')
                    ->sum('withdrawAmount');
            }

            $withdrawRequestCount = WithdrawRequest::join('astrologers', 'astrologers.id', '=', 'withdrawrequest.astrologerId')
                ->when(isset($params['astrologerId']), function ($query) use ($params) {
                    $query->where('astrologers.id', $params['astrologerId']);
                })
                ->count();

            $response = [
                'withdrawl' => $withdrawRequests,
                'walletTransaction' => $mergedData,
                'walletAmount' => $amount,
                'totalPending' => (string) $totalPending,
                'totalEarning' => $totalEarning + $amount,
                'withdrawAmount' => $totalWithdrawn,
            ];

            return json_decode(json_encode([
                'message' => 'Get Withdrawal request successfully',
                'status' => 200,
                'recordList' => $response,
                'totalRecords' => $withdrawRequestCount,
            ]), true);
        } catch (\Exception $e) {
            return [
                'error' => true,
                'message' => $e->getMessage(),
                'status' => 500,
                'recordList' => [],
            ];
        }
    }

    /**
     * Internal Status Update for Astrologer
     */
    public function updateInternalAstrologerStatus($astrologerId, $type, $status, $waitTime = null)
    {
        try {
            $updateData = [];
            if ($type === 'chat') {
                $updateData['chatStatus'] = $status;
                $updateData['chatWaitTime'] = ($status == 'Offline' || $status == 'Online') ? null : $waitTime;
            } else {
                $updateData['callStatus'] = $status;
                $updateData['callWaitTime'] = ($status == 'Offline' || $status == 'Online') ? null : $waitTime;
            }

            DB::table('astrologers')->where('id', '=', $astrologerId)->update($updateData);

            return ['message' => 'Status Updated Successfully', 'status' => 200];
        } catch (\Exception $e) {
            return ['message' => $e->getMessage(), 'status' => 500, 'error' => false];
        }
    }

    /**
     * Internal Chat Request Rejection
     */
    public function rejectInternalChatRequest($chatId)
    {
        try {
            $chatRequest = \App\Models\UserModel\ChatRequest::find($chatId);
            if ($chatRequest) {
                $chatRequest->chatStatus = 'Rejected';
                $chatRequest->updated_at = Carbon::now();
                $chatRequest->update();

                // Notification logic (simplified or extracted)
                $userDeviceDetail = DB::table('user_device_details')
                    ->where('userId', '=', $chatRequest->userId)
                    ->get();
                $astrologer = DB::table('astrologers')
                    ->where('id', '=', $chatRequest->astrologerId)
                    ->select('name')
                    ->first();

                if ($userDeviceDetail->count() > 0 && $astrologer) {
                    $oneSignalService = new \App\services\OneSignalService();
                    $userPlayerIds = $userDeviceDetail->pluck('subscription_id')
                        ->merge($userDeviceDetail->pluck('subscription_id_web'))
                        ->filter()->unique()->values()->toArray();

                    $notification = [
                        'title' => 'Chat missed with ' . $astrologer->name,
                        'body' => [
                            'description' => 'Sorry, your chat request was not accepted this time. Please try again later or explore other Experts.',
                            'icon' => 'public/notification-icon/chat.png',
                            'notification_type' => 8,
                        ],
                    ];
                    $oneSignalService->sendNotification($userPlayerIds, $notification);
                }
                return ['message' => 'Reject Chat Request Successfully', 'status' => 200];
            }
            return ['message' => 'Chat Request Not Found', 'status' => 404];
        } catch (\Exception $e) {
            return ['message' => $e->getMessage(), 'status' => 500, 'error' => false];
        }
    }

    /**
     * Internal Call Request Rejection
     */
    public function rejectInternalCallRequest($callId)
    {
        try {
            $callRequest = \App\Models\UserModel\CallRequest::find($callId);
            if ($callRequest) {
                $callRequest->callStatus = 'Rejected';
                $callRequest->updated_at = Carbon::now();
                $callRequest->update();

                // Refund logic (if applicable)
                $appointment = DB::table('call_request_apoinments')
                    ->where('callId', $callRequest->id)
                    ->whereIn('status', ['Pending', 'Charged'])
                    ->first();
                if ($appointment) {
                    $this->processRefundInternal($callRequest->id, $appointment);
                }

                return ['message' => 'Reject Call Request Successfully', 'status' => 200];
            }
            return ['message' => 'Call Request Not Found', 'status' => 404];
        } catch (\Exception $e) {
            return ['message' => $e->getMessage(), 'status' => 500, 'error' => false];
        }
    }

    /**
     * Internal Refund logic
     */
    protected function processRefundInternal($callId, $appointment)
    {
        $currenttimestamp = Carbon::now();
        DB::table('call_request_apoinments')
            ->where('id', $appointment->id)
            ->update(['status' => 'Refunded', 'updated_at' => $currenttimestamp]);

        $wallet = DB::table('user_wallets')->where('userId', $appointment->userId)->first();
        if ($wallet) {
            DB::table('user_wallets')->where('userId', $appointment->userId)
                ->update(['amount' => $wallet->amount + $appointment->amount, 'updated_at' => $currenttimestamp]);
        }

        $inr_usd_conv_rate = DB::table('systemflag')->where('name', 'UsdtoInr')->value('value');
        DB::table('payment')->insert([
            'paymentMode' => 'Refund',
            'payment_for' => 'wallet',
            'paymentReference' => 'REFUND-' . $callId . '-' . time(),
            'inr_usd_conversion_rate' => $inr_usd_conv_rate,
            'amount' => $appointment->amount,
            'userId' => $appointment->userId,
            'paymentStatus' => 'Success',
            'orderId' => 'ORDER-' . $callId . '-' . time(),
            'payment_order_info' => 'Refund for rejected callId ' . $callId,
            'callId' => $callId,
            'created_at' => $currenttimestamp,
            'updated_at' => $currenttimestamp,
        ]);
    }

    protected function getInternalCallBillingSnapshot($callData): array
    {
        $user = User::find($callData->userId);
        $userInIndia = $user && $user->countryCode === '+91';
        $astrologer = Astrologer::find($callData->astrologerId);
        $chargeAmount = (float) ($callData->callRate ?? 0);

        if ($chargeAmount <= 0 && $astrologer) {
            if ((int) $callData->call_type === 11) {
                $chargeAmount = $userInIndia
                    ? (float) $astrologer->getRawOriginal('videoCallRate')
                    : (function_exists('convertusdtoinr')
                        ? convertusdtoinr((float) $astrologer->getRawOriginal('videoCallRate_usd'))
                        : (float) $astrologer->getRawOriginal('videoCallRate'));

                if ($callData->is_emergency) {
                    $chargeAmount = (float) ($astrologer->emergency_video_charge ?? $chargeAmount);
                } elseif ($astrologer->isDiscountedPrice) {
                    $chargeAmount -= ($chargeAmount * (float) $astrologer->video_discount / 100);
                }
            } else {
                $chargeAmount = $userInIndia
                    ? (float) $astrologer->getRawOriginal('charge')
                    : (function_exists('convertusdtoinr')
                        ? convertusdtoinr((float) $astrologer->getRawOriginal('charge_usd'))
                        : (float) $astrologer->getRawOriginal('charge'));

                if ($callData->is_emergency) {
                    $chargeAmount = (float) ($astrologer->emergency_audio_charge ?? $chargeAmount);
                } elseif ($astrologer->isDiscountedPrice) {
                    $chargeAmount -= ($chargeAmount * (float) $astrologer->audio_discount / 100);
                }
            }
        }

        $transactionType = ((int) $callData->call_type === 11) ? 'VideoCall' : 'Call';
        $adminCommission = 0;
        $astrologerCommission = 0;
        $commissionId = null;

        if ((!$callData->isFreeSession || $callData->is_emergency) && $chargeAmount > 0) {
            $deductionBase = (float) $chargeAmount;
            $commission = DB::table('commissions')
                ->where('commissionTypeId', '=', '2')
                ->where('astrologerId', '=', $callData->astrologerId)
                ->first();

            $getBoostProfile = DB::table('astrologer_boosted_profiles')
                ->where('astrologer_id', $callData->astrologerId)
                ->where('boosted_datetime', '>=', Carbon::now()->subHours(24))
                ->first();

            $syscommission = (float) (DB::table('systemflag')->where('name', 'CallCommission')->value('value') ?? 0);

            if ($getBoostProfile) {
                $boostCommission = DB::table('astrologer_profile_boosts')->first();
                $adminCommission = ($deductionBase * (float) ($boostCommission->call_commission ?? 0)) / 100;
            } elseif ($commission) {
                $commissionId = $commission->id;
                $adminCommission = ($deductionBase * (float) $commission->commission) / 100;
            } else {
                $adminCommission = ($deductionBase * $syscommission) / 100;
            }

            $astrologerCommission = $deductionBase - $adminCommission;
        }

        return [
            'astrologer' => $astrologer,
            'chargeAmount' => (float) $chargeAmount,
            'adminCommissionPerMinute' => (float) $adminCommission,
            'astrologerCommissionPerMinute' => (float) $astrologerCommission,
            'transactionType' => $transactionType,
            'commissionId' => $commissionId,
        ];
    }

    protected function processInternalCallBilling(int $callId, int $minutesToBill): array
    {
        if ($minutesToBill <= 0) {
            return ['message' => 'No additional call minutes to bill.', 'status' => 200];
        }

        $callData = DB::table('callrequest')
            ->join('astrologers', 'astrologers.id', '=', 'callrequest.astrologerId')
            ->where('callrequest.id', '=', $callId)
            ->select('callrequest.*', 'astrologers.userId as astrologerUserId')
            ->first();

        if (!$callData) {
            return ['message' => 'Call not found', 'status' => 404];
        }

        $inrUsdRate = DB::table('systemflag')->where('name', 'UsdtoInr')->value('value') ?? 1;
        $billing = $this->getInternalCallBillingSnapshot($callData);
        $perMinuteRate = $billing['chargeAmount'];
        $deduction = (!$callData->isFreeSession || $callData->is_emergency) ? ($minutesToBill * $perMinuteRate) : 0;
        $astrologerCommission = $billing['astrologerCommissionPerMinute'] * max(0, $minutesToBill - 1);
        $adminCommission = $deduction - $astrologerCommission;

        try {
            DB::transaction(function () use (
                $callId,
                $callData,
                $minutesToBill,
                $perMinuteRate,
                $deduction,
                $adminCommission,
                $astrologerCommission,
                $billing,
                $inrUsdRate
            ) {
                if ($deduction > 0) {
                    $userWallet = DB::table('user_wallets')->where('userId', $callData->userId)->lockForUpdate()->first();
                    $walletAmount = (float) ($userWallet->amount ?? 0);

                    if ($walletAmount < $deduction) {
                        throw new \RuntimeException('Insufficient Wallet Balance');
                    }

                    DB::table('user_wallets')
                        ->where('userId', $callData->userId)
                        ->update([
                            'amount' => $walletAmount - $deduction,
                            'updated_at' => Carbon::now(),
                            'modifiedBy' => $callData->userId,
                        ]);

                    $astrologerWallet = DB::table('user_wallets')->where('userId', $callData->astrologerUserId)->lockForUpdate()->first();
                    if ($astrologerWallet) {
                        DB::table('user_wallets')
                            ->where('userId', $callData->astrologerUserId)
                            ->update([
                                'amount' => (float) $astrologerWallet->amount + $astrologerCommission,
                                'updated_at' => Carbon::now(),
                                'modifiedBy' => $callData->astrologerUserId,
                            ]);
                    } else {
                        DB::table('user_wallets')->insert([
                            'userId' => $callData->astrologerUserId,
                            'amount' => $astrologerCommission,
                            'isActive' => 1,
                            'isDelete' => 0,
                            'createdBy' => $callData->astrologerUserId,
                            'modifiedBy' => $callData->astrologerUserId,
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now(),
                        ]);
                    }

                    $orderRequest = [
                        'userId' => $callData->userId,
                        'astrologerId' => $callData->astrologerId,
                        'orderType' => 'call',
                        'payableAmount' => $deduction,
                        'totalPayable' => $deduction,
                        'orderStatus' => 'Complete',
                        'totalMin' => $minutesToBill,
                        'callId' => $callId,
                        'inr_usd_conversion_rate' => $inrUsdRate,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ];
                    DB::table('order_request')->insert($orderRequest);
                    $orderId = DB::getPdo()->lastInsertId();

                    DB::table('wallettransaction')->insert([
                        [
                            'callId' => $callId,
                            'userId' => $callData->userId,
                            'amount' => $deduction,
                            'isCredit' => false,
                            'transactionType' => $billing['transactionType'],
                            'orderId' => $orderId,
                            'astrologerId' => $callData->astrologerId,
                            'createdBy' => $callData->userId,
                            'modifiedBy' => $callData->userId,
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now(),
                            'inr_usd_conversion_rate' => $inrUsdRate,
                        ],
                        [
                            'callId' => $callId,
                            'userId' => $callData->astrologerUserId,
                            'amount' => $astrologerCommission,
                            'isCredit' => true,
                            'transactionType' => $billing['transactionType'],
                            'orderId' => $orderId,
                            'astrologerId' => $callData->astrologerId,
                            'createdBy' => $callData->astrologerUserId,
                            'modifiedBy' => $callData->astrologerUserId,
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now(),
                            'inr_usd_conversion_rate' => $inrUsdRate,
                        ],
                    ]);

                    if ($adminCommission > 0) {
                        DB::table('admin_get_commissions')->insert([
                            'commissionTypeId' => 2,
                            'amount' => $adminCommission,
                            'commissionId' => $billing['commissionId'],
                            'orderId' => $orderId,
                            'createdBy' => $callData->astrologerUserId,
                            'modifiedBy' => $callData->astrologerUserId,
                            'inr_usd_conversion_rate' => $inrUsdRate,
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now(),
                        ]);
                    }
                }

                $existingTotalMin = (int) ($callData->totalMin ?? 0);
                $existingDeduction = (float) ($callData->deduction ?? 0);
                $existingAstrologerDeduction = (float) ($callData->deductionFromAstrologer ?? 0);

                DB::table('callrequest')
                    ->where('id', $callId)
                    ->update([
                        'totalMin' => $existingTotalMin + $minutesToBill,
                        'deduction' => $existingDeduction + $deduction,
                        'deductionFromAstrologer' => $existingAstrologerDeduction + $astrologerCommission,
                        'callRate' => (!$callData->isFreeSession || $callData->is_emergency) ? $perMinuteRate : 0,
                        'inr_usd_conversion_rate' => $inrUsdRate,
                        'updated_at' => Carbon::now(),
                    ]);

                if ($callData->IsSchedule) {
                    DB::table('call_request_apoinments')
                        ->where('callId', $callId)
                        ->update([
                            'status' => $deduction > 0 ? 'Charged' : 'Started',
                            'updated_at' => Carbon::now(),
                        ]);
                }
            });

            return ['message' => 'Call billing processed successfully', 'status' => 200];
        } catch (\RuntimeException $e) {
            return ['message' => $e->getMessage(), 'status' => 400];
        } catch (\Exception $e) {
            return ['message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Internal Call End Logic
     */
    public function endInternalCallRequest($callId, $totalMinInput = null)
    {
        try {
            $callData = DB::table('callrequest')
                ->join('astrologers', 'astrologers.id', '=', 'callrequest.astrologerId')
                ->join('users', 'users.id', '=', 'callrequest.userId')
                ->where('callrequest.id', '=', $callId)
                ->select('callrequest.*', 'users.name', 'astrologers.name as astrologerName', 'astrologers.userId as astrologerUserId')
                ->first();

            if (!$callData)
                return ['message' => 'Call not found', 'status' => 404];

            // Direct DB updates
            DB::table('astrologers')->where('id', '=', $callData->astrologerId)
                ->update(['callStatus' => 'Online', 'chatStatus' => 'Online']);

            $updatedAt = Carbon::parse($callData->updated_at);
            $totalSeconds = $updatedAt->diffInSeconds(Carbon::now());
            if ($totalSeconds > $callData->call_duration) {
                $totalSeconds = $callData->call_duration;
            }

            $actualMinutes = max(0, (int) ceil(($totalMinInput ?? $totalSeconds) / 60));
            $selectedMinutes = max(0, (int) ceil($callData->call_duration / 60));
            $alreadyBilledMinutes = (int) DB::table('order_request')
                ->where('orderType', 'call')
                ->where('callId', $callId)
                ->sum('totalMin');

            if ($alreadyBilledMinutes <= 0 && $selectedMinutes > 0) {
                $billingResult = $this->processInternalCallBilling($callId, $selectedMinutes);
                if (($billingResult['status'] ?? 500) !== 200) {
                    return $billingResult;
                }
                $callData = DB::table('callrequest')->where('id', $callId)->first();
                $alreadyBilledMinutes = $selectedMinutes;
            }

            DB::table('callrequest')
                ->where('id', '=', $callId)
                ->update([
                    'callStatus' => 'Completed',
                    'totalMin' => $alreadyBilledMinutes > 0 ? $alreadyBilledMinutes : $actualMinutes,
                    'updated_at' => Carbon::now(),
                ]);

            if (!empty($callData->astrologerId)) {
                DB::table('astrologers')->where('id', $callData->astrologerId)->increment('totalOrder');
            }

            return ['message' => 'Call Ended Successfully', 'status' => 200];
        } catch (\Exception $e) {
            return ['message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Internal Reject Old Requests
     */
    public function rejectOldRequestsInternal()
    {
        try {
            $oneMinuteAgo = Carbon::now()->subMinute();

            $pendingChatRequests = \App\Models\UserModel\ChatRequest::where('chatStatus', 'Pending')
                ->where('updated_at', '<', $oneMinuteAgo)
                ->get();
            foreach ($pendingChatRequests as $chatRequest) {
                $this->rejectInternalChatRequest($chatRequest->id);
            }

            $pendingCallRequests = \App\Models\UserModel\CallRequest::where('callStatus', 'Pending')
                ->where('updated_at', '<', $oneMinuteAgo)
                ->get();
            foreach ($pendingCallRequests as $callRequest) {
                $this->rejectInternalCallRequest($callRequest->id);
            }

            return ['message' => 'Old requests processed', 'status' => 200];
        } catch (\Exception $e) {
            return ['message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Internal Get Current Duration
     */
    public function getInternalcurrentDuration($chatId)
    {
        try {
            $chat = DB::table('chatrequest')->where('id', $chatId)->select("chat_duration", "chatStatus")->first();
            if ($chat) {
                if ($chat->chatStatus == 'Confirmed') {
                    DB::table('chat_last_interactions')->updateOrInsert(
                        ['chatId' => $chatId],
                        ['last_interaction_time' => Carbon::now(), 'updated_at' => Carbon::now()]
                    );
                }
                return ['chatDuration' => $chat->chat_duration, 'status' => 200];
            }
            return ['message' => 'Chat Request not found', 'status' => 404];
        } catch (\Exception $e) {
            return ['message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Get Chat Request internally
     */
    public function getInternalChatRequest($astrologerId, $startIndex = null, $fetchRecord = null)
    {
        try {
            $subquery = DB::table('intakeform')
                ->whereIn('id', function ($query) {
                    $query->selectRaw('MAX(id)')
                        ->from('intakeform')
                        ->groupBy('userId');
                });

            $chatRequest = DB::table('chatrequest')
                ->join('users', 'users.id', '=', 'chatrequest.userId')
                ->join('astrologers', 'astrologers.id', '=', 'chatrequest.astrologerId')
                ->leftJoinSub($subquery, 'intakeform', 'intakeform.userId', '=', 'chatrequest.userId')
                ->leftJoin('user_device_details', 'user_device_details.userId', 'users.id')
                ->where('chatrequest.astrologerId', '=', $astrologerId)
                ->where('chatrequest.chatStatus', '=', 'Pending')
                ->selectRaw(
                    'users.*,
                      chatrequest.id as chatId, chatrequest.senderId, user_device_details.fcmToken,user_device_details.subscription_id,
                     chatrequest.chat_duration, chatrequest.created_at as chatcreatedat, chatrequest.astrologerId,
                     chatrequest.userId,
                     astrologers.userId as astroUserId,
                     COALESCE(NULLIF(users.name, ""), intakeform.name) as name,
                     COALESCE(NULLIF(users.birthDate, NULL), intakeform.birthDate) as birthDate,
                     COALESCE(NULLIF(users.birthTime, NULL), intakeform.birthTime) as birthTime,
                     COALESCE(NULLIF(users.birthPlace, NULL), intakeform.birthPlace) as birthPlace'
                )
                ->orderByDesc('chatrequest.created_at');

            if ($startIndex !== null && $fetchRecord !== null) {
                $chatRequest->skip($startIndex)->take($fetchRecord);
            }

            $keywords = DB::table('block-keywords')->get(['type', 'pattern']);

            return json_decode(json_encode([
                'message' => 'getChatRequest Successfully',
                'status' => 200,
                'recordList' => [
                    'chatRequest' => $chatRequest->get(),
                    'keywords' => $keywords,
                ]
            ]), true);
        } catch (\Exception $e) {
            return ['message' => $e->getMessage(), 'status' => 500, 'error' => false];
        }
    }

    /**
     * Get Call Request internally
     */
    public function getInternalCallRequest($astrologerId, $startIndex = null, $fetchRecord = null)
    {
        try {
            $subquery = DB::table('intakeform')
                ->whereIn('id', function ($query) {
                    $query->selectRaw('MAX(id)')
                        ->from('intakeform')
                        ->groupBy('userId');
                });

            $callRequest = DB::table('callrequest')
                ->join('users', 'users.id', '=', 'callrequest.userId')
                ->leftJoinSub($subquery, 'intakeform', 'intakeform.userId', '=', 'callrequest.userId')
                ->leftJoin('user_device_details', 'user_device_details.userId', 'users.id')
                ->where('astrologerId', '=', $astrologerId)
                ->where('callStatus', '=', 'Pending')
                ->selectRaw(
                    'users.*,
                 callrequest.id as callId, callrequest.userId, callrequest.astrologerId,
                 callrequest.callStatus, callrequest.channelName, callrequest.token, callrequest.totalMin,
                 callrequest.inr_usd_conversion_rate, callrequest.callRate, callrequest.deduction,
                 callrequest.call_duration, callrequest.created_at as callcreatedat, callrequest.updated_at,
                 callrequest.deductionFromAstrologer, callrequest.sId, callrequest.sId1,
                 callrequest.chatId, callrequest.isFreeSession, callrequest.call_type, callrequest.call_method,
                 callrequest.validated_till, callrequest.is_emergency, callrequest.IsSchedule,
                 CONCAT(callrequest.schedule_date, " ", callrequest.schedule_time) as schedule_datetime,
                 COALESCE(NULLIF(users.name, NULL), intakeform.name) as name,
                 COALESCE(NULLIF(users.birthDate, NULL), intakeform.birthDate) as birthDate,
                 COALESCE(NULLIF(users.birthTime, NULL), intakeform.birthTime) as birthTime,
                 COALESCE(NULLIF(users.birthPlace, NULL), intakeform.birthPlace) as birthPlace'
                )
                ->orderByDesc('callrequest.created_at');

            if ($startIndex !== null && $fetchRecord !== null) {
                $callRequest->skip($startIndex)->take($fetchRecord);
            }
            $results = $callRequest->get();

            foreach ($results as $request) {
                $userDeviceDetail = DB::table('user_device_details')->where('userId', $request->id)->first();
                if ($userDeviceDetail) {
                    $request->fcmToken = $userDeviceDetail->fcmToken;
                }
            }

            return json_decode(json_encode([
                'messge' => 'getCallRequest Successfully',
                'status' => 200,
                'recordList' => $results,
            ]), true);
        } catch (\Exception $e) {
            return ['message' => $e->getMessage(), 'status' => 500, 'error' => false];
        }
    }

    /**
     * Get User Report internally
     */
    public function getInternalUserReport($astrologerId)
    {
        try {
            $userReport = \App\Models\UserModel\UserReport::join('users', 'users.id', '=', 'user_reports.userId')
                ->join('report_types', 'report_types.id', '=', 'user_reports.reportType')
                ->where('astrologerId', '=', $astrologerId)
                ->whereNull('reportFile')
                ->select('user_reports.*', 'users.name as userName', 'users.profile', 'users.contactNo', 'report_types.reportImage', 'report_types.title as reportType')
                ->orderBy('user_reports.id', 'DESC')
                ->get();

            return json_decode(json_encode([
                'recordList' => $userReport,
                'status' => 200,
            ]), true);
        } catch (\Exception $e) {
            return ['error' => false, 'message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Get User Report Request By ID internally
     */
    public function getInternalUserReportRequestById($id)
    {
        try {
            $userReport = \App\Models\UserModel\UserReport::join('users', 'users.id', '=', 'user_reports.userId')
                ->join('report_types', 'report_types.id', '=', 'user_reports.reportType')
                ->where('user_reports.id', '=', $id)
                ->whereNull('reportFile')
                ->select('user_reports.*', 'users.name as userName', 'users.profile', 'users.contactNo', 'report_types.reportImage', 'report_types.title as reportType')
                ->orderBy('user_reports.id', 'DESC')
                ->get();

            return json_decode(json_encode([
                'recordList' => $userReport,
                'status' => 200,
            ]), true);
        } catch (\Exception $e) {
            return ['error' => false, 'message' => $e->getMessage(), 'status' => 500];
        }
    }


    /**
     * Get System Flags internally
     */
    public function getInternalSystemFlag()
    {
        try {
            $systemFlag = SystemFlag::all();

            foreach ($systemFlag as $flag) {
                if ($flag->value && preg_match('/\.(jpg|jpeg|png|gif|mp4|mov|avi)$/i', $flag->value)) {
                    $imagePath = str_replace('public/', '', $flag->value);
                    $flag->value = asset($imagePath);
                }
            }

            return json_decode(json_encode([
                'recordList' => $systemFlag,
                'status' => 200,
            ]), true);
        } catch (\Exception $e) {
            return [
                'error' => false,
                'message' => $e->getMessage(),
                'status' => 500,
                'recordList' => [],
            ];
        }
    }

    /**
     * Get Report Types internally
     */
    public function getInternalReportTypes($reqData = [])
    {
        try {
            $reportTypes = ReportType::query();
            if (isset($reqData['id'])) {
                $reportTypes->where('id', '=', $reqData['id']);
            }
            $reportTypeRecords = $reportTypes->get();
            return json_decode(json_encode([
                'recordList' => $reportTypeRecords,
                'status' => 200,
                'message' => 'Success',
            ]), true);
        } catch (\Exception $e) {
            return ['error' => true, 'message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Get User Report History internally
     */
    public function getInternalUserReportHistory($reqData)
    {
        try {
            $userId = $reqData['userId'] ?? null;
            if (!$userId) {
                return ['success' => false, 'message' => 'User ID is required', 'status' => 400];
            }

            $user = User::where('id', $userId)->get();
            if ($user->isEmpty()) {
                return ['success' => false, 'message' => 'User not found', 'status' => 404];
            }

            $startIndex = $reqData['startIndex'] ?? null;
            $fetchRecord = $reqData['fetchRecord'] ?? null;

            $reportHistoryQuery = UserReport::join('astrologers as astro', 'astro.id', '=', 'user_reports.astrologerId')
                ->join('report_types', 'report_types.id', '=', 'user_reports.reportType')
                ->where('user_reports.userId', '=', $userId);

            $reportHistoryCount = $reportHistoryQuery->count();

            $reportHistoryQuery->select('user_reports.*', 'astro.id as astrologerId', 'astro.name as astrologerName', 'astro.contactNo', 'report_types.title', 'astro.profileImage', 'astro.reportRate as reportPrice');
            $reportHistoryQuery->orderBy('user_reports.id', 'DESC');

            if ($startIndex !== null && $fetchRecord !== null) {
                $reportHistoryQuery->skip($startIndex)->take($fetchRecord);
            }

            $reportHistory = $reportHistoryQuery->get();

            foreach ($reportHistory as $report) {
                $report->isFileUpload = !empty($report->reportFile);
            }

            $user[0]->reportRequest = [
                'totalCount' => $reportHistoryCount,
                'reportHistory' => $reportHistory,
            ];

            return json_decode(json_encode([
                'recordList' => $user,
                'status' => 200,
                'message' => 'Success',
            ]), true);
        } catch (\Exception $e) {
            return ['error' => true, 'message' => $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Resolves the user from the request, checking API guard, web guard, and tokens.
     */
    public function resolveApiUser($req)
    {
        try {
            // Try API guard first (JWT)
            if (Auth::guard('api')->check()) {
                return Auth::guard('api')->user();
            }

            // Try web guard
            if (Auth::check()) {
                return Auth::user();
            }

            // Try the global authcheck() function used in frontend
            if (function_exists('authcheck')) {
                $user = authcheck();
                if ($user) {
                    return $user;
                }
            }

            // Try parsing JWT manually if token is present
            $token = $req->input('token') ?: $req->bearerToken();
            if ($token) {
                try {
                    \Tymon\JWTAuth\Facades\JWTAuth::setToken($token);
                    return \Tymon\JWTAuth\Facades\JWTAuth::authenticate();
                } catch (\Exception $e) {
                    // Ignore and fallback to null
                }
            }

            return null;
        } catch (\Exception $e) {
            return null;
        }
    }
}
