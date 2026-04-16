<?php

    use Symfony\Component\HttpFoundation\Session\Session;
    use Illuminate\Support\Facades\Artisan;
    use App\Models\AdminModel\SystemFlag;
    use Illuminate\Support\Str;

    Artisan::call('cache:clear');
    if (authcheck()) {
        $session = new Session();
        $token = $session->get('token');

        $getUserNotification = DB::table('user_notifications')
            ->leftJoin('chatrequest', 'chatrequest.id', '=', 'user_notifications.chatRequestId')
            ->leftJoin('callrequest', 'callrequest.id', '=', 'user_notifications.callRequestId')
            ->leftJoin('astrologers', function ($join) {
                $join
                    ->on('astrologers.id', '=', 'chatrequest.astrologerId')
                    ->orOn('astrologers.id', '=', 'callrequest.astrologerId');
            })
            ->leftJoin('user_device_details', 'user_device_details.userId', '=', 'astrologers.userId')
            ->where('user_notifications.userId', '=', authcheck()['id'])
            ->select(
                'user_notifications.*',
                'user_device_details.fcmToken',
                //'user_notifications.id as notificationId',
                'user_notifications.notification_type as notification_type',
                'astrologers.name as astrologerName',
                'astrologers.id as astrologerId',
                'astrologers.profileImage as astroprofileImage',
                DB::raw('IF(chatrequest.id IS NOT NULL, chatrequest.id, NULL) as chatId'),
                DB::raw('IF(callrequest.id IS NOT NULL, callrequest.id, NULL) as callId'),
                DB::raw('IF(chatrequest.id IS NOT NULL, chatrequest.chatId, NULL) as firebaseChatId'),
                DB::raw('IF(callrequest.id IS NOT NULL, callrequest.channelName, NULL) as channelName'),
                DB::raw('IF(callrequest.id IS NOT NULL, callrequest.totalMin, NULL) as totalMin'),
                DB::raw('IF(chatrequest.id IS NOT NULL, chatrequest.totalMin, NULL) as totalMin'),
                DB::raw('IF(callrequest.id IS NOT NULL, callrequest.call_type, NULL) as call_type'),
                DB::raw('IF(callrequest.id IS NOT NULL, callrequest.token, NULL) as token'),
                DB::raw('IF(callrequest.id IS NOT NULL, callrequest.callStatus, NULL) as callStatus'),
                DB::raw('IF(chatrequest.id IS NOT NULL, chatrequest.chatStatus, NULL) as chatStatus'),
                DB::raw('IF(callrequest.id IS NOT NULL, callrequest.call_duration, NULL) as call_duration'),
                DB::raw('IF(chatrequest.id IS NOT NULL, chatrequest.chat_duration, NULL) as chat_duration'),
                DB::raw('IF(callrequest.id IS NOT NULL, callrequest.call_method, NULL) as call_method'),
            )
            ->orderBy('user_notifications.id', 'DESC')
            ->get();

        $chatrequest = DB::table('chatrequest')->where('userId', authcheck()['id'])->get();
    }
    $logo = (object)['value' => systemflag('AdminLogo')];
    $appName = DB::table('systemflag')->where('name', 'AppName')->select('value')->first();
    $OneSignalAppId = SystemFlag::where('name', 'OneSignalAppId')->first();
    $getsystemflag = DB::table('systemflag')->get();
    $currency = SystemFlag::where('name', 'currencySymbol')->first();
    $appId = DB::table('systemflag')->where('name', 'firebaseappId')->first();
    $measurementId = DB::table('systemflag')->where('name', 'firebasemeasurementId')->first();
    $messagingSenderId = DB::table('systemflag')->where('name', 'firebasemessagingSenderId')->first();
    $storageBucket = DB::table('systemflag')->where('name', 'firebasestorageBucket')->first();
    $projectId = DB::table('systemflag')->where('name', 'firebaseprojectId')->first();
    $authDomain = DB::table('systemflag')->where('name', 'firebaseauthDomain')->first();
    $databaseURL = DB::table('systemflag')->where('name', 'firebasedatabaseURL')->first();
    $apiKey = DB::table('systemflag')->where('name', 'firebaseapiKey')->first();


    $freekundali = (object)['value' => systemflag('FreeKundali')];
    $kundali_matching = (object)['value' => systemflag('KundaliMatching')];
    $panchang = (object)['value' => systemflag('TodayPanchang')];
    $blog = (object)['value' => systemflag('Blog')];
    $shop = (object)['value' => systemflag('Astromall')];
    $daily_horoscope = (object)['value' => systemflag('DailyHoroscope')];
    $puja = (object)['value' => systemflag('Puja')];
    $countries = DB::table('countries')
    ->orderByRaw("CASE WHEN phonecode = 91 THEN 0 ELSE 1 END")
    ->get();

$playstore = DB::table('systemflag')->where('name', 'PlayStore')->select('value')->first();
$appstore = DB::table('systemflag')->where('name', 'AppStore')->select('value')->first();
$userWalletAmount = 0;
if(authcheck()){
    $userWalletAmount = App\Models\UserModel\UserWallet::where('userId', authcheck()->id)->value('amount') ?? 0;
}

$authUser = authcheck();
$authUserName = $authUser['name'] ?? 'User';
$authUserInitial = Str::upper(Str::substr(trim($authUserName), 0, 1)) ?: 'U';
?>



<style>

    body.modal-open {
        overflow-y: scroll !important;
    }
    #otpless-login-page-parent{
        z-index: 10000;
    }

    .select2-selection__rendered {
        margin-top: 5px !important;
    }

    .pac-container {
        z-index: 10000 !important;
    }

    .pac-container:after {
        content: none !important;
    }

    /* User Login Modal */
    #loginSignUp .modal-dialog {
        max-width: 440px;
        margin: 0 auto;
    }

    #loginSignUp .modal-content {
        border: 0;
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 28px 56px rgba(35, 18, 66, 0.18);
        background: #ffffff;
    }

    #loginSignUp .modal-body {
        padding: 0;
    }

    #loginSignUp .bg-white.body {
        background: transparent !important;
    }

    #loginSignUp .bg-white.body .row {
        margin: 0;
    }

    #loginSignUp .user-login-surface {
        width: 100%;
        min-height: min(760px, calc(100vh - 3rem));
        padding: 18px 24px 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    #loginSignUp .user-login-topbar {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        min-height: 28px;
        margin-bottom: 18px;
    }

    #loginSignUp .user-login-brand {
        text-align: center;
        margin-bottom: 22px;
    }

    #loginSignUp .user-login-brand-logo {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        object-fit: cover;
        box-shadow: 0 10px 24px rgba(255, 208, 0, 0.28);
        margin-bottom: 10px;
    }

    #loginSignUp .user-login-brand-name {
        font-size: 20px;
        line-height: 1.1;
        font-weight: 700;
        color: #2d2d2d;
        margin: 0;
    }

    #loginSignUp .user-login-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #707070;
        font-size: 14px;
        margin-bottom: 18px;
    }

    #loginSignUp .user-login-divider::before,
    #loginSignUp .user-login-divider::after {
        content: "";
        flex: 1 1 auto;
        height: 1px;
        background: #dedede;
    }

    #loginSignUp .user-login-title {
        font-size: 0;
        margin: 0;
        line-height: 0;
    }

    #loginSignUp .user-login-subtitle {
        color: #707070;
        margin: 0 0 18px;
        font-size: 14px;
        line-height: 1.5;
    }

    #loginSignUp .login-sig-close-btn {
        position: static;
        z-index: 3;
        width: auto;
        height: auto;
        border-radius: 0;
        border: 0;
        padding: 0;
        background: transparent;
        color: #9a9a9a;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        opacity: 1;
        line-height: 1.2;
        font-size: 18px;
        font-weight: 500;
    }

    #loginSignUp .login-sig-close-btn:hover {
        background: transparent;
        color: #636363;
    }

    #loginSignUp #header-country-dropdown-container {
        border: 1px solid #d9d9d9;
        border-radius: 14px;
        overflow: hidden;
        align-items: center;
        background: #fff;
    }

    #loginSignUp #header-country-dropdown-container:focus-within {
        border-color: var(--theme-purple-dark);
        box-shadow: 0 0 0 3px rgba(111, 66, 193, 0.10);
    }

    #loginSignUp #header-country-dropdown-container .select2-container {
        min-width: 78px;
        max-width: 78px;
        flex: 0 0 78px;
    }

    #loginSignUp #header-country-dropdown-container .select2-selection--single {
        border: 0 !important;
        min-height: 50px;
        border-right: 1px solid #e4e4e4 !important;
        border-radius: 0 !important;
        display: flex;
        align-items: center;
        background: #fff;
    }

    #loginSignUp #header-country-dropdown-container input.form-control {
        border: 0 !important;
        height: 50px;
        box-shadow: none !important;
        border-radius: 0 !important;
        font-weight: 500;
        color: #2f2f2f;
        flex: 1 1 auto;
        min-width: 0;
    }

    #loginSignUp #header-country-dropdown-container input.form-control::placeholder {
        color: #a1a1a1;
        font-weight: 500;
    }

    #loginSignUp .btn.btn-chat,
    #loginSignUp #sendOtpBtn,
    #loginSignUp #verifyOtpBtn {
        min-height: 48px;
        border-radius: 14px !important;
        border: 0 !important;
        background: #ececec;
        color: #9f9f9f;
        font-weight: 600;
        letter-spacing: 0;
        box-shadow: none;
    }

    #loginSignUp .btn.btn-chat:hover,
    #loginSignUp #sendOtpBtn:hover,
    #loginSignUp #verifyOtpBtn:hover {
        transform: none;
    }

    #loginSignUp .btn.btn-chat.login-filled,
    #loginSignUp #sendOtpBtn.login-filled,
    #loginSignUp #verifyOtpBtn.login-filled {
        background: var(--theme-purple-dark) !important;
        color: #fff !important;
    }

    #loginSignUp #googleLoginBtnMain {
        min-height: 44px;
        border-radius: 14px;
        border: 1px solid #cfcfcf;
        background: #fff;
        color: #222;
        font-weight: 600;
    }

    #loginSignUp #googleLoginBtnMain i {
        color: #ea4335;
    }

    #loginSignUp .otpheader {
        font-size: 13px;
        color: #6a6a6a;
        text-align: center;
        margin-bottom: 10px;
    }

    #loginSignUp #otpInputGroup {
        margin-top: 14px;
        padding: 16px 14px 8px;
        border: 1px solid #e6e6e6;
        border-radius: 16px;
        background: #fafafa;
    }

    #loginSignUp #otpCode {
        min-height: 48px;
        border-radius: 14px;
        border: 1px solid #d9d9d9;
        box-shadow: none;
    }

    #loginSignUp .form-group .col-md-11.list-inline-item {
        margin-left: 0 !important;
        max-width: 100%;
        flex: 0 0 100%;
    }

    #loginSignUp #mobileMessage,
    #loginSignUp #otpLoginMessage {
        display: block;
        margin-top: 8px;
        font-size: 12px;
        text-align: left;
    }

    #loginSignUp .user-login-app-links {
        border-top: 0;
        margin-top: 18px;
        padding-top: 0;
    }

    #loginSignUp .user-login-app-links p {
        margin-bottom: 8px;
        color: #9a9a9a;
        font-size: 13px;
    }

    #loginSignUp .user-login-legal {
        color: #8d8d8d;
        font-size: 13px;
        line-height: 1.6;
    }

    #loginSignUp .user-login-legal a {
        color: #8d8d8d !important;
        text-decoration: underline;
    }

    @media (max-width: 767.98px) {
        #loginSignUp {
            padding-right: 0 !important;
        }

        #loginSignUp .modal-dialog {
            max-width: 100vw;
            width: 100vw;
            min-height: 100vh;
            margin: 0;
        }

        #loginSignUp .modal-content {
            min-height: 100vh;
            border-radius: 0;
            box-shadow: none;
        }

        #loginSignUp .user-login-surface {
            min-height: 100vh;
            padding: 16px 12px 22px;
        }

        #loginSignUp .user-login-brand {
            margin-bottom: 26px;
        }

        #loginSignUp #header-country-dropdown-container .select2-container {
            min-width: 70px;
            max-width: 70px;
            flex: 0 0 70px;
        }
    }


      /* Hide number arrows */
      input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield; /* Firefox */
        }


    .btn-chat-astro {
        background: #ffffff;
        /* box-shadow: 0 2px 3px #ffd70080; */
        font-size: 15px;
        font-weight: 600;
        border-radius: 10px;
        padding: 8px 20px;
        margin: 0 5px;
        white-space: nowrap;
    }

    .btn-chat-astro:hover {
        background: #fff;
        border: 2px solid gold;
    }


    .navbar-collapse {
        position: unset !important;
    }

    .navbar-light .navbar-toggler {
        color:#fff;
    }

    .navbar-light .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255,255,255,1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
        
    }

    .custom-navbar-toggler {
        border-color: rgba(255, 255, 255, 0.75) !important;
        color: #fff !important;
    }

    .custom-navbar-toggler:focus {
        box-shadow: 0 0 0 0.15rem rgba(255, 255, 255, 0.2) !important;
    }

    .custom-navbar-toggler-icon {
        display: inline-flex;
        flex-direction: column;
        justify-content: space-between;
        width: 24px;
        height: 18px;
    }

    .custom-navbar-toggler-line {
        display: block;
        width: 24px;
        height: 2.5px;
        background: #fff !important;
        border-radius: 999px;
    }

    nav.navbar.navbar-expand-lg.navbar-light.top-navbar {
        position: fixed;
        width: 100%;
        top: 0;
        z-index: 1050;
        background: var(--theme-purple) !important;
        transition: all 0.3s ease-in-out;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    /* Consistent styling for internal pages */
    body.non-home-page-layout nav.navbar.navbar-expand-lg.navbar-light.top-navbar {
        position: sticky;
        background: var(--theme-purple) !important;
        border-bottom: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }

    nav.navbar.navbar-expand-lg.navbar-light.top-navbar.scrolled {
        background: var(--theme-purple) !important;
        /* box-shadow: 0 2px 10px rgba(0,0,0,0.2); */
        border-bottom: none;
    }
    .astroway-logo-text{
        font-size:30px !important;
    }

    /* Transition for text colors */
    .nav-link, .astroway-logo-subtext {
        font-size:10px !important;
        transition: color 0.3s ease-in-out;
    }

    /* Default links white on transparent */
    nav.navbar.navbar-expand-lg.navbar-light.top-navbar .nav-link,
    nav.navbar.navbar-expand-lg.navbar-light.top-navbar ,
    nav.navbar.navbar-expand-lg.navbar-light.top-navbar {
        color: #ffffff !important;
        font-size: 14px !important;
    }

    /* Links remain white on purple scroll background */
    nav.navbar.navbar-expand-lg.navbar-light.top-navbar.scrolled .nav-link,
    nav.navbar.navbar-expand-lg.navbar-light.top-navbar.scrolled .astroway-logo-text,
    nav.navbar.navbar-expand-lg.navbar-light.top-navbar.scrolled .astroway-logo-subtext {
        color: #ffffff !important;
    }

    nav.navbar.navbar-expand-lg.navbar-light.top-navbar.scrolled .nav-link {
        font-size: 14px !important;
    }

    /* Transition for text colors */
    .nav-link, .astroway-logo-text, .astroway-logo-subtext {
        transition: color 0.3s ease-in-out;
    }

    /* Logo Resizing */
    .navbar-logo {
        width: 80px;
        transition: all 0.3s ease-in-out;
    }

    nav.navbar.top-navbar.scrolled .navbar-logo {
        width: 80px;
    }

    @media (max-width: 768px) {
        .navbar-logo {
            width: 60px;
        }
        nav.navbar.top-navbar.scrolled .navbar-logo {
            width: 45px;
        }
        .astroway-logo-text {
            font-size: 18px !important;
        }
        .astroway-logo-subtext {
            display: none !important;
        }
    }

    .scrollable-menu {
        max-height: 450px;
        /* Adjust this value as needed */
        overflow-y: auto;

    }

    .frontend-shell-container {
        width: 100%;
        max-width: 1320px;
        padding-left: 24px;
        padding-right: 24px;
    }

    @media (max-width: 767.98px) {
        .frontend-shell-container {
            padding-left: 16px;
            padding-right: 16px;
        }
    }

    .dropdown-menu.show {
        display: block;
    }

    .header-profile-avatar {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 50% !important;
        display: block;
    }

    .header-profile-avatar-fallback,
    .header-profile-avatar-lg-fallback {
        border-radius: 50% !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        background: linear-gradient(135deg, #6f42c1 0%, #8d63d2 100%);
        font-weight: 700;
        text-transform: uppercase;
    }

    .header-profile-avatar-fallback {
        width: 50px;
        height: 50px;
        font-size: 20px;
    }

    .header-profile-avatar-lg {
        width: 72px;
        height: 72px;
        object-fit: cover;
        border-radius: 50% !important;
    }

    .header-profile-avatar-lg-fallback {
        width: 72px;
        height: 72px;
        font-size: 28px;
    }

    .header-notification-btn,
    .header-notification-btn i {
        color: #fff !important;
    }

    .header-profile-trigger {
        width: 50px;
        height: 50px;
        padding: 0 !important;
        border-radius: 50% !important;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .header-profile-dropdown,
    .header-notification-dropdown {
        position: relative;
    }

    .header-profile-menu,
    .header-notification-menu {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        left: auto;
        width: 320px;
        max-width: min(320px, calc(100vw - 24px));
        margin-top: 0;
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.2);
    }

    .mobile-bottom-cta {
        display: none;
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

    .navbar-expand-lg .navbar-nav .nav-link {
        padding-right: 0.9rem;
        padding-left: 0.9rem;
    }

    @media (max-width: 1399.98px) {
        nav.navbar.top-navbar .navbar-toggler {
            display: block;
            color: #fff !important;
            border-color: rgba(255, 255, 255, 0.75) !important;
        }

        nav.navbar.top-navbar.navbar-light .navbar-toggler-icon {
            background-image: none !important;
        }

        nav.navbar.top-navbar .navbar-collapse {
            display: none !important;
            position: absolute !important;
            top: 100%;
            left: 0;
            right: 0;
            padding: 1rem 24px 1.25rem;
            background: var(--theme-purple);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.2);
            z-index: 1045;
        }

        nav.navbar.top-navbar .navbar-collapse.show {
            display: block !important;
        }

        nav.navbar.top-navbar .navbar-nav {
            flex-direction: column;
            align-items: flex-start;
            width: 100%;
        }

        nav.navbar.top-navbar .navbar-nav .nav-item,
        nav.navbar.top-navbar .navbar-nav .nav-link {
            width: 100%;
        }

        nav.navbar.top-navbar .dropdown-menu {
            position: static !important;
            float: none;
            transform: none !important;
            width: 100%;
            margin-top: .35rem;
            box-shadow: none;
        }

        nav.navbar.top-navbar .header-profile-dropdown .dropdown-menu,
        nav.navbar.top-navbar .header-notification-dropdown .dropdown-menu {
            position: absolute !important;
            top: calc(100% + 10px);
            right: 0;
            left: auto;
            width: 320px;
            max-width: min(320px, calc(100vw - 24px));
            margin-top: 0;
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.2);
        }

        .header-cta-group {
            display: flex !important;
            align-items: center;
            margin-right: .75rem !important;
        }

        .header-cta-group .btn-chat-astro {
            padding: 8px 14px;
            font-size: 13px;
            margin: 0;
        }

        .header-cta-group .btn-chat-astro + .btn-chat-astro {
            margin-left: .5rem !important;
        }

        #google_translate_button,
        .navbar-nav-unified .nav-item.d-xl-none {
            display: none !important;
        }
    }

    @media (max-width: 576px) {
        .nav-link-mobile {
            border-bottom: 1px solid #dee2e6;
            /* Add the border */
        }

        .header-cta-group .btn-chat-astro {
            padding: 8px 10px;
            font-size: 12px;
        }
    }

    @media (max-width: 991.98px) {
        body {
            padding-bottom: 80px;
        }

        .header-cta-group {
            display: none !important;
        }

        .header-mobile-menu-cta {
            display: none !important;
        }

        .mobile-bottom-cta {
            display: flex;
            position: fixed;
            left: 12px;
            right: 12px;
            bottom: 1rem;
            z-index: 1060;
            gap: 10px;
            padding: 10px;
            border-radius: 18px;
            background: rgba(58, 29, 94, 0.94);
            box-shadow: 0 14px 34px rgba(21, 10, 37, 0.28);
            backdrop-filter: blur(8px);
            transition: bottom 0.2s ease;
        }

        .mobile-bottom-cta.footer-visible {
            bottom: 5rem;
        }

        .mobile-bottom-cta .btn-chat-astro {
            flex: 1 1 0;
            margin: 0;
            padding: 10px 12px;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 13px;
            line-height: 1.2;
        }
    }
</style>
<style>
    .sf_chat_button {
        display: none;
        /* hide ai astrologer button from project */
        position: fixed;
        bottom: 12px;
        right: 12px;
        z-index: 99;
        font-family: Gilroy, Inter, sans-serif;
    }

    .sf_chat_button button {
        border-radius: 50%;
        /* background: rgb(255 215 0); */
        color: #FFFFFF;
        padding: 0;
        border: none;
        background: none;

    }

    .sf_chat_button svg {
        display: inline-block;
    }

    /* ----------------------------------------------FOR MASTER-----------------------------------------*/
    /* when start ai astrologer by category then comment .sf_chat_button1 */
    .sf_chat_button1 {
        position: fixed;
        bottom: 12px;
        right: 12px;
        z-index: 99;
        font-family: Gilroy, Inter, sans-serif;
    }

    .sf_chat_button1 button {
        border-radius: 50%;
        padding: 0;
        border: none;
        background: none;
    }

    .sf_chat_button1 svg {
        display: inline-block;
    }
</style>





<div class="header">
    <nav class="navbar navbar-expand-lg navbar-light top-navbar <?php echo e(!(request()->is('/') || request()->routeIs('front.home')) ? 'scrolled' : ''); ?>">
        <div class="container-fluid frontend-shell-container d-flex justify-content-between align-items-center">
            <!-- Left Side: Toggle Button + Logo + Subtext -->
            <div class="d-flex align-items-center">
                <button class="navbar-toggler ml-2 custom-navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavMain"
                    aria-controls="navbarNavMain" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="custom-navbar-toggler-icon" aria-hidden="true">
                        <span class="custom-navbar-toggler-line"></span>
                        <span class="custom-navbar-toggler-line"></span>
                        <span class="custom-navbar-toggler-line"></span>
                    </span>
                </button>

                <a class="text-decoration-none" href="<?php echo e(route('front.home')); ?>">
                    <div class="d-flex align-items-center ml-2">

                        <img src="<?php echo e(full_asset_path($logo->value)); ?>" alt="<?php echo e($appName->value); ?>" class="img-fluid navbar-logo">

                        <div class="astroway-logo-ntext ml-2">
                            <span class="astroway-logo-text notranslate"><?php echo e($appName->value); ?></span>
                            <span class="astroway-logo-subtext notranslate">Consult Online <?php echo e($professionTitle); ?>s
                                Anytime</span>
                        </div>

                    </div>
                </a>
            </div>

            <div class="collapse navbar-collapse" id="navbarNavMain">
                <ul class="navbar-nav mx-auto navbar-nav-unified">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="matchingDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <!-- <img src="<?php echo e(full_asset_path($freekundali->value)); ?>" alt="Kundali">  -->
                            Kundali
                        </a>
                        <div class="dropdown-menu" aria-labelledby="matchingDropdown">
                            <a class="dropdown-item" href="<?php echo e(route('front.kundaliMatch')); ?>">Kundali Matching</a>
                            <a class="dropdown-item" href="<?php echo e(route('front.getkundali')); ?>">Free Janam Kundali</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('front.getPanchang')); ?>">
                            <!-- <img src="<?php echo e(full_asset_path($panchang->value)); ?>" alt="Panchang"> -->
                             Panchang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('front.pujaCategory')); ?>">
                            <!-- <img src="<?php echo e(full_asset_path($puja->value)); ?>" alt="Puja"> -->
                             Puja
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('front.groupPujaCategory')); ?>">
                            Group Puja
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('front.allOfferings')); ?>">
                            Offerings
                        </a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('front.reportList')); ?>">
                            
                            Reports
                        </a>
                    </li> -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('front.horoScope')); ?>">
                            <!-- <img src="<?php echo e(full_asset_path($daily_horoscope->value)); ?>" alt="Horoscope"> -->
                             Horoscope
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('front.getproducts')); ?>">
                            <!-- <img src="<?php echo e(full_asset_path($shop->value)); ?>" alt="Shop">  -->
                            Shop
                        </a>
                    </li>
                    
                    <li class="nav-item d-xl-none mt-3 text-center header-mobile-menu-cta">
                        <a href="<?php echo e(route('front.talkList')); ?>" class="btn btn-chat-astro mb-2 w-100 justify-content-center">
                            <img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/images/call.svg')); ?>" alt="call"> Talk To <?php echo e($professionTitle); ?>

                        </a>
                        <!--<a href="<?php echo e(route('front.chatList')); ?>" class="btn btn-chat-astro w-100 justify-content-center">-->
                        <!--    <img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/images/chat.svg')); ?>" alt="chat"> Chat With <?php echo e($professionTitle); ?>-->
                        <!--</a>-->
                    </li>
                </ul>
            </div>

            <div class="d-flex align-items-center">
                <div class="btn-groups header-cta-group d-none d-lg-flex mr-3">
                    <a href="<?php echo e(route('front.talkList')); ?>" id="callPg" class="btn btn-chat-astro other-country">
                        <img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/images/call.svg')); ?>" alt="call"> 
                        Talk To <?php echo e($professionTitle); ?>

                    </a>
                    <!--<a href="<?php echo e(route('front.chatList')); ?>" id="chatPg" class="btn btn-chat-astro ml-2">-->
                    <!--    <img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/images/chat.svg')); ?>" alt="chat"> -->
                    <!--    Chat With <?php echo e($professionTitle); ?>-->
                    <!--</a>-->
                </div>

                <div id="google_translate_button" class="d-none d-md-block" style="height:38px;width:82px"></div>




                <?php if(authcheck()): ?>

                    <li class="list-inline-item">
                        <div class="dropdown header-profile-dropdown">
                            <a class="btn dropdown-toggle p-0 header-profile-trigger" role="button" id="dropdownMenuLink"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">

                                <?php if(authcheck()['profile']): ?>
                                    <img src="<?php echo e(full_asset_path(authcheck()['profile'])); ?>" alt="User" class="img-fluid header-profile-avatar">
                                <?php else: ?>
                                    <span class="header-profile-avatar-fallback"><?php echo e($authUserInitial); ?></span>
                                <?php endif; ?>


                            </a>
                            <div class="dropdown-menu user-options fadeInUp5px dropdown-menu-right dropdown-menu-lg-left header-profile-menu"
                                aria-labelledby="dropdownMenuLink">
                                <ul>
                                    <li class="namedisplay d-block text-center">


                                        <?php if(authcheck()['profile']): ?>
                                            <img src="<?php echo e(full_asset_path(authcheck()['profile'])); ?>" alt="User"
                                                class="img-fluid header-profile-avatar-lg" >
                                        <?php else: ?>
                                            <span class="header-profile-avatar-lg-fallback"><?php echo e($authUserInitial); ?></span>
                                        <?php endif; ?>

                                        <div>
                                            <h2 class="pt-3"><?php echo e($authUserName); ?>


                                            </h2>
                                            <h3></h3>
                                        </div>
                                    </li>
                                    <li class="d-lg-block">
                                        <div>
                                            <a class="dropdown-item " href="<?php echo e(route('front.getMyAccount')); ?>">
                                                <span class="mr-2 accSet accSettingWeb">
                                                    <i class="fa-solid fa-user"></i>

                                                </span>
                                                <span>Account</span>
                                            </a>
                                        </div>
                                    </li>

                                    <li class="d-block">
                                        <div>
                                            <a class="dropdown-item d-flex justify-content-between align-items-center pr-2"
                                                href="<?php echo e(route('front.getMyWallet')); ?>">
                                                <span>
                                                    <span class="mr-2">
                                                        <i class="fa-solid fa-wallet"></i>
                                                    </span>

                                                    <span>Wallet</span>
                                                </span>


                                                    <span class="gWalletbalance color-red bg-pink"
                                                    style="border-radius:20px; padding:2px 10px; font-size:12px;">
                                                    <?php if($walletType == 'coin'): ?>
                                                        <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                                    <?php else: ?>
                                                        <?php echo e($currency['value']); ?>

                                                    <?php endif; ?>
                                                    <?php echo e(number_format((float)$userWalletAmount, 2)); ?></span>

                                            </a>
                                        </div>
                                    </li>



                                    <li class="d-block">
                                        <div>
                                            <a class="dropdown-item" href="<?php echo e(route('front.getMyChat')); ?>">
                                                <span class="mr-2">
                                                    <i class="fa-solid fa-comment-dots"></i>
                                                </span>
                                                <span>Chats</span>
                                            </a>
                                        </div>
                                    </li>

                                    <!--<li class="d-block">-->
                                    <!--    <div>-->
                                    <!--        <a class="dropdown-item" href="<?php echo e(route('front.getMyAiChat')); ?>">-->
                                    <!--            <span class="mr-2">-->
                                    <!--                <i class="fa-solid fa-comment-dots"></i>-->
                                    <!--            </span>-->
                                    <!--            <span>Ai Chats</span>-->
                                    <!--        </a>-->
                                    <!--    </div>-->
                                    <!--</li>-->

                                    <li class="d-block">
                                        <div>
                                            <a class="dropdown-item" href="<?php echo e(route('front.getMyCall')); ?>">
                                                <span class="mr-2">
                                                    <i class="fa-solid fa-phone"></i>
                                                </span>
                                                <span>Calls</span>
                                            </a>
                                        </div>
                                    </li>

                                  
                                    <li class="d-block">
                                        <div>
                                            <a class="dropdown-item" href="<?php echo e(route('front.myOrders')); ?>">
                                                <span class="mr-2">
                                                    <i class="fa-solid fa-cart-shopping"></i>
                                                </span>
                                                <span>Orders</span>
                                            </a>
                                        </div>
                                    </li>
                                    <li class="d-block">
                                        <div>
                                            <a class="dropdown-item" href="<?php echo e(route('front.getMypujalist')); ?>">
                                                <span class="mr-2">
                                                    <i class="fa fa-list"></i>
                                                </span>
                                                <span>Puja Order</span>
                                            </a>
                                        </div>
                                    </li>

                                    <li class="d-block">
                                        <div>
                                            <a class="dropdown-item" href="<?php echo e(route('front.getMyReport')); ?>">
                                                <span class="mr-2">
                                                    <i class="fa-solid fa-file"></i>
                                                </span>
                                                <span>Reports</span>
                                            </a>
                                        </div>
                                    </li>
                                    <li class="d-block">
                                        <div>
                                            <a class="dropdown-item" href="<?php echo e(route('front.getMyFollowing')); ?>">
                                                <span class="mr-2">
                                                    <i class="fa-solid fa-circle-user"></i>
                                                </span>
                                                <span>Following</span>
                                            </a>
                                        </div>
                                    </li>

                                    <li class="d-block">
                                        <div>
                                            <a class="dropdown-item" href="<?php echo e(route('front.getblockAstrologer')); ?>">
                                                <span class="mr-2">
                                                    <i class="fa-solid fa-circle-user"></i>
                                                </span>
                                                <span>Blocked <?php echo e($professionTitle); ?></span>
                                            </a>
                                        </div>
                                    </li>

                                    <li class="d-block">
                                        <div>
                                            <a class="dropdown-item" href="<?php echo e(route('front.myAstrologerPuja')); ?>">
                                                <span class="mr-2">
                                                    <i class="fa fa-list"></i>
                                                </span>
                                                <span><?php echo e($professionTitle); ?> Puja</span>
                                            </a>
                                        </div>
                                    </li>


                                    <li class="d-block">
                                        <div>
                                            <a class="dropdown-item" href="<?php echo e(route('front.myDonations')); ?>">
                                                <span class="mr-2">
                                                    <i class="fa-solid fa-heart"></i>
                                                </span>
                                                <span>Donated Transactions</span>
                                            </a>
                                        </div>
                                    </li>

                                    <li class="d-block">
                                        <div>
                                            <a class="dropdown-item" id="logout" href="javascript:void(0)"
                                                onclick="logout()">
                                                <span class="mr-2">
                                                    <i class="fa-solid fa-right-from-bracket"></i>
                                                </span>
                                                <span>Sign Out</span>
                                            </a>
                                        </div>
                                    </li>



                                </ul>
                            </div>
                        </div>
                    </li>

                    
                    <!--<li class="list-inline-item ml-4">-->
                    <!--    <div class="dropdown header-notification-dropdown">-->
                    <!--        <a class="btn p-0 header-notification-btn" style="width: 30px" role="button" id="dropdownMenuLink"-->
                    <!--            data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">-->
                    <!--            <i class="fa-solid fa-bell"></i>-->
                    <!--            <span class="badge badge-danger badge-counter" id="notificationCount">0</span>-->
                    <!--        </a>-->
                    <!--        <div class="dropdown-menu user-options fadeInUp5px dropdown-menu-right dropdown-menu-lg-left scrollable-menu header-notification-menu"-->
                    <!--            aria-labelledby="dropdownMenuLink" id="notificationDropdown">-->
                    <!--            <ul id="notificationList">-->
                    <!--                <?php $__currentLoopData = $getUserNotification; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>-->
                    <!--                    <li class="d-lg-block <?php if(in_array($notification->chatStatus, ['Accepted', 'Confirmed']) || in_array($notification->callStatus, ['Accepted', 'Confirmed'])): ?> bg-pink <?php endif; ?>">-->
                    <!--                        <div>-->
                    <!--                            <a class="dropdown-item"-->
                    <!--                                <?php if(in_array($notification->chatStatus, ['Accepted', 'Confirmed'])): ?>-->
                    <!--                                    href="<?php echo e(route('front.chat')); ?>?astrologerId=<?php echo e($notification->astrologerId); ?>&chatId=<?php echo e($notification->chatId); ?>"-->
                    <!--                                <?php elseif(in_array($notification->callStatus, ['Accepted', 'Confirmed'])): ?>-->
                    <!--                                    href="<?php echo e(route('front.call')); ?>?astrologerId=<?php echo e($notification->astrologerId); ?>&callId=<?php echo e($notification->callId); ?>&call_type=<?php echo e($notification->call_type); ?>"-->
                    <!--                                <?php endif; ?>>-->
                    <!--                                <span class="mr-2 accSet accSettingWeb">-->
                    <!--                                    <i class="fa-solid fa-bell"></i>-->
                    <!--                                </span>-->
                    <!--                                <span><?php echo e($notification->title); ?></span>-->
                    <!--                            </a>-->
                    <!--                        </div>-->
                    <!--                    </li>-->
                    <!--                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>-->
                    <!--            </ul>-->
                    <!--            <?php if(count($getUserNotification) > 0): ?>-->
                    <!--                <a class="dropdown-item text-center btn clear-notification"-->
                    <!--                    id="clearNotifications">Clear Notifications</a>-->
                    <!--            <?php else: ?>-->
                    <!--                <ul id="notificationList">-->
                    <!--                    <li class="d-lg-block">-->
                    <!--                        <span class="dropdown-item text-center ">No Notification Yet</span>-->
                    <!--                    </li>-->
                    <!--                </ul>-->
                    <!--            <?php endif; ?>-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</li>-->

                    
                <?php else: ?>
                    <a class="btn p-0" data-toggle="modal" data-target="#loginSignUp" style="cursor:pointer;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="31" height="31.001"
                            viewBox="0 0 31 31.001">
                            <path id="Path_22197" data-name="Path 22197"
                                d="M-1542.569-660.735a15.4,15.4,0,0,0-10.96-4.54,15.4,15.4,0,0,0-10.96,4.54,15.4,15.4,0,0,0-4.54,10.96,15.4,15.4,0,0,0,4.54,10.96,15.4,15.4,0,0,0,10.96,4.54,15.4,15.4,0,0,0,10.96-4.54,15.4,15.4,0,0,0,4.54-10.96A15.4,15.4,0,0,0-1542.569-660.735Zm-18.529,22.2a1.407,1.407,0,0,1,.058-.37,7.822,7.822,0,0,1,8.253-6.134,7.787,7.787,0,0,1,7.043,6.061.694.694,0,0,1,.021.279,13.477,13.477,0,0,1-7.806,2.48A13.475,13.475,0,0,1-1561.1-638.538Zm2.805-13.283a4.915,4.915,0,0,1,4.932-4.9,4.914,4.914,0,0,1,4.89,4.938,4.9,4.9,0,0,1-4.932,4.89A4.9,4.9,0,0,1-1558.293-651.821Zm14.155,11.807c-.047-.121-.1-.26-.148-.425a9.72,9.72,0,0,0-5.4-5.721,6.706,6.706,0,0,0,3.021-5.721,6.469,6.469,0,0,0-2-4.705,6.7,6.7,0,0,0-9.414-.021,6.5,6.5,0,0,0-1.994,5.449,6.659,6.659,0,0,0,3,4.994,10.164,10.164,0,0,0-5.644,6.344,13.518,13.518,0,0,1-4.367-9.956,13.568,13.568,0,0,1,13.552-13.552,13.568,13.568,0,0,1,13.552,13.552A13.514,13.514,0,0,1-1544.138-640.014Z"
                                transform="translate(1569.03 665.275)" />
                        </svg>
                        <span class="loginSignUp">Sign In</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>



</div>

<?php if(request()->is('/') || request()->routeIs('front.home')): ?>
    <div class="mobile-bottom-cta">
        <a href="<?php echo e(route('front.talkList')); ?>" id="mobileCallPg" class="btn btn-chat-astro">
            <img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/images/call.svg')); ?>" alt="call">
            <span>Talk To <?php echo e($professionTitle); ?></span>
        </a>
        <a href="<?php echo e(route('front.chatList')); ?>" id="mobileChatPg" class="btn btn-chat-astro">
            <img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/images/chat.svg')); ?>" alt="chat">
            <span>Chat With <?php echo e($professionTitle); ?></span>
        </a>
    </div>
<?php endif; ?>



<div id="callinfomodal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-sm h-100 d-flex align-items-center">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">

                <h4 class="modal-title font-weight-bold">
                    Accept Call Request
                </h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">

                <form id="callForm">
                    <input type="hidden" name="callId" id="callIdInput" value="">
                    <input type="hidden" id="astrologerIdInput" name="astrologerId" value="">
                    <input type="hidden" id="calltypeInput" name="call_type" value="">
                    <div class="text-center">
                        <a class="btn btn-chataccept  active d-inline-block m-2" id="startcall" role="button"
                            data-toggle="modal">
                            Start Call
                        </a>
                        <a class="btn btn-chatreject active d-inline-block m-2" id="rejectcall" role="button"
                            data-toggle="modal">
                            Reject Call
                        </a>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>



<!-- Add Select2 CSS CDN -->


<div class="modal fade rounded mt-2 mt-md-5 login-offer" id="loginSignUp" tabindex="-1" role="dialog"
    aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-md modal-dialog-centered user-login-modal-dialog">
        <div class="modal-content">
            <div class="modal-body pt-0 pb-0">
                <!-- <div class="login-offer-bg d-none">
                    <p class="text-white font-22 text-center font-weight-bold p-0 m-0 offertxt1">Get
                        Consultation from Experts</p>
                    <p class="text-center p-0 m-0 offertxt2 ">First Chat Free</p>
                </div> -->
                <div class="bg-white body">
                    <div class="row ">
                        <div class="col-md-12 user-login-surface">
                            <div class="user-login-topbar">
                                <button type="button" class="close login-sig-close-btn loginCloseBut" data-dismiss="modal"
                                    aria-hidden="true" aria-label="Close">
                                    X
                                </button>
                            </div>
                            <!-- <ul class="nav nav-tabs"></ul> -->
                            <!-- Tab panes -->
                            <div class="tab-content">
                                <div class="tab-pane active" id="LoginRegisterWithOTP">
                                    <div class="user-login-brand">
                                        <img src="<?php echo e(full_asset_path($logo->value)); ?>" alt="<?php echo e($appName->value); ?>" class="user-login-brand-logo">
                                        <p class="user-login-brand-name notranslate"><?php echo e($appName->value); ?></p>
                                    </div>
                                    <!-- <div class="col-md-12 text-center font-22 ">
                                        <h3 class="user-login-title">Sign In</h3>
                                    </div> -->
                                    <div class="user-login-divider">
                                        <span>Login or sign up</span>
                                    </div>
                                    <div>
                                        <p class="user-login-subtitle text-center pb-md-0 pb-2 mb-0">Enter your mobile number to continue</p>
                                    </div>
                                    <div class="pt-4">
                                        <div class="row">
                                            <div class="col-md-12 mb-4">
                                                <div class="d-flex inputform country-dropdown-container" id="header-country-dropdown-container">
                                                    <!-- Country Code Dropdown -->
                                                    <select class="form-control select2" id="countryCode"name="countryCode">
                                                        <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option data-country="in" value="+<?php echo e($country->phonecode); ?>" data-ucname="India">
                                                                +<?php echo e($country->phonecode); ?> <?php echo e($country->iso); ?>

                                                            </option>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </select>
                                                    <!-- Mobile Number Input -->
                                                    <input class="form-control mobilenumber border-left text-box single-line" id="contactNo" maxlength="12" name="contactNo" placeholder="Enter Mobile Number." type="number">
                                                    <input type="hidden" id="validOtp" value="" />
                                                </div>
                                                <!--<span class="text-danger field-validation-error  ContactMobile-error" style="display: none">Please Enter Your Mobile Number</span>-->
                                                <span class="text-danger field-validation-error otp-error" id="mobileMessage"></span>
                                            </div>
                                        </div>

                                        <!-- Get OTP Button -->
                                        <div class="form-group text-center">
                                            <button class="font-weight-bold ml-0 w-100 btn btn-chat" id="loaderOtpLogin" type="button" style="display:none;" disabled="">
                                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                Loading...
                                            </button>
                                            <!--<input type="button" id="getOtp" value="Get OTP" class="font-weight-bold ml-0 w-100 btn btn-chat valid" aria-invalid="false" onclick="phoneAuth()" >-->
                                            <input type="button" id="sendOtpBtn" value="Continue" class="font-weight-bold ml-0 w-100 btn btn-chat valid" aria-invalid="false" >
                                        </div>
                                    </div>
                                    <div class="container mt-3 mb-3">
                                        <div class="row">
                                            

                                            <div class="col-md-12">
                                                <button
                                                    class="btn w-100 d-flex align-items-center justify-content-center"
                                                    id="googleLoginBtnMain">
                                                   <i class="fa-brands fa-google mr-2"></i>
                                                    <span>Continue With Google</span>
                                                </button>
                                            </div>
                                            <!--<div class="col-md-12 mt-2">-->
                                            <!--    <button-->
                                            <!--        class="btn btn-success w-100 d-flex align-items-center justify-content-center"-->
                                            <!--        onclick="oauth('WHATSAPP')">-->
                                            <!--        <i class="fa-brands fa-whatsapp mr-2" style="font-size: 21px"></i>-->
                                            <!--        <span>Continue With Whatsapp</span>-->
                                            <!--    </button>-->
                                            <!--</div>-->
                                        </div>
                                    </div>
                                    <div class="form-group mt-auto">
                                        <div class="col-md-11 list-inline-item ml-md-3 ml-sm-0">
                                            <p class="text-dark font-13 text-center pb-md-0 pb-2 mb-0 user-login-legal">
                                                By signing in, you agree to our&nbsp;<a class="text-dark font-13" style="color:var(--theme-purple-dark) !important" href="<?php echo e(route('front.termscondition')); ?>" target="_blank">Terms Of Use</a>&nbsp;and&nbsp;<a class="text-dark font-13" style="color:var(--theme-purple-dark) !important" href="<?php echo e(route('front.privacyPolicy')); ?>" target="_blank">Privacy Policy</a>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- OTP Input (Initially Hidden) -->
                                <div class="row">
                                    <div class="col-md-12 mb-4">
                                        <!--<div id="otpInputGroup" style="display: none;">-->
                                        <div id="otpInputGroup" class="d-none">
                                            <div class="col-md-12 text-center pb-2 pb-md-4">
                                                <h3 class="font-22 font-weight-bold">OTP Verification</h3>
                                            </div>
                                            <div class="otpheader pb-2 align-items-center">
                                                <!--Enter 6 digit code sent to Your Number.<a href="#" onclick="editMobile()" class="pl-1  font-14 text-danger">Edit</a>-->
                                                Enter 6 digit code sent to Your Number.<a href="#" onclick="editMobileNumber()" class="pl-1  font-14 text-danger">Edit</a>
                                            </div>
                                            <div class="form-group">
                                                <!--<input class="form-control" id="otp" name="otp" placeholder="Enter OTP" type="number">-->
                                                <input class="form-control" id="otpCode" name="otp" placeholder="Enter OTP" type="number">
                                            </div>
                                            <div class="form-group float-right">
                                                <button id="resendOtpBtn" class="btn btn-sm text-primary" onclick="startOtpTimer()">Resend OTP</button>
                                            </div>
                                            <span class="text-danger" id="otpLoginMessage"></span>

                                            <form method="post" action="<?php echo e(route('front.verifyOTL')); ?>"
                                                id="OtpLesslogin">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="otl_token" id="otl_token">
                                                <input id="veifycontactNo" name="contactNo" type="hidden"
                                                    value="" />
                                                <input id="veifycountryCode" name="countryCode" type="hidden"
                                                    value="" />
                                                <input id="country" name="country" type="hidden"
                                                    value="" />
                                                <input id="name" name="name" type="hidden"
                                                    value="" />
                                            </form>

                                            <div class="form-group text-center">
                                                <div class="my-0 w-100">
                                                    <button class="font-weight-bold w-100 btn btn-chat ml-0" id="loaderVerifyLogin" type="button" style="display:none" disabled="">
                                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                        Loading...
                                                    </button>

                                                    <!--<input type="submit" value="Submit" class="btn btn-chat font-weight-bold w-100 ml-0 mt-3" id="btnVerify" onclick="verifyOTP()">-->
                                                    <input type="button" value="Submit" id="verifyOtpBtn" class="btn btn-chat font-weight-bold w-100 ml-0 mt-3">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- <div class="text-center user-login-app-links">
                                    <p>Download Our App For Better Experience</p>
                                    <a href="<?php echo e($playstore->value); ?>" class="mt-2"><img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/images/google-play.png')); ?>" alt="google-play" class="mt-2 img-fluid" width="183" height="54" loading="lazy"></a>
                                    <a href="<?php echo e($appstore->value); ?>"><img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/images/app-store.png')); ?>" alt="google-play" class="img-fluid mt-2" width="183" height="54" loading="lazy"></a>
                                  </div> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<!-- Added by bhushan borse on 12, June 2025 -->
<script>
$(document).ready(function () {

    $('#sendOtpBtn').click(function () {
        const mobile = $('#contactNo').val();
        const countryCode = $('#countryCode').val().trim().replace('+', '');
         const fullNumber = countryCode + mobile;
        $('#otpLoginMessage').text('');
        $('#mobileMessage').text('')
        $("#validOtp").val("");
        $("#otpCode").val("")


        if (mobile?.length <= 0) {
            $('#mobileMessage').text('Please Enter Your Mobile Number');
            return
        }

        console.log("mobile :: ", mobile)
        $.ajax({
            url: '<?php echo e(route("api.checkContactAndSendOTP")); ?>',
            method: 'POST',
            data: {
                contactNo: mobile,
                fromApp: "user",
                countryCode: countryCode,
                type: "login",
                fromWeb: 1
            },
            success: function (res) {
                console.log("ddd :: ", res)
                makeAction(res.status == 200)
                if (res.status == 200) {
                    $('#mobileMessage').text('');
                    $("#validOtp").val(res.otp)
                    $('#otpInputGroup').removeClass('d-none');
                    $('#sendOtpBtn').addClass('d-none');
                    $('#googleLoginBtnMain').closest('.col-md-12').addClass('d-none');
                } else {
                    $('#mobileMessage').text(res.message);
                    $("#validOtp").val("")
                    $('#otpInputGroup').addClass('d-none');
                    $('#sendOtpBtn').removeClass('d-none');
                }
            },
            error: function (e) {
                // $('#otpLoginMessage').text('Error occurred while sending OTP.');
                console.log("mobile error :: ", mobile, e)
                $('#mobileMessage').html(e?.responseJSON?.message);
            }
        });
    });
     $('#resendOtpBtn').click(function () {
        const mobile = $('#contactNo').val();
        const countryCode = $('#countryCode').val().trim().replace('+', '');
        const fullNumber = countryCode + mobile;
        $('#otpLoginMessage').text('');
        $('#mobileMessage').text('')
        $.ajax({
            url: '<?php echo e(route("api.resendOtp")); ?>',
            method: 'POST',
            data: {
                contactNo: fullNumber,
                fromWeb: 1,
            },
            success: function (res) {
                console.log("ddd :: ", res)
                makeAction(res.status == 200)
                if (res.status == 200) {
                     toastr.success('OTP resend successfully');
                    if (res.otp) {
                        $("#validOtp").val(res.otp);
                    }
                    $('#mobileMessage').text('');
                    $('#otpInputGroup').removeClass('d-none');
                    $('#sendOtpBtn').addClass('d-none');
                    $('#googleLoginBtnMain').closest('.col-md-12').addClass('d-none');
                } else {
                     toastr.error(res.message);
                    $('#otpInputGroup').addClass('d-none');
                    $('#sendOtpBtn').removeClass('d-none');
                }
            },
            error: function (e) {
                toastr.error(e?.responseJSON?.message);
            }
        });
    });

    $('#verifyOtpBtn').click(function () {
        const mobile = $('#contactNo').val();
        const otpCode = $('#otpCode').val();
        const code = $('#validOtp').val();
        const countryCode = $('#countryCode').val().trim();

        if (otpCode?.length <= 0) {
            $("#otpLoginMessage").html("Enter OTP")
            return
        }


        if (atob(code) != otpCode) {
            $("#otpLoginMessage").html("Invalid OTP")
            return
        }

        $("#otpLoginMessage").html("")


        $.ajax({
            url: '<?php echo e(route("front.verifyOTL")); ?>',
            method: 'POST',
            data: {
                contactNo: mobile,
                otp: otpCode,
                countryCode: countryCode,
                country: '',
                fromWeb: 1
            },
            success: function (res) {
                console.log(" res :: ", res)
                if (res.status == 200) {
                    location.reload();
                } else {
                    $('#mobileMessage').text(res.message);
                    console.log("Invalid OTP.")
                }
            },
            error: function (xhr) {
                // $('#otpLoginMessage').text('Error verifying OTP.');
                console.log("Error verifying OTP.")
                $('#mobileMessage').html(xhr?.responseJSON?.message || "Error verifying OTP");
            }
        });
    });

});

function updateLoginModalButtonState() {
    const mobile = ($('#contactNo').val() || '').trim();
    const otp = ($('#otpCode').val() || '').trim();

    $('#sendOtpBtn').toggleClass('login-filled', mobile.length > 0);
    $('#verifyOtpBtn').toggleClass('login-filled', otp.length > 0);
}

$(document).on('input', '#contactNo, #otpCode', function () {
    updateLoginModalButtonState();
});

$(document).on('change', '#countryCode', function () {
    updateLoginModalButtonState();
});

$('#loginSignUp').on('shown.bs.modal', function () {
    updateLoginModalButtonState();
});

function makeAction(action = false) {
    if (action) {
        $("#contactNo").attr("readonly", true)
        $("#contactNo").attr("disabled", true)
        $("#countryCode").attr("readonly", true)
        $("#countryCode").attr("disabled", true)
        $("#header-country-dropdown-container").css('background-color', '#e9ecef')
    }
    if (!action) {
        $("#contactNo").removeAttr("readonly");
        $("#contactNo").removeAttr("disabled");
        $("#countryCode").removeAttr("readonly");
        $("#countryCode").removeAttr("disabled");
        $("#header-country-dropdown-container").css('background-color', '')
    }
}

function editMobileNumber() {
    $("#validOtp").val("")
    $('#otpInputGroup').addClass('d-none');
    $('#sendOtpBtn').removeClass('d-none');
    $('#googleLoginBtnMain').closest('.col-md-12').removeClass('d-none');
    makeAction(false)
    updateLoginModalButtonState();
}
</script>
<!-- Added by bhushan borse on 12, June 2025 -->

<script>
    $(document).ready(function() {
        // Initialize Select2

        $('#countryCode').select2({
            dropdownAutoWidth: true,
            width: 'resolve',
            minimumResultsForSearch: 0
        });
    });

</script>


<?php if(authcheck()): ?>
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
                                    url: '<?php echo e(route('storeSubscriptionId')); ?>',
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


<script src="https://www.gstatic.com/firebasejs/7.9.1/firebase-app.js"></script>
<script src="https://www.gstatic.com/firebasejs/7.9.1/firebase-auth.js"></script>
<script src="https://www.gstatic.com/firebasejs/7.9.1/firebase-firestore.js"></script>
<script src="https://www.gstatic.com/firebasejs/7.9.1/firebase-storage.js"></script>



<script>
    var firebaseConfig = {
        apiKey: "<?php echo e($apiKey->value); ?>",
        databaseURL: "<?php echo e($databaseURL->value); ?>",
        authDomain: "<?php echo e($authDomain->value); ?>",
        projectId: "<?php echo e($projectId->value); ?>",
        storageBucket: "<?php echo e($storageBucket->value); ?>",
        messagingSenderId: "<?php echo e($messagingSenderId->value); ?>",
        appId: "<?php echo e($appId->value); ?>",
        measurementId: "<?php echo e($measurementId->value); ?>"
    };

    try {
        // console.log("Initializing Firebase with config:", firebaseConfig);
        firebase.initializeApp(firebaseConfig);
        // console.log("Firebase initialized successfully");
    } catch (e) {
        console.error("Firebase initialization failed:", e);
    }

    window.firebaseReadyPromise = Promise.resolve(null);

    <?php if(authcheck() && !empty($token)): ?>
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
            url: "<?php echo e(route('front.logout')); ?>", // URL of your logout route
            type: 'GET',
            success: function(response) {

                toastr.success('Logged out successfully');

                setTimeout(function() {
                    window.location.reload();
                }, 2000);
            },
            error: function(xhr, status, error) {
                toastr.error(error);
            }
        });
    }
</script>

<?php if(authcheck()): ?>
    <script>
        // Store the IDs of notifications that have already triggered a modal
        // Store the IDs of notifications that have already triggered a modal
        let processedNotifications = new Set(JSON.parse(localStorage.getItem('processedNotifications') || '[]'));

        function persistProcessedNotifications() {
            localStorage.setItem('processedNotifications', JSON.stringify(Array.from(processedNotifications).slice(-50))); // Keep last 50
        }

        function setCallIds(callId, astrologerId, call_type) {
            document.getElementById('callIdInput').value = callId;
            document.getElementById('astrologerIdInput').value = astrologerId;
            document.getElementById('calltypeInput').value = call_type;
        }

        // ---------------------

        // Retrieve last processed ID from localStorage or set it to 0 if not present
        let lastProcessedId = parseInt(localStorage.getItem('lastProcessedId')) || 0;

        setInterval(function() {
            fetch("<?php echo e(route('api.getUserNotification', ['token' => $token])); ?>", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                })
                .then(response => response.json())
                .then(data => {
                    const notificationDropdown = document.getElementById('notificationDropdown');
                    const notificationCount = document.getElementById('notificationCount');
                    if (!notificationDropdown) return;

                    // Create a container for all notification content
                    let notificationContent = document.createElement('div');

                    if (data.recordList.length > 0) {
                        // Create notification list
                        const notificationList = document.createElement('ul');
                        notificationList.id = 'notificationList';

                        data.recordList.forEach(notification => {
                            if (!notification) return;
                            const isChatAccepted = ['Accepted', 'Confirmed'].includes(notification.chatStatus);
                            const isCallAccepted = ['Accepted', 'Confirmed'].includes(notification.callStatus);

                            // Check if the notification is new
                            if (notification.id > lastProcessedId) {
                                playSound("<?php echo e(asset('sound/livechat-129007.mp3')); ?>");
                                localStorage.setItem('lastProcessedId', notification.id);
                                lastProcessedId = notification.id;
                            }

                            // Create notification item
                            const listItem = document.createElement('li');
                            listItem.className = 'd-lg-block';
                            listItem.setAttribute('not-id', notification.id);

                            listItem.innerHTML = `
                                <div>
                                    <a class="dropdown-item"
                                        ${isChatAccepted ?
                                            `href="<?php echo e(route('front.chat')); ?>?astrologerId=${notification.astrologerId}&chatId=${notification.chatId}"` :
                                            (isCallAccepted ?
                                                `href="<?php echo e(route('front.call')); ?>?astrologerId=${notification.astrologerId}&callId=${notification.callId}&call_type=${notification.call_type}"` :
                                                '')}>
                                        <span class="mr-2 accSet accSettingWeb">
                                            <i class="fa-solid fa-bell"></i>
                                        </span>
                                        <span>${notification.title}</span>
                                    </a>
                                </div>
                            `;

                            notificationList.appendChild(listItem);

                            // Process modal opening logic
                            if ((isChatAccepted || isCallAccepted) && !processedNotifications.has(notification.id)) {
                                // Check if we are already on the call or chat page to avoid showing the modal
                                const currentUrl = window.location.href;
                                const isOnChatPage = currentUrl.includes('/chat') && currentUrl.includes('chatId=' + notification.chatId);
                                const isOnCallPage = (currentUrl.includes('/call') || currentUrl.includes('/audiocall')) && currentUrl.includes('callId=' + notification.callId);

                                if (!isOnChatPage) {
                                    processedNotifications.add(notification.id);
                                    persistProcessedNotifications();
                                    if (isCallAccepted) {
                                        if (isOnCallPage && $('#wait-overlay').length > 0) {
                                            $('#wait-overlay').hide(); // Immediate removal
                                            $('#loadingOverlay').css('display', 'flex').find('#loadingText').text('Initializing call...');
                                            if ($('#acceptanceModal').length > 0) {
                                                $('#acceptanceModal').modal('hide');
                                            }
                                        }
                                        setCallIds(notification.callId, notification.astrologerId, notification.call_type);
                                        if (notification.call_method != 'exotel') {
                                            $('#callinfomodal').modal('show');
                                            // Close modal automatically if they navigate or modal is already open
                                            setTimeout(() => {
                                                if($('#callinfomodal').hasClass('show')) {
                                                     // $(window).on('beforeunload', () => $('#callinfomodal').modal('hide'));
                                                }
                                            }, 500);
                                        }
                                    }
                                } else {
                                    // If we are already on the page, mark it as handled so we don't show it again
                                    processedNotifications.add(notification.id);
                                    persistProcessedNotifications();
                                }
                            }
                        });

                        notificationContent.appendChild(notificationList);

                        // Add Clear Notifications button
                        const clearButton = document.createElement('a');
                        clearButton.className = 'dropdown-item text-center btn clear-notification';
                        clearButton.id = 'clearNotifications';
                        clearButton.textContent = 'Clear Notifications';
                        clearButton.onclick = function() {
                            // Implement your clear notifications logic here
                            // For example:
                            fetch("<?php echo e(route('api.deleteAllUserNotification', ['token' => $token])); ?>", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                },
                            })
                            .then(() => {
                                toastr.success('Notification Cleared Successfully');
                                if (notificationCount) {
                                    notificationCount.innerText = '0';
                                }
                                notificationDropdown.innerHTML = `
                                    <ul id="notificationList">
                                        <li class="d-lg-block">
                                            <span class="dropdown-item text-center">No Notification Yet</span>
                                        </li>
                                    </ul>
                                `;
                            })
                            .catch(error => console.error('Error clearing notifications:', error));
                        };
                        notificationContent.appendChild(clearButton);

                        if (notificationCount) {
                            notificationCount.innerText = data.recordList.length;
                        }
                    } else {
                        // No notifications case
                        notificationContent.innerHTML = `
                            <ul id="notificationList">
                                <li class="d-lg-block">
                                    <span class="dropdown-item text-center">No Notification Yet</span>
                                </li>
                            </ul>
                        `;
                        if (notificationCount) {
                            notificationCount.innerText = '0';
                        }
                    }

                    // Replace the dropdown content
                    notificationDropdown.innerHTML = '';
                    notificationDropdown.appendChild(notificationContent);
                })
                .catch(error => console.error('Error fetching notifications:', error));
        }, 3000);

        function playSound(url) {
            const audio = new Audio(url);
            audio.play();
        }

        // Start Call

        $('#startcall').click(function(e) {
            e.preventDefault();
            var formData = $('#callForm').serialize();
            var astrologerId = $("#astrologerIdInput").val();
            var callId = $("#callIdInput").val();
            var call_type = $("#calltypeInput").val();


            $.ajax({
                url: "<?php echo e(route('api.acceptCallRequestFromCustomer', ['token' => $token])); ?>",
                type: 'POST',
                data: formData,
                success: function(response) {
                    toastr.success('Call Started Successfully..Wait');
                    window.location.href = "<?php echo e(route('front.call')); ?>" + "?astrologerId=" +
                        astrologerId + "&callId=" + callId + "&call_type=" + call_type;
                },
                error: function(xhr, status, error) {
                    toastr.error(xhr.responseText);
                }
            });
        });


        // Reject Call

        $('#rejectcall').click(function(e) {
            e.preventDefault();
            var formData = $('#callForm').serialize();
            var astrologerId = $("#astrologerIdInput").val();

            $.ajax({
                url: "<?php echo e(route('api.rejectCallRequestFromCustomer', ['token' => $token])); ?>",
                type: 'POST',
                data: formData,
                success: function(response) {
                    toastr.success('Call Rejected Successfully.');
                    setTimeout(function() {
                        window.location.reload();
                    }, 2000);
                },
                error: function(xhr, status, error) {
                    toastr.error(xhr.responseText);
                }
            });
        });

        $('#clearNotifications').click(function(e) {
            e.preventDefault();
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
    </script>
<?php endif; ?>

<script>

    let countdownInterval;

    function startOtpTimer() {
        let countdown = 30;
        let $btn = $('#resendOtpBtn');
        $btn.prop('disabled', true).html(`Resend OTP in <span id="timer">${countdown}</span>s`);
        $btn.prop('disabled', true).removeClass('text-primary').addClass(`text-info`);

        clearInterval(countdownInterval); // clear previous
        countdownInterval = setInterval(function () {
            countdown--;
            $('#timer').text(countdown);
            if (countdown <= 0) {
                clearInterval(countdownInterval);
                $btn.prop('disabled', false).removeClass('text-info').addClass(`text-primary`).text('Resend OTP');
            }
        }, 1000);
    }

</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mobileBottomCta = document.querySelector('.mobile-bottom-cta');
        const footer = document.getElementById('footer');

        if (!mobileBottomCta || !footer || !('IntersectionObserver' in window)) {
            return;
        }

        const footerObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                mobileBottomCta.classList.toggle('footer-visible', entry.isIntersecting);
            });
        }, {
            threshold: 0.1
        });

        footerObserver.observe(footer);
    });

    $(document).ready(function () {
        const googleLoginBtn = document.getElementById('googleLoginBtnMain');
        if (googleLoginBtn) {
            console.log("Google Login button found, attaching listener");
            googleLoginBtn.addEventListener('click', async function () {
                console.log("Google Login button clicked");
                try {
                    const provider = new firebase.auth.GoogleAuthProvider();
                    firebase.auth().signInWithPopup(provider)
                    .then(async (result) => {
                        console.log("Firebase login result:", result);
                        const idToken = await result.user.getIdToken();

                        // Send to backend via relative path to avoid CORS issues if testing on localhost
                        $.ajax({
                            url: '/verifyOTL',
                            method: 'POST',
                            data: {
                                _token: '<?php echo e(csrf_token()); ?>',
                                fromWeb: 1,
                                isGoogleLogin: 1,
                                email: result.user?.email,
                                name: result.user?.displayName,
                                countryCode: '+91'
                            },
                            success: function (res) {
                                console.log("Backend response:", res);
                                if (res.status == 200) {
                                    location.reload();
                                } else {
                                    alert("Login failed: " + res.message);
                                }
                            },
                            error: function (xhr) {
                                console.error("Backend error:", xhr);
                                alert("Login failed: " + (xhr?.responseJSON?.message || "Unknown error"));
                            }
                        });
                    })
                    .catch((error) => {
                        console.error("Firebase login popup error:", error);
                        alert("Firebase login failed: " + error.message);
                    });
                } catch (e) {
                    console.error("Firebase Auth Provider error:", e);
                    alert("Google Login Error: " + e.message);
                }
            });
        } else {
            console.error("Google Login button #googleLoginBtnMain not found!");
        }
    });
</script>
<?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/layout/header.blade.php ENDPATH**/ ?>