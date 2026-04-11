<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(ucfirst($professionTitle)); ?> Login</title>
    <link rel="icon" href="/<?php echo e($logo['value']); ?>" type="image/x-icon">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <meta
        content="Ask an online <?php echo e($professionTitle); ?> and get instant consultation on top Astrology portal. Accurate astrology predictions and solutions by India's best <?php echo e($professionTitle); ?>s' team."
        name="description" />
    <meta property="Keywords" content="" />

    <meta name="twitter:card" content="summary" />
    <meta name="twitter:site" content="" />
    <meta name="twitter:description"
        content="Ask an online <?php echo e($professionTitle); ?> and get instant consultation on top Astrology portal. Accurate astrology predictions and solutions by India's best <?php echo e($professionTitle); ?>s' team." />
    <meta name="twitter:title"
        content="Online Astrology Consultation, Ask an <?php echo e(ucfirst($professionTitle)); ?> - <?php echo e(ucfirst($appname)); ?>" />
    <meta name="twitter:image" content="/storage/images/AdminLogo1707194841.png" />

    <meta property="og:type" content="website" />
    <meta property="og:title"
        content="Online Astrology Consultation, Ask an <?php echo e(ucfirst($professionTitle)); ?> - <?php echo e(ucfirst($appname)); ?>" />
    <meta property="og:description"
        content="Ask an online <?php echo e($professionTitle); ?> and get instant consultation on top Astrology portal. Accurate astrology predictions and solutions by India's best <?php echo e($professionTitle); ?>s' team." />
    <meta property="og:image" content="/storage/images/AdminLogo1707194841.png" />
    <meta property="og:url" content="index.html" />
    <meta property="og:site_name" content="<?php echo e(ucfirst($appname)); ?>" />

    <title>Online Astrology Consultation, Ask an <?php echo e(ucfirst($professionTitle)); ?> - <?php echo e(ucfirst($appname)); ?> </title>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">


    <link href="index.html" rel="canonical" />


    

    <link rel="preconnect" as="font"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/fonts/fontawesome-webfont.woff2?v=4.7.0"
        type="font/woff2" crossorigin />

    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/newcss.css')); ?>">

    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/app.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/app.css')); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />


    <link href="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/css/font/stylesheet.css')); ?>"
        rel="stylesheet" />




    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/fontawesome.min.css" />
    </noscript>

    <link rel="stylesheet"
        href="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/css/carousel/owl.carousel.min.css')); ?>">
    <link rel="stylesheet"
        href="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/css/carousel/owl.carousel.css')); ?>">
    <link href="<?php echo e(asset('frontend/select2/npm/select2@4.1.0-rc.0/dist/css/select2.min.css')); ?>"
        rel="stylesheet" />


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.10.8/sweetalert2.min.css"
        integrity="sha512-OWGg8FcHstyYFwtjfkiCoYHW2hG3PDWwdtczPAPUcETobBJOVCouKig8rqED0NMLcT9GtE4jw6IT1CSrwY87uw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <script src="<?php echo e(asset('build/assets/jquery.min.js')); ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <link rel="preload" href="https://translate.google.com/translate_a/element.js?cb=googleTranslateInit"
        as="script">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <?php
        $appName = DB::table('systemflag')->where('name', 'AppName')->select('value')->first();
        $countries = DB::table('countries')->orderByRaw('CASE WHEN phonecode = 91 THEN 0 ELSE 1 END')->get();
    ?>


    <style>
        .select2-selection__rendered {
            margin-top: 5px !important;
        }

        body {
            background:
                radial-gradient(circle at top right, rgba(42, 28, 64, 0.16), transparent 22%),
                linear-gradient(180deg, rgba(42, 28, 64, 0.06) 0%, #fff 32%);
            min-height: 100vh;
        }

        .astro-login-page {
            padding: 42px 0;
        }

        .astro-login-shell {
            background: #fff;
            border: 1px solid rgba(42, 28, 64, 0.08);
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 24px 54px rgba(42, 28, 64, 0.1);
        }

        .astro-login-hero {
            background: linear-gradient(180deg, #2a1c40 0%, #3d295f 100%);
            color: #fff;
            height: 100%;
            padding: 42px 34px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .astro-login-brand {
            display: flex;
            align-items: center;
            font-size:2rem;
            gap: 14px;
            margin-bottom: 20px;
        }

        .astro-login-brand img {
            width: 100px;
            height: 100px;
            object-fit: contain;
            background: rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 8px;
        }

        .astro-login-hero h1 {
            color: #fff;
            font-size: 2rem;
            line-height: 1.15;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .astro-login-hero p,
        .astro-login-hero span,
        .astro-login-hero li {
            color: rgba(255,255,255,0.86);
        }

        .astro-login-points {
            display: grid;
            gap: 12px;
            margin-top: 26px;
        }

        .astro-login-point {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 18px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
        }

        .astro-login-point i {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.14);
            color: #fff;
        }

        .astro-login-form-wrap {
            padding: 38px 34px;
        }

        .astro-login-eyebrow {
            display: inline-flex;
            align-items: center;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(42, 28, 64, 0.08);
            color: var(--theme-purple-dark, #2a1c40);
            font-size: 0.82rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 12px;
        }

        .astro-login-title {
            color: var(--theme-purple-dark, #2a1c40);
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .astro-login-subtitle {
            color: #6c637d;
            margin-bottom: 24px;
        }

        .login-form-card {
            border: 1px solid rgba(42, 28, 64, 0.1);
            border-radius: 24px;
            background: #fff;
            box-shadow: 0 14px 34px rgba(42, 28, 64, 0.06);
        }

        .login-form-card .form-control,
        .login-form-card .select2-container--default .select2-selection--single {
            min-height: 48px;
            border-radius: 14px !important;
            border-color: rgba(42, 28, 64, 0.14) !important;
            box-shadow: none !important;
        }

        .login-form-card .btn-chat,
        .login-form-card .btn-danger {
            min-height: 48px;
            border-radius: 999px;
            font-weight: 700;
            border: 0;
        }

        .login-form-card .btn-chat {
            background: var(--theme-purple-dark, #2a1c40);
            color:#fff;
        }

        .login-form-card .btn-danger {
            background: #ea4335;
        }

        .login-form-card .terms-text {
            color: #6c637d;
            font-size: 13px;
            line-height: 1.6;
        }

        .login-form-card .otp-card {
            border-top: 1px solid rgba(42, 28, 64, 0.08);
            margin-top: 20px;
            padding-top: 20px;
        }

        .login-form-card .otpheader {
            color: #5f566f;
            text-align: center;
            margin-bottom: 12px;
        }

        /* Hide number arrows */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
            /* Firefox */
        }

        @media only screen and (max-width: 991px) {
            .astro-login-page {
                padding: 22px 0;
            }

            .astro-login-hero,
            .astro-login-form-wrap {
                padding: 24px 20px;
            }
        }
    </style>
</head>

<body>



    <div class="astro-login-page">
        <div class="containers">
            <div class="row justify-content-center">
                <div class="containers">
                    <div class="astro-login-shell">
                        <div class="row no-gutters">
                            <div class="col-lg-5">
                                <div class="astro-login-hero">
                                    <div>
                                        <div class="astro-login-brand">
                                            <img src="<?php echo e($logo['value']); ?>" alt="<?php echo e($appname); ?>">
                                            <strong><?php echo e(ucfirst($appname)); ?></strong>
                                        </div>
                                        <h1>Give Consultation To Users</h1>
                                        <p>Sign in to manage calls, chats, reports, and your professional profile from one place.</p>
                                        <div class="astro-login-points">
                                            <div class="astro-login-point">
                                                <i class="fa-solid fa-badge-check"></i>
                                                <span>Verified professional dashboard access</span>
                                            </div>
                                            <div class="astro-login-point">
                                                <i class="fa-solid fa-phone-volume"></i>
                                                <span>Handle live calls, chats, and bookings</span>
                                            </div>
                                            <div class="astro-login-point">
                                                <i class="fa-solid fa-bolt"></i>
                                                <span>Fast OTP login with mobile verification</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="astro-login-form-wrap">
                        <div class="astro-login-eyebrow"><?php echo e(ucfirst($professionTitle)); ?> Portal</div>
                        <h3 class="astro-login-title"><?php echo e(ucfirst($professionTitle)); ?> Sign In</h3>
                        <p class="astro-login-subtitle">Enter your mobile number to continue with secure OTP login.</p>
                        <div class="login-form-card">
                        <div class="text-center font-22 d-flex align-items-center justify-content-center">
                            <h3 class="font-weight-bold mb-0 d-none"><?php echo e(ucfirst($professionTitle)); ?> Sign In</h3>
                        </div>
                        <div>
                            <p class="colorblack text-center pb-md-0 pb-2 mb-2 mt-2">Enter your mobile number to continue</p>
                        </div>

                        <!-- Mobile Number Input Section -->
                        <div class="pt-4 p-2">
                            <div class="row">
                                <div class="col-md-12 mb-4">
                                    <div class="d-flex inputform country-dropdown-container p-1" style="border: 1px solid #ddd; border-radius: 4px; overflow: hidden;" id="header-country-dropdown-container">
                                        <!-- Country Code Dropdown -->
                                        <select class="form-control" id="countryCode" name="countryCode" style="border: none; border-right: 1px solid #ddd; border-radius: 0; width: 20%;">
                                            <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option data-country="in" value="+<?php echo e($country->phonecode); ?>" data-ucname="India">+<?php echo e($country->phonecode); ?> <?php echo e($country->iso); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                        <!-- Mobile Number Input -->
                                        <input class="form-control mobilenumber text-box single-line" id="contactNo" maxlength="12" name="contactNo" placeholder="Enter Mobile Number" type="number" value="" style="border: none; border-radius: 0; width: 90%;">
                                        <input type="hidden" id="validOtp" value="" />
                                    </div>

                                    <!--<span class="text-danger field-validation-error ContactMobile-error" style="display: none">Please Enter Your Mobile Number</span>-->
                                    <span class="text-danger field-validation-error otp-error" id="mobileMessage"></span>
                                </div>
                            </div>

                            <!-- Get OTP Button -->
                            <div class="form-group text-center">
                                <button class="font-weight-bold ml-0 w-100 btn btn-chat" id="loaderOtpLogin" type="button" style="display:none;" disabled="">
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    Loading...
                                </button>
                                <!--<input type="button" id="getOtp" value="Get OTP" class="font-weight-bold ml-0 w-100 btn btn-chat valid" aria-invalid="false" onclick="phoneAuth()">-->
                                <input type="button" id="sendOtpBtn" value="Send OTP" class="font-weight-bold ml-0 w-100 btn btn-chat valid" aria-invalid="false">
                            </div>
                        </div>

                        <!-- Continue With Gmail Button -->
                        <div class="container px-0 mt-4 mb-3">
                            <div class="row">
                                <div class="col-md-12">
                                    <button
                                        class="btn btn-danger w-100 d-flex align-items-center justify-content-center"
                                        id="googleLoginBtn">
                                        <i class="fa-solid fa-envelope mr-2"></i>
                                        <span>Continue With Gmail</span>
                                    </button>
                                </div>    
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="form-group">
                            <div class="col-md-11 list-inline-item ml-md-3 ml-sm-0">
                                <p class="terms-text text-center pb-md-0 pb-2 mb-0">
                                    By signing in, you agree to our&nbsp;<a class="text-dark font-13"
                                        style="color:#EE4E5E !important"
                                        href="<?php echo e(route('front.astrologerTermsCondition')); ?>" target="_blank">Terms Of
                                        Use</a>&nbsp;and&nbsp;<a class="text-dark font-13"
                                        style="color:#EE4E5E !important"
                                        href="<?php echo e(route('front.astrologerPrivacyPolicy')); ?>" target="_blank">Privacy
                                        Policy</a>
                                </p>
                            </div>
                        </div>

                        <!-- OTP Input Section (Initially Hidden) -->
                        <div class="row">
                            <div class="col-md-12 mb-4">
                                <!--<div id="otpInputGroup" style="display: none;">-->
                                <div id="otpInputGroup" class="d-none otp-card">
                                    <div class="col-md-12 text-center pb-2 pb-md-4">
                                        <h3 class="font-22 font-weight-bold">OTP Verification</h3>
                                    </div>
                                    <div class="otpheader pb-2 align-items-center">
                                        <!--Enter 6 digit code sent to Your Number.<a href="#" onclick="editMobile()" class="pl-1 font-14 text-danger">Edit</a>-->
                                        Enter 6 digit code sent to Your Number.<a href="#" onclick="editMobileNumber()" class="pl-1  font-14 text-danger">Edit</a>
                                    </div>
                                    <div class="form-group">
                                        <!--<input class="form-control" id="otp" name="otp" placeholder="Enter OTP" type="text" maxlength="6" oninput="validateOTPInput(this)">-->
                                        <input class="form-control" id="otpCode" name="otp" placeholder="Enter OTP" type="text" maxlength="6">
                                        <!--<span class="text-danger field-validation-error otp-error" style="display: none" id="otpError"></span>-->
                                        <span class="text-danger field-validation-error otp-error" id="otpLoginMessage"></span>
                                    </div>  
                                        <input id="contactNo" name="contactNo" type="hidden" value="" />
                                        <input id="countryCode" name="countryCode" type="hidden" value="" />
                                    <div class="form-group text-center">
                                        <div class="my-0 w-100">
                                            <button class="font-weight-bold w-100 btn btn-chat ml-0" id="loaderVerifyLogin" type="button" style="display:none" disabled="">
                                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                Loading...
                                            </button>

                                            <input type="button" value="Submit" class="btn btn-chat font-weight-bold w-100 ml-0 mt-3" id="verifyOtpBtn">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                    </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>


<script
    src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/js/carousel/owl.carousel.min.js')); ?>">
</script>
<script src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/js/carousel/owl.carousel.js')); ?>">
</script>
<script src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/js/popper.min.js')); ?>"></script>


<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>
<script async src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/js/bootstrap.min.js')); ?>">
</script>
<script async src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/js/popper.min.js')); ?>">
</script>
<script async src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/js/momentum.js')); ?>"></script>
<script async src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/js/bootstrap-datepicker.min.js')); ?>">
</script>
<script async src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/js/js.cookie.min.js')); ?>"></script>
<script async src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/bundle/js/AfterLoginJs.js')); ?>">
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.10.8/sweetalert2.min.js"
    integrity="sha512-FbWDiO6LEOsPMMxeEvwrJPNzc0cinzzC0cB/+I2NFlfBPFlZJ3JHSYJBtdK7PhMn0VQlCY1qxflEG+rplMwGUg=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/js/duDatepicker.js')); ?>"></script>

<script>

$(document).ready(function () {
    $('#sendOtpBtn').click(function () {
        const mobile = $('#contactNo').val();
         const countryCode = $('#countryCode').val().trim().replace('+', '');
        $('#otpLoginMessage').text('');
        $('#mobileMessage').text('')
        $("#validOtp").val("");
        $("#otpCode").val("")


        if (mobile?.length <= 0) {
            $('#mobileMessage').text('Please Enter Your Mobile Number');
            return
        }

        $.ajax({
            url: '<?php echo e(route("api.checkContactAndSendOTP")); ?>',
            method: 'POST',
            data: {
                contactNo: mobile,
                fromApp: "astrologer",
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
                } else {
                    $('#mobileMessage').html(res.message);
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


    $('#verifyOtpBtn').click(function () {
        const mobile = $('#contactNo').val();
        const otpCode = $('#otpCode').val();
        const code = $('#validOtp').val();
        const countryCode = $('#countryCode').val().trim();
        
        if (otpCode?.length <= 0) {
            $("#otpLoginMessage").html("Enter OTP")
            return
        }
        
        
        if (otpCode != atob(code)) {
            $("#otpLoginMessage").html("Invalid OTP")
            return
        }
        
        $("#otpLoginMessage").html("")
        
    
        $.ajax({
            url: '<?php echo e(route("front.verifyOTLAstro")); ?>',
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
            error: function (e) {
                // $('#otpLoginMessage').text('Error verifying OTP.');
                console.log("Error verifying OTP.")
                $('#mobileMessage').html(e?.responseJSON?.message);
            }
        });
    });
    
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
    makeAction(false)
}
</script> 
<script>
    $(document).ready(function() {

        $('#countryCode').select2({
            dropdownAutoWidth: true,
            width: 'resolve',
            minimumResultsForSearch: 0
        });

    });
</script>

<?php if(request('error')): ?>
    <script>
        toastr.error("<?php echo e(request('error')); ?>");

        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.pathname);
        }
    </script>
<?php endif; ?>
<?php
 $appId = DB::table('systemflag')->where('name', 'firebaseappId')->first();
    $measurementId = DB::table('systemflag')->where('name', 'firebasemeasurementId')->first();
    $messagingSenderId = DB::table('systemflag')->where('name', 'firebasemessagingSenderId')->first();
    $storageBucket = DB::table('systemflag')->where('name', 'firebasestorageBucket')->first();
    $projectId = DB::table('systemflag')->where('name', 'firebaseprojectId')->first();
    $authDomain = DB::table('systemflag')->where('name', 'firebaseauthDomain')->first();
    $databaseURL = DB::table('systemflag')->where('name', 'firebasedatabaseURL')->first();
    $apiKey = DB::table('systemflag')->where('name', 'firebaseapiKey')->first();
?>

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

    firebase.initializeApp(firebaseConfig);
</script>

  <script>
    document.getElementById('googleLoginBtn').addEventListener('click', async function () {
        const provider = new firebase.auth.GoogleAuthProvider();
        firebase.auth().signInWithPopup(provider)
        .then(async (result) => {
            const idToken = await result.user.getIdToken();

            // Send token to backend
            console.log(" response 1539 :: ", result.user)

            $.ajax({
                url: '<?php echo e(route("front.verifyOTLAstro")); ?>',
                method: 'POST',
                data: {
                    fromWeb: 1,
                    isGoogleLogin: 1,
                    email: result.user?.email,
                    name: result.user?.displayName
                },
                success: function (res) {
                    console.log(" res :: ", res)
                    if (res.status == 200) {
                        location.reload();
                    } else {
                        alert("Login failed: " + res.message);
                    }
                },
                error: function () {
                    alert("Login failed: " + e?.responseJSON?.message);
                }
            });
        })
        .catch((error) => {
            console.error("Firebase login error:", error);
        });
    });
</script>
<?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/astrologers/pages/astrologers-login.blade.php ENDPATH**/ ?>