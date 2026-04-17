<?php

use Symfony\Component\HttpFoundation\Session\Session;
use Illuminate\Support\Facades\Artisan;
use App\Models\AstrologerModel\AstrologerStory;
use Illuminate\Support\Facades\DB;
use App\Models\AdminModel\SystemFlag;
use App\Models\UserModel\User;
use App\Models\UserModel\UserWallet;
use Carbon\Carbon;

if (astroauthcheck()) {
    $session = new Session();
    $token = $session->get('astrotoken');
    Artisan::call('cache:clear');

    $userId = astroauthcheck()['id'];
    $astrologerId = astroauthcheck()['astrologerId'];

    // Get Profile (internal equivalent of api/getProfile)
    $astrologerRecord = \App\Models\Astrologer::find($astrologerId);
    $userRecord = User::find($userId);
    if ($userRecord) {
        $userWallet = UserWallet::where('userId', $userId)->first();
        $walletAmount = $userWallet ? $userWallet->amount : 0;
        $userRecord->totalWalletAmount = ($userRecord->countryCode === '+91') ? $walletAmount : (function_exists('convertinrtousd') ? convertinrtousd($walletAmount) : $walletAmount);
        if (!empty($userRecord->profile)) {
            $userRecord->profile = asset(str_replace('\\', '/', $userRecord->profile));
        } else {
            $userRecord->profile = asset('build/assets/images/person.png');
        }
        $getProfile = ['success' => true, 'data' => $userRecord, 'status' => 200];
    } else {
        $getProfile = ['success' => false, 'status' => 404];
    }

    // Get Profile Boost (internal equivalent of api/getProfileboost)
    $profileboostListing = \App\Models\ProfileBoost::first();
    if ($profileboostListing) {
        $monthlyBoostCount = \App\Models\ProfileBoosted::where('astrologer_id', $astrologerId)
            ->whereYear('boosted_datetime', Carbon::now()->year)
            ->whereMonth('boosted_datetime', Carbon::now()->month)
            ->count();
        $profileboostListing->remaining_boost = $profileboostListing->profile_boost - $monthlyBoostCount;
        $profileBoostData = ['recordList' => $profileboostListing, 'status' => 200];
    } else {
        $profileBoostData = ['recordList' => null, 'status' => 200];
    }

    // Get User Notification (internal equivalent of api/getUserNotification)
    $notifications = DB::table('user_notifications')
        ->where('userId', '=', $userId)
        ->orderBy('id', 'DESC')
        ->get();
    $getUserNotification = ['recordList' => $notifications, 'status' => 200];

    $chatrequest = DB::table('chatrequest')
        ->where('userId', $userId)
        ->get();

    $twentyFourHoursAgo = Carbon::now()->subHours(24);
    $stories = AstrologerStory::select(
        '*',
        DB::raw('(Select Count(story_view_counts.id) as StoryViewCount from story_view_counts where storyId=astrologer_stories.id) as StoryViewCount'),
    )
    ->where('created_at', '>=', $twentyFourHoursAgo)
    ->where('created_at', '<=', Carbon::now())
    ->where('astrologerId', $astrologerId)
    ->orderBy('created_at', 'DESC')
    ->get();
}

$logo = DB::table('systemflag')->where('name', 'AdminLogo')->select('value')->first();
$appName = DB::table('systemflag')->where('name', 'AppName')->select('value')->first();
$agoraAppIdValue = DB::table('systemflag')->where('name', 'AgoraAppId')->select('value')->first();
$agorcertificateValue = DB::table('systemflag')->where('name', 'AgoraAppCertificate')->select('value')->first();
$channel_name = 'AstrowayGuruLive_' . (astroauthcheck() ? astroauthcheck()['astrologerId'] : 0) . '';

$astrologerIdForLive = astroauthcheck() ? DB::table('liveastro')
    ->where('astrologerId', astroauthcheck()['astrologerId'])
    ->select('astrologerId')
    ->first() : null;

// Get System Flags (internal equivalent of api/getSystemFlag)
$systemFlags = SystemFlag::all();
foreach ($systemFlags as $flag) {
    if ($flag->value && preg_match('/\.(jpg|jpeg|png|gif|mp4|mov|avi)$/i', $flag->value)) {
        $flag->value = full_asset_path($flag->value);
    }
}
$getsystemflag = collect($systemFlags);
    $currency = SystemFlag::where('name', 'currencySymbol')->first();
    $OneSignalAppId = SystemFlag::where('name', 'OneSignalAppId')->first();
    $appId = $getsystemflag->where('name', 'firebaseappId')->first();
    $measurementId = $getsystemflag->where('name', 'firebasemeasurementId')->first();
    $messagingSenderId = $getsystemflag->where('name', 'firebasemessagingSenderId')->first();
    $storageBucket = $getsystemflag->where('name', 'firebasestorageBucket')->first();
    $projectId = $getsystemflag->where('name', 'firebaseprojectId')->first();
    $authDomain = $getsystemflag->where('name', 'firebaseauthDomain')->first();
    $databaseURL = $getsystemflag->where('name', 'firebasedatabaseURL')->first();
    $apiKey = $getsystemflag->where('name', 'firebaseapiKey')->first();
    $otplessAppId = $getsystemflag->where('name', 'otplessAppId')->first();

    $getsystemflags = DB::table('systemflag')
    ->get();
    $freekundali = $getsystemflags->where('name', 'FreeKundali')->first();
    $kundali_matching = $getsystemflags->where('name', 'KundaliMatching')->first();
    $panchang = $getsystemflags->where('name', 'TodayPanchang')->first();
    $blog = $getsystemflags->where('name', 'Blog')->first();
    $shop = $getsystemflags->where('name', 'Astromall')->first();
    $daily_horoscope = $getsystemflags->where('name', 'DailyHoroscope')->first();
    $Livesection = $getsystemflag->where('name', 'Livesection')->first();
    $puja = $getsystemflags->where('name', 'Puja')->first();
    $astologerliveSection = DB::table('astrologers')
    ->where('id', astroauthcheck()['astrologerId'])
    ->select('live_sections')
    ->first();

    ?>

    <style>
        body.modal-open {
            overflow-y: scroll !important;
        }

        .scrollable-menu {
            max-height: 450px;
            /* Adjust this value as needed */
            overflow-y: auto;

        }

        .pac-container {
            z-index: 10000 !important;
        }

        .pac-container:after {
            content: none !important;
        }

        .dropdown-menu.show {
            display: block;
        }

        .btn-chataccept {
            border-radius: 30px;
            border: 1px solid #5bbe2a;
            background-color: #5bbe2a !important;
            color: white !important;
        }

        .btn-chatreject {
            border-radius: 30px;
            border: 1px solid #ee4e5e;
            background-color: #ffffff !important;
            color: #ee4e5e !important;
        }

        .btn.clear-notification {
            font-size: 15px !important;
            padding: 8px 30px !important;
        }

        .btn.clear-notification:hover,
        .btn.clear-notification:focus,
        .btn.clear-notification:active {
            color: #fff !important;
            background: #ee4e5e !important;
        }

        @media screen and (max-width: 520px) {
            #notificationList {
                width: 370px !important;
            }

        }


        .hidden {
            display: none;
        }


        .profilediv {
            border-radius: 50%;
            display: inline-block;
            padding: 3px;
            background: linear-gradient(#fffefe 0 0) padding-box, linear-gradient(to right, #9c20aa, #fb3570) border-box;
            border: 3px solid transparent;
        }


        .navbar-collapse {
            position: unset !important;
        }

        .header {
            background: var(--theme-purple-dark) !important;
        }

        nav.navbar.top-navbar {
            background: var(--theme-purple-dark) !important;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .navbar-expand-lg .navbar-nav .nav-link {
            padding-right: 0.9rem;
            padding-left: 0.9rem;
        }

        .astro-header-notification-btn,
        .astro-header-notification-btn i {
            color: #fff !important;
        }

        @media (max-width: 576px) {
            .nav-link-mobile {
                border-bottom: 1px solid #dee2e6;
                /* Add the border */
            }
        }

        @media (max-width: 767.98px) {
            .astroway-logo-subtext {
                display: none !important;
            }
        }

        .pac-container {
            z-index: 10000 !important;
        }

        .pac-container:after {
            content: none !important;
        }

        @media (max-width: 767px) {
            li .liveastro {
                display: none !important;
            }
        }

        .navbar-nav .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-size: 15px;
            transition: color 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: #fff !important;
        }

        .navbar-nav .nav-link img {
            margin-right: 6px;
            filter: brightness(0) invert(1);
        }

        /* Fixed Top Bar Layout for Mobile */
        @media (max-width: 991.98px) {
            .navbar .container {
                flex-wrap: wrap !important;
                justify-content: space-between !important;
            }
            .navbar-collapse {
                width: 100%;
                order: 3;
                background: var(--theme-purple-dark);
                margin: 0 -15px;
                padding: 10px 15px 20px;
                z-index: 2000;
                position: absolute;
                top: 100%;
                left: 15px;
                right: 15px;
                width: calc(100% - 30px);
                border-radius: 0 0 12px 12px;
                box-shadow: 0 15px 30px rgba(0,0,0,0.3);
            }
            .navbar-toggler {
                order: 1;
            }
            .astroway-logo-ntext {
                display: none !important;
            }
        }

        .nav-item.dropdown .dropdown-toggle::after {
            vertical-align: middle;
        }

        /* Dropdown Styling */
        .dropdown-menu {
            background-color: var(--theme-purple-dark) !important;
            border: 1px solid rgba(255,255,255,0.1) !important;
        }

        .dropdown-item {
            color: rgba(255,255,255,0.85) !important;
            font-size: 14px;
            padding: 10px 20px !important;
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background-color: rgba(255,255,255,0.05) !important;
            color: #fff !important;
        }

        .dropdown-item i {
            width: 20px;
            text-align: center;
        }

        .dropdown-divider {
            border-top: 1px solid rgba(255,255,255,0.1) !important;
        }

        .namedisplay h6 {
            color: #fff !important;
        }
    </style>

    <?php if(session('success')): ?>
    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    

    <div class="modal fade rounded mt-2 mt-md-5 " id="storymodal" tabindex="-1" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title font-weight-bold">
                        Story Form
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body pt-0 pb-0">
                    <div class="bg-white body">
                        <div class="row ">
                            <div class="col-lg-12 col-12 ">
                                <div class="mb-3 ">
                                    <form class="px-3 font-14" method="post" id="storyForm" enctype="multipart/form-data">
                                        <div class="row">
                                            <div class="col-12 col-md-12 py-2">
                                                <div class="form-group">
                                                    <label for="Type">Select Type <span
                                                            class="color-red">*</span></label>
                                                    <select class="form-control" id="Type" name="mediaType"
                                                        onchange="toggleInputFields()">
                                                        <option value="text">Text</option>
                                                        <option value="image">Image</option>
                                                        <option value="video">Video</option>
                                                    </select>
                                                    <input type="hidden" name="astrologerId"
                                                        value="<?php echo e(astroauthcheck()['astrologerId']); ?>">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-12 py-2 hidden" id="text-input-group">
                                                <div class="form-group mb-0">
                                                    <label for="textInput">Text<span class="color-red">*</span></label>
                                                    <input id="textInput" name="media"
                                                        class="form-control border-pink matchInTxt shadow-none">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-12 py-2 hidden" id="image-input-group">
                                                <div class="form-group mb-0">
                                                    <label for="fileInput">File<span class="color-red">*</span></label>
                                                    <input type="file" id="fileInput" name="media[]" multiple
                                                        accept=".jpeg, .png, .gif" style="height:44px;"
                                                        class="form-control border-pink matchInTxt shadow-none">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-12 py-2 hidden" id="video-input-group">
                                                <div class="form-group mb-0">
                                                    <label for="videoFileInput">File<span class="color-red">*</span></label>
                                                    <input type="file" id="videoFileInput" name="videoMedia"
                                                        accept="video/*" style="height:44px;"
                                                        class="form-control border-pink matchInTxt shadow-none">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-12 py-3">
                                            <div class="row">
                                                <div class="col-12 pt-md-3 text-center mt-2">
                                                    <button class="font-weight-bold ml-0 w-100 btn btn-chat"
                                                        id="callloaderintakeBtn" type="button" style="display:none;"
                                                        disabled>
                                                        <span class="spinner-border spinner-border-sm" role="status"
                                                            aria-hidden="true"></span> Loading...
                                                    </button>
                                                    <button type="submit" class="btn btn-block btn-chat px-4 px-md-5 mb-2"
                                                        id="storyBtn">Upload Story</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    

    <!-- Story Modal -->
    <div class="modal fade" id="storyModal" tabindex="-1" aria-labelledby="storyModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <img id="astrologerProfileImage" src="" alt="Astrologer Profile Image" class="rounded-circle"
                        style="height: 40px;width:40px">
                    <span class="modal-title mt-2 ml-2" id="astrologerName"></span>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                        <ol class="carousel-indicators" id="carouselIndicators"></ol>
                        <div class="carousel-inner" id="carouselInner"></div>
                        <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button"
                            data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="carousel-control-next" href="#carouselExampleIndicators" role="button"
                            data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Next</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>



    


    <div class="header">
        <nav class="navbar navbar-expand-lg navbar-dark top-navbar py-2">
            <div class="container d-flex align-items-center">
                <!-- Left: Toggle + Logo -->
                <div class="d-flex align-items-center flex-shrink-0 order-1">
                    <button class="navbar-toggler mr-2 border-0 shadow-none" type="button" data-toggle="collapse" data-target="#navbarNav"
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <a class="text-decoration-none" href="<?php echo e(route('front.astrologerindex')); ?>">
                        <div class="d-flex align-items-center">
                            <img src="<?php echo e(full_asset_path($logo->value)); ?>" alt="<?php echo e($appName->value); ?>" class="img-fluid" width="45"
                                height="45">
                            <div class="astroway-logo-ntext ml-2 d-none d-sm-block">
                                <p class="astroway-logo-text notranslate text-white m-0 font-weight-bold" style="font-size: 1.1rem; line-height: 1.1;"><?php echo e($appName->value); ?></p>
                                <span class="astroway-logo-subtext notranslate text-white-50" style="font-size: 10px;">Expert Consultants</span>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Right Portion: Live + Profile + Notify (Stay at Top) -->
                <div class="d-flex align-items-center order-2 order-lg-3 flex-shrink-0 ml-auto mr-lg-0">
                    <div class="d-flex align-items-center">
                        <?php
                            $astrologerId = astroauthcheck()['astrologerId'];
                            $astologerliveSectionCheck = DB::table('liveastro')
                                ->where('astrologerId', $astrologerId)
                                ->first();
                        ?>
                        
                        <li class="list-inline-item liveastro d-none d-md-block" style="margin-right: 15px;">
                            <div class="dropdown liveastro">
                                <a class="btn btn-outline-light btn-sm dropdown-toggle px-2 py-1" href="#" role="button"
                                    id="" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa-solid fa-sun me-1"></i> Live
                                </a>

                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2 rounded-3"
                                    style="min-width: 220px;">
                                    <li>
                                        <div class="d-grid gap-2 p-2">
                                            <input type="hidden" name="astrologerId" value="<?php echo e($astrologerId); ?>">
                                            <a href="<?php echo e(route('front.talkList')); ?>" id="goLiveBtn"
                                                class="btn btn-gradient goLiveBtn w-100">
                                                <i class="fa-solid fa-circle-play mr-2"></i> Go Live
                                            </a>
                                        </div>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a href="javascript:void(0);" id="ScheduleLiveBtn" class="dropdown-item d-flex align-items-center fw-semibold text-warning ScheduleLiveBtn">
                                            <i class="fa-solid fa-video me-2"></i> &nbsp;&nbsp; Live Schedule
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a href="<?php echo e(route('astro.schedules')); ?>" class="dropdown-item d-flex align-items-center fw-semibold text-info">
                                            <i class="fa-solid fa-list-ul me-2"></i> &nbsp;&nbsp; Schedule List
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <?php if(astroauthcheck()): ?>
                        <li class="list-inline-item mr-2">
                            <div class="dropdown">
                                <a class="btn dropdown-toggle p-0" role="button" id="dropdownMenuLink"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <?php if(astroauthcheck()['profile']): ?>
                                    <img src="<?php echo e(full_asset_path(astroauthcheck()['profile'])); ?>" alt="User"
                                        class="img-fluid" style="height: 38px;width:38px;border-radius:50%; border: 2px solid rgba(255,255,255,0.2)">
                                    <?php else: ?>
                                    <img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/images/user-img.png')); ?>"
                                        alt="" class="psychic-img img-fluid rounded-circle" style="height: 38px;width:38px;">
                                    <?php endif; ?>
                                </a>
                                <div class="dropdown-menu user-options fadeInUp5px dropdown-menu-right" aria-labelledby="dropdownMenuLink" style="z-index: 2500; min-width: 220px;">
                                    <ul class="p-0 m-0 list-unstyled">
                                        <li class="namedisplay d-block text-center border-bottom pb-2 mb-2" style="border-color: rgba(255,255,255,0.1) !important;">
                                            <h6 class="m-0 font-weight-bold px-3 mt-2"><?php echo e(astroauthcheck()['name'] ?: 'User'); ?></h6>
                                        </li>
                                        <li><a class="dropdown-item py-2" href="<?php echo e(route('front.profileupdate')); ?>"><i class="fa-solid fa-user mr-2 text-white-50"></i> My Account</a></li>
                                        <li><a class="dropdown-item py-2 d-flex justify-content-between align-items-center" href="<?php echo e(route('front.getAstrologerWallet')); ?>">
                                            <span><i class="fa-solid fa-wallet mr-2 text-white-50"></i> My Wallet</span>
                                            <span class="badge badge-pill badge-primary px-2"><?php if($walletType == 'coin'): ?><img src="<?php echo e(asset($coinIcon)); ?>" alt="" width="12"><?php else: ?><?php echo e($currency['value']); ?><?php endif; ?> <?php echo e($getProfile['data']['totalWalletAmount']); ?></span>
                                        </a></li>
                                        <li><a class="dropdown-item py-2 d-flex justify-content-between align-items-center" href="javascript:void(0)" onclick="copyToClipboard('<?php echo e($astrologerRecord->coupon_code ?? ''); ?>')">
                                            <span><i class="fa-solid fa-ticket mr-2 text-white-50"></i>Coupon</span>
                                            <span class="badge badge-pill badge-success px-2"><?php echo e($astrologerRecord->coupon_code ?? 'N/A'); ?></span>
                                        </a></li>
                                        <li><a class="dropdown-item py-2" href="<?php echo e(route('front.getAstrologerChat')); ?>"><i class="fa-solid fa-comment-dots mr-2 text-white-50"></i> My Chats</a></li>
                                        <li><a class="dropdown-item py-2" href="<?php echo e(route('front.getAstrologerCall')); ?>"><i class="fa-solid fa-phone mr-2 text-white-50"></i> My Calls</a></li>
                                        <li><a class="dropdown-item py-2" href="<?php echo e(route('front.getAstrologerReport')); ?>"><i class="fa-solid fa-file-lines mr-2 text-white-50"></i> My Report</a></li>
                                        <li><a class="dropdown-item py-2" href="<?php echo e(route('front.followerslist')); ?>"><i class="fa-solid fa-users mr-2 text-white-50"></i> My Followers</a></li>
                                        <li><a class="dropdown-item py-2" href="<?php echo e(route('front.astrologers.puja-list')); ?>"><i class="fa-solid fa-om mr-2 text-white-50"></i> My Puja Lists</a></li>
                                        <li><a class="dropdown-item py-2" href="<?php echo e(route('front.pujalist')); ?>"><i class="fa-solid fa-clipboard-list mr-2 text-white-50"></i> Puja Order Lists</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item py-2 text-danger" href="javascript:void(0)" onclick="logout()"><i class="fa-solid fa-right-from-bracket mr-2"></i> Sign Out</a></li>
                                    </ul>
                                </div>
                            </div>
                        </li>

                        <li class="list-inline-item mr-1">
                            <div class="dropdown">
                                <a class="btn p-0 astro-header-notification-btn position-relative" style="width: 32px" role="button" id="notifyLink" data-toggle="dropdown">
                                    <i class="fa-solid fa-bell" style="font-size: 1.2rem;"></i>
                                    <span class="badge badge-danger badge-counter position-absolute" id="notificationCount" style="top: -5px; right: -5px; font-size: 10px;">0</span>
                                </a>
                                <div class="dropdown-menu user-options fadeInUp5px dropdown-menu-right scrollable-menu" style="min-width: 250px; z-index: 2100;">
                                    <ul id="notificationList" class="p-0 m-0">
                                        <!-- Notifications loaded via JS -->
                                    </ul>
                                    <div class="text-center p-2 border-top">
                                        <a href="javascript:void(0)" class="small text-muted" id="clearNotifications">Clear All</a>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Center/Full-width: Navigation Menu (Collapsible) -->
                <div class="collapse navbar-collapse order-3 order-lg-2 flex-grow-1 justify-content-center" id="navbarNav">
                    <ul class="navbar-nav align-items-center w-100 justify-content-center pt-3 pt-lg-0">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle font-weight-semi-bold" href="#"
                                id="matchingDropdown" role="button" data-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false">
                                <img src="<?php echo e(full_asset_path($freekundali->value)); ?>" alt="" height="18" width="18"> Kundali
                            </a>
                            <div class="dropdown-menu shadow border-0" aria-labelledby="matchingDropdown">
                                <a class="dropdown-item" href="<?php echo e(route('front.astrologers.kundaliMatch')); ?>">Kundali
                                    Matching</a>
                                <a class="dropdown-item" href="<?php echo e(route('front.astrologers.getkundali')); ?>">Free Janam
                                    Kundali</a>
                            </div>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link font-weight-semi-bold"
                                href="<?php echo e(route('front.astrologers.getPanchang')); ?>"><img src="<?php echo e(full_asset_path($panchang->value)); ?>" alt="" height="18" width="18"> Panchang</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link font-weight-semi-bold"
                                href="<?php echo e(route('front.astrologers.horoScope')); ?>"><img src="<?php echo e(full_asset_path($daily_horoscope->value)); ?>" alt="" height="18" width="18"> Horoscope</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link font-weight-semi-bold"
                                href="<?php echo e(route('front.astrologers.getBlog')); ?>"><img src="<?php echo e(full_asset_path($blog->value)); ?>" alt="" height="18" width="18"> Blog</a>
                        </li>

                        <!-- Mobile specific buttons inside collapse -->
                        <div class="d-lg-none mt-3 border-top pt-3 w-100" style="color:white">
                            <li class="nav-item mb-2 text-center text-white">
                                <input type="hidden" name="astrologerId" value="<?php echo e(astroauthcheck()['astrologerId']); ?>">
                                <a href="<?php echo e(route('front.talkList')); ?>" class="btn btn-chat w-100 text-white"><i class="fa-solid fa-circle-play mr-2"></i> Go Live</a>
                            </li>

                            <li class="nav-item mb-2 text-center text-white">
                                <a href="javascript:void(0);" id="mobileScheduleLiveBtn" class="btn btn-chat w-100 text-white">
                                    <i class="fa-solid fa-video mr-2"></i> Live Schedule
                                </a>
                            </li>

                            <li class="nav-item mb-2 text-center text-white">
                                <a href="<?php echo e(route('astro.schedules')); ?>" class="btn btn-chat w-100 text-white"><i class="fa-solid fa-list-ul mr-2"></i> Schedule List</a>
                            </li>
                        </div>
                    </ul>
                </div>

                </div>
            </div>
        </nav>



       
    </div>


    <div class="modal fade" id="scheduleModal" tabindex="-1" aria-labelledby="scheduleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3">

                <!-- Header -->
                <div class="modal-header">
                    <h5 class="modal-title" id="scheduleModalLabel">Upcomming Live Session</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">X</button>
                </div>

                <!-- Body -->
                <div class="modal-body">
                  <form id="scheduleForm">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="astrologerId" value="<?php echo e(astroauthcheck()['astrologerId']); ?>">

                    <div class="mb-3">
                      <label for="scheduleDate" class="form-label">Select Date</label>
                      <input type="date" class="form-control" id="scheduleDate" name="schedule_live_date" required>
                    </div>

                    <div class="mb-3">
                      <label for="scheduleTime" class="form-label">Select Time</label>
                      <input type="time" class="form-control" id="scheduleTime" name="schedule_live_time" required>
                    </div>
                  </form>
                </div>
                <!-- Footer -->
                <div class="modal-footer">
                    <button type="submit" form="scheduleForm" class="btn btn-primary">Save Schedule</button>
                </div>

            </div>
        </div>
    </div>

    <!-- Script -->
    <style>
        .btn-gradient {
            background: linear-gradient(135deg, #4F46E5, #3B82F6);
            color: #fff;
            border: none;
            transition: all 0.3s ease-in-out;
        }

        .btn-gradient:hover {
            background: linear-gradient(135deg, #4338CA, #2563EB);
            transform: translateY(-2px);
        }

        .modal-content {
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>

    <!-- Script -->
    <script>
        document.getElementById("ScheduleLiveBtn").addEventListener("click", function(e) {
            e.preventDefault();
            var scheduleModal = new bootstrap.Modal(document.getElementById('scheduleModal'));
            scheduleModal.show();
        });
    </script>



<!-- Add jQuery (Required for AJAX) -->
<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Include SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

    $(document).ready(function () {

});
  $('#scheduleForm').on('submit', function(e) {
    e.preventDefault();

    let formData = new FormData(this);
    let submitBtn = $(this).find('button[type="submit"]');
    submitBtn.prop('disabled', true).text('Saving...');

    // ✅ Add CSRF token manually (important for Laravel)
    formData.append('_token', '<?php echo e(csrf_token()); ?>');

    $.ajax({
      url: "<?php echo e(url('/api/addLiveScheduleweb')); ?>", // Laravel route
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function(response) {
        submitBtn.prop('disabled', false).text('Save Schedule');

        if (response.status) {
          Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: response.message,
            confirmButtonText: 'OK'
          }).then(() => {
            // ✅ Redirect to the schedules page after clicking OK
            window.location.href = "<?php echo e(url('/astro/schedules')); ?>";
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: response.message
          });
        }
      },
      error: function(xhr) {
        submitBtn.prop('disabled', false).text('Save Schedule');
        let message = 'Something went wrong. Please try again.';

        if (xhr.responseJSON && xhr.responseJSON.message) {
          message = xhr.responseJSON.message;
        }

        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: message
        });
      }
    });
  });
</script>





    <!-- Script -->
    <script>
        document.getElementById("mobileScheduleLiveBtn").addEventListener("click", function(e) {
            e.preventDefault();
            var mobilescheduleModal = new bootstrap.Modal(document.getElementById('mobilescheduleModal'));
            mobilescheduleModal.show();
        });
    </script>

    <script src="https://www.gstatic.com/firebasejs/7.9.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/7.9.1/firebase-auth.js"></script>
    <script src="https://www.gstatic.com/firebasejs/7.9.1/firebase-firestore.js"></script>
    <script src="https://www.gstatic.com/firebasejs/7.9.1/firebase-storage.js"></script>

    <script>
        function toggleInputFields() {
            var type = document.getElementById("Type").value;
            var textInputGroup = document.getElementById("text-input-group");
            var imageInputGroup = document.getElementById("image-input-group");
            var videoInputGroup = document.getElementById("video-input-group");

            textInputGroup.classList.add("hidden");
            imageInputGroup.classList.add("hidden");
            videoInputGroup.classList.add("hidden");

            if (type === "text") {
                textInputGroup.classList.remove("hidden");
            } else if (type === "image") {
                imageInputGroup.classList.remove("hidden");
            } else if (type === "video") {
                videoInputGroup.classList.remove("hidden");
            }
        }

        // Initialize the form with the correct input fields shown based on the default selection
        window.onload = function() {
            toggleInputFields();
        }
    </script>

    <?php if(astroauthcheck()): ?>
    <script src="https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize OneSignal
            window.OneSignalDeferred = window.OneSignalDeferred || [];
            OneSignalDeferred.push(async function(OneSignal) {
                await OneSignal.init({
                    appId: "<?php echo e($OneSignalAppId->value); ?>",
                });
            });

            // Check and request notification permission using the browser API
            const checkNotificationPermission = async () => {
                const permission = Notification.permission;

                if (permission === 'default') {
                    try {
                        const newPermission = await Notification.requestPermission();

                        if (newPermission === 'granted') {
                            const subscriptionId = OneSignal.User.PushSubscription.id;

                            if (subscriptionId) {
                                // Send the subscription ID to the server
                                $.ajax({
                                    url: "<?php echo e(route('storeSubscriptionIdForAstro')); ?>",
                                    type: 'POST',
                                    data: {
                                        subscription_id_web: subscriptionId,
                                    },
                                    dataType: 'JSON',
                                    success: function(response) {
                                        console.log('Subscription ID stored:', response);
                                    },
                                    error: function(err) {
                                        console.error('Error storing subscription ID:', err);
                                    },
                                });
                            }
                        } else {
                            console.log('Permission not granted or blocked:', newPermission);
                        }
                    } catch (error) {
                        console.error('Error requesting notification permission:', error);
                    }
                } else if (permission === 'granted') {
                    console.log('Notification permission already granted.');
                } else {
                    console.log('Notification permission denied or blocked.');
                }
            };

            // Automatically check notification permission when the page loads
            checkNotificationPermission();
        });
    </script>
    <?php endif; ?>



    <script>
        var firebaseConfig = {
            apiKey: "<?php echo e($apiKey['value']); ?>",
            databaseURL: "<?php echo e($databaseURL['value']); ?>",
            authDomain: "<?php echo e($authDomain['value']); ?>",
            projectId: "<?php echo e($projectId['value']); ?>",
            storageBucket: "<?php echo e($storageBucket['value']); ?>",
            messagingSenderId: "<?php echo e($messagingSenderId['value']); ?>",
            appId: "<?php echo e($appId['value']); ?>",
            measurementId: "<?php echo e($measurementId['value']); ?>"
        };

        firebase.initializeApp(firebaseConfig);
        window.firebaseReadyPromise = Promise.resolve(null);

        <?php if(astroauthcheck() && !empty($token)): ?>
        window.firebaseReadyPromise = fetch("<?php echo e(route('api.firebaseCustomToken', ['token' => $token])); ?>", {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Authorization': 'Bearer <?php echo e($token); ?>'
            }
        })
        .then(function(response) {
            return response.json().then(function(data) {
                return { ok: response.ok, data: data };
            });
        })
        .then(function(result) {
            if (!result.ok || !result.data.token) {
                throw new Error(result.data.message || 'Unable to fetch Firebase token');
            }

            return firebase.auth().signInWithCustomToken(result.data.token);
        })
        .catch(function(error) {
            console.error('Firebase auth bootstrap failed:', error);
            return null;
        });
        <?php endif; ?>
    </script>

    <script>
        function logout() {
            $.ajax({
                url: "<?php echo e(route('front.astrologerlogout')); ?>", // URL of your logout route
                type: 'GET',
                success: function(response) {

                    toastr.success('Logged out successfully');

                    setTimeout(function() {
                        window.location.href = "<?php echo e(route('front.home')); ?>";
                    }, 1000);
                },
                error: function(xhr, status, error) {
                    toastr.error(error);
                }
            });
        }
    </script>
  <script>
      $(document).ready(function() {
    $('.goLiveBtn').click(function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Do you want to start a live session?',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Go Live'
        }).then((result) => {
            if (result.isConfirmed) {

                // Step 1: Get RTC Token
                $.ajax({
                    url: '<?php echo e(route('api.generateRtcToken')); ?>',
                    type: 'POST',
                    data: {
                        appID: '<?= $agoraAppIdValue->value ?>',
                        appCertificate: '<?= $agorcertificateValue->value ?>',
                        channelName: '<?php echo e($channel_name); ?>',
                        user: '<?php echo e(astroauthcheck()["astrologerId"] ?? 0); ?>'
                    },
                    error: function(xhr, status, error) {
                        var msg = "Token generation failed!";
                        try {
                            var response = JSON.parse(xhr.responseText);
                            if (response.message) msg = response.message;
                        } catch(e) {}
                        toastr.error(msg);
                    },

                    success: function(response) {
                        var RtcToken = response.rtcToken;

                        // Step 2: Add Live Astrologer
                        $.ajax({
                            url: '<?php echo e(route('api.addLiveAstrologerWeb')); ?>',
                            type: 'POST',
                            data: {
                                channelName: '<?php echo e($channel_name); ?>',
                                token: RtcToken,
                                astrologerId: '<?php echo e(astroauthcheck()['astrologerId']); ?>'
                            },
                            success: function(response_live) {
                                toastr.success('Go live successfully');
                                console.log(response_live);

                                // Step 3: Redirect immediately without waiting for notification to complete
                                window.location.href = "<?php echo e(route('front.LiveAstrologers')); ?>";

                                // Step 4: Trigger background process to send notification
                                setTimeout(function() {
                                    $.ajax({
                                        url: '<?php echo e(route('api.sendNotificationForliveAstro')); ?>',
                                        type: 'POST',
                                        data: {
                                            astrologerId: '<?php echo e(astroauthcheck()['astrologerId']); ?>'
                                        },
                                        success: function(response_live) {
                                            console.log('Background process completed:', response_live);
                                        },
                                        error: function(xhr, status, error) {
                                            console.error('Error in background process:', xhr.responseText);
                                        }
                                    });
                                }, 1000); // Small delay to ensure redirection happens first
                            },
                            error: function(xhr, status, error) {
                                var errorMessage = JSON.parse(xhr.responseText).error.paymentMethod[0];
                                toastr.error(errorMessage);
                            }
                        });

                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });

            }
        });
    });
});



    // Notification Update
    <?php
        $token = $session->get('astrotoken');
    ?>
   // Retrieve last processed ID from localStorage or set it to 0 if not present
let lastProcessedId = parseInt(localStorage.getItem('lastProcessedId')) || 0;

setInterval(function () {
    fetch("<?php echo e(route('api.getUserNotification', ['token' => $token])); ?>", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            const notificationList = document.getElementById('notificationList');
            const notificationCount = document.getElementById('notificationCount');

            // Retrieve the ID of the first notification in the current list
            let firstChildId = $("#notificationList li:first-child").attr('not-id');
            firstChildId = firstChildId == undefined ? 0 : parseInt(firstChildId);

            notificationList.innerHTML = ''; // Clear the notification list
            notificationCount.innerText = data.recordList.length; // Update notification count

            data.recordList.forEach(notification => {
                const ChatStatus = notification.chatStatus === 'Pending';
                const CallStatus = notification.callStatus === 'Pending';

                // Check if the notification is new and play sound
                if (notification.id > lastProcessedId ) {
                    playSound("<?php echo e(asset('sound/livechat-129007.mp3')); ?>");
                    lastProcessedId = notification.id; // Update the lastProcessedId
                    localStorage.setItem('lastProcessedId', lastProcessedId); // Save to localStorage
                }

                // Determine route and background class based on status
                let route = '#';
                let bgClass = '';
                if (ChatStatus || CallStatus) {
                    route = "<?php echo e(route('front.astrologerindex')); ?>";
                    bgClass = 'bg-pink';
                }

                // Append notification to the list
                notificationList.innerHTML += `
                    <li class="d-lg-block ${bgClass}" not-id="${notification.id}">
                        <div>
                            <a class="dropdown-item" href="${route}">
                                <span class="mr-2 accSet accSettingWeb">
                                    <i class="fa-solid fa-bell"></i>
                                </span>
                                <span>${notification.title}</span>
                            </a>
                        </div>
                    </li>
                `;
            });
        })
        .catch(error => console.error('Error fetching notifications:', error));
}, 4000);

    // Clear Notification
    $('#clearNotifications').click(function(e) {
        e.preventDefault();

        <?php
            $token = $session->get('astrotoken');
        ?>


        $.ajax({
            url: "<?php echo e(route('api.deleteAllUserNotification', ['token' => $token])); ?>",
            type: 'POST',
            success: function(response) {
                toastr.success('Notification Cleared Successfully');

            },
            error: function(xhr, status, error) {
                toastr.error(xhr.responseText);
            }
        });
    });

    // Upload Story
    $('#storyForm').on('submit', function(e) {
        e.preventDefault();

        <?php
            $session = new Symfony\Component\HttpFoundation\Session\Session();
            $token = $session->get('astrotoken');
        ?>

        var formData = new FormData(this);

        if (formData.get('mediaType') == 'video') {
            formData.append('media', formData.get('videoMedia'));
        }

        // Show loader
        $('#storyBtn').hide();
        $('#callloaderintakeBtn').show();

        $.ajax({
            url: "<?php echo e(route('api.addStory')); ?>",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'Authorization': 'Bearer <?php echo e($token); ?>'
            },
            success: function(response) {
                toastr.success('Story Added Successfully');
                location.reload();
            },
            error: function(xhr, status, error) {
                $('#storyBtn').show();
                $('#callloaderintakeBtn').hide();
                console.error(xhr.responseText);
                var errMessage = "Something went wrong";
                try {
                    var resp = JSON.parse(xhr.responseText);
                    errMessage = resp.message || resp.error || errMessage;
                } catch(e) {}
                toastr.error(errMessage);
            }
        });
    });
</script>


    <script>
        function playSound(url) {
            const audio = new Audio(url);
            audio.play();
        }

        $(document).ready(function() {
            $('.astrostory').on('click', function() {
                var astrologerId = "<?php echo e(astroauthcheck()['astrologerId']); ?>";
                var astrologerName = "<?php echo e(astroauthcheck()['name']); ?>";
                var astrologerProfile = "/<?php echo e(astroauthcheck()['profile']); ?>";
                // console.log(astrologerProfile);

                if (!astrologerProfile) {
                    astrologerProfile =
                        'public/frontend/astrowaycdn/dashaspeaks/web/content/images/user-img-new.png';
                }
                // Make an AJAX request to get the stories
                $.ajax({
                    url: '/astrologer/' + astrologerId + '/stories',
                    method: 'GET',
                    success: function(response) {
                        openStoryModal(response, astrologerName, astrologerProfile);
                    },
                    error: function(error) {
                        console.error('Error fetching stories:', error);
                    }
                });
            });
        });

        function openStoryModal(stories, name, profileImage) {
            var modal = $('#storyModal');
            var astrologerProfileImage = $('#astrologerProfileImage');
            var astrologerName = $('#astrologerName');
            var carouselIndicators = $('#carouselIndicators');
            var carouselInner = $('#carouselInner');
            var modalTitle = $('#astrologerName');

            // Clear existing slides and indicators
            carouselIndicators.empty();
            carouselInner.empty();

            // Add new slides and indicators
            stories.forEach((story, index) => {
                var indicator = $('<li>')
                    .attr('data-target', '#carouselExampleIndicators')
                    .attr('data-slide-to', index);
                if (index === 0) {
                    indicator.addClass('active');
                }
                carouselIndicators.append(indicator);

                var carouselItem = $('<div>')
                    .addClass('carousel-item position-relative');
                if (index === 0) {
                    carouselItem.addClass('active');
                }

                // Corrected media path handling
                var mediaPath = story.media

                if (story.mediaType === 'image') {
                    var img = $('<img>')
                        .addClass('d-block w-100')
                        .attr('src', '/' + mediaPath); // Only add / at beginning
                    carouselItem.append(img);
                } else if (story.mediaType === 'video') {
                    var video = $('<video>')
                        .addClass('d-block w-100')
                        .attr('controls', true);
                    var source = $('<source>')
                        .attr('src', '/' + mediaPath)
                        .attr('type', 'video/mp4');
                    video.append(source);
                    carouselItem.append(video);
                } else if (story.mediaType === 'text') {
                    var text = $('<div>')
                        .addClass('d-block w-100 text-center')
                        .css({
                            'padding': '20px',
                            'font-size': calculateFontSize(story.media)
                        })
                        .text(story.media);
                    carouselItem.append(text);
                }

                // Add delete icon
                var deleteIcon = $('<button>')
                    .addClass('btn btn-danger delete-story-btn position-absolute')
                    .css({
                        top: '10px',
                        right: '10px',
                        'z-index': 10
                    })
                    .attr('data-id', story.id)
                    .html('<i class="fas fa-trash"></i>');
                deleteIcon.on('click', function() {
                    deleteStory($(this).data('id'));
                });
                carouselItem.append(deleteIcon);

                carouselInner.append(carouselItem);
            });

            modalTitle.text(name);
            astrologerProfileImage.attr('src', profileImage);

            modal.modal('show');

            // Stop auto sliding
            $('.carousel').carousel('pause');


            function calculateFontSize(text) {
                var baseFontSize = 30;
                var maxLength = 200;
                var fontSize = baseFontSize;

                if (text.length > maxLength) {
                    fontSize = baseFontSize - ((text.length - maxLength) / 10);
                }

                return fontSize + 'px';
            }


            function trackStoryView(storyId) {
                $.ajax({
                    url: "<?php echo e(route('front.viewstory')); ?>",
                    method: 'POST',
                    data: {
                        storyId: storyId
                    },
                    success: function(response) {
                        console.log(response.message);
                    },
                    error: function(error) {
                        console.error('Error viewing story:', error);
                    }
                });
            }
        }


        function deleteStory(storyId) {
            if (confirm('Are you sure you want to delete this story?')) {
                $.ajax({
                    url: "<?php echo e(route('api.deleteStory')); ?>", // Use your route here
                    method: 'POST',
                    data: {
                        StoryId: storyId
                    },
                    success: function(response) {
                        alert(response.message || 'Story deleted successfully.');
                        $('#storyModal').modal('hide'); // Close modal
                        location.reload(); // Reload the page to update the stories
                    },
                    error: function(error) {
                        console.error('Error deleting story:', error);
                        alert('Failed to delete the story. Please try again.');
                    }
                });
            }
        }

        function copyToClipboard(text) {
            if (!text || text === 'N/A') return;
            navigator.clipboard.writeText(text).then(function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Copied!',
                    text: 'Coupon code ' + text + ' copied to clipboard.',
                    timer: 2000,
                    showConfirmButton: false
                });
            }, function(err) {
                console.error('Async: Could not copy text: ', err);
            });
        }
    </script>
<?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/astrologers/layout/header.blade.php ENDPATH**/ ?>