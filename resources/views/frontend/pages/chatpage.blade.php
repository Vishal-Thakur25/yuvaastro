@extends('frontend.layout.master')

<style>
    /* .add-topup-btnn{
        display:none !important;
        
    } */
     .btn-new {
       
       width: 13% !important;
   }
   @media (max-width: 767.98px) {
        .btn-new {
            font-size: 12px !important;
            width: 42% !important; 
        }
    }
    .rounded {
        border: 1px solid #e4e5e6;
        border-radius: 10px !important;
    }

.attachment-icon {
    cursor: pointer;
}

.attachment-icon i {
        padding: 0;
        color: inherit;
}

.attachment-icon:hover i {
        color: inherit;
    }

    .chat-message-right {
        max-width: 70% !important;
    }

    .chat-message-left {
        max-width: 70% !important;
    }

    .chat-message-left {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .message-user-left-img {
        display: flex;
        gap: 10px;
        justify-content: start;
        align-items: center;
    }

    .message-user-left-img img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }

    .message-user-left-text {
        position: relative;
        padding: 15px 25px;
        background-color: #ffffff;
        border-radius: 15px;
        color: #000000;
        max-width: 250px;
    }

     .message-user-left-text::before {
        content: '';
        position: absolute;
        top: -26px;
        left: 15px;
        border-right: 15px solid transparent;
        border-top: 15px solid transparent;
        border-left: 0px solid transparent;
        border-bottom: 15px solid #ffffff;
    }

   

     .chat-message.chat-message-right {
        display: flex;
        flex-direction: column;
        align-items: end;
        gap: 15px;
    }

     .message-user-right {
    display: flex;
    flex-direction: column;
    align-items: end;
    gap: 15px;
}

    .message-user-right-img {
        display: flex;
        gap: 10px;
        justify-content: end;
        align-items: center;
    }

     .message-user-right-img img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }

    .message-user-right-text {
        position: relative;
        padding: 15px 25px;
        background-color: #c5e2e8;
        border-radius: 15px;
        color: #000000;
        width: 250px;
    }

     .message-user-right-text::before {
        content: '';
        position: absolute;
        top: -26px;
        right: 15px;
        border-right: 0px solid transparent;
        border-top: 15px solid transparent;
        border-left: 15px solid transparent;
        border-bottom: 15px solid #c5e2e8;
    }

    .bg-msg {
    background: #207678c4 !important;
    }

       #test{
        font-size: 18px;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: none;
        background-color: #207678;
        color: #ffffff;
        cursor: pointer;
    }


 .btn-new {

        width: 10% !important;
    }
/* Show the profile details, timer, and controls in mobile view */
@media (max-width: 767.98px) {
    .chat-messages {
        padding-bottom: 120px;
    }

    .card .py-2 {
        display: block !important;
    }

    #timerContainer {
        display: block !important;
        text-align: center;
    }

    .input-group {
        padding: 10px;
    }


    .rounded-circle {
        width: 30px;
        height: 30px;
    }


    .flex-grow-1 strong {
        font-size: 14px;
    }

    .fa-paperclip, .fa-face-smile {
        font-size: 14px;
    }

    #remainingTime {
        font-size: 12px;
    }

    #endChat {
        font-size: 12px;
        padding: 5px 10px;
        background:#fff;
        color:#000;
        font-weight:700;
    }


    .btn-new {
        font-size: 12px !important;
        width: 42% !important;
    }
}


/* Additional Styles */

/* Scrollbar styling for the chat container */
.chat-messages {
    overflow-y: auto;
    max-height: 400px;
}

.chat-messages::-webkit-scrollbar {
    width: 8px;
}

.chat-messages::-webkit-scrollbar-thumb {
    background-color: #ccc;
    border-radius: 4px;
}

.chat-messages::-webkit-scrollbar-thumb:hover {
    background-color: #aaa;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .chat-message-left, .chat-message-right {
        max-width: 90%;
    }

    .message-user-left-text, .message-user-right-text {
        max-width: 100%;
    }

    .chat-messages {
        max-height: 300px;
    }
}

/* Smooth scrolling for new messages */
.chat-messages {
    scroll-behavior: smooth;
}

/* Add a subtle shadow to message bubbles for depth */
.message-user-left-text, .message-user-right-text {
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

/* Transition for hover effects on attachment icon */
.attachment-icon i {
    transition: color 0.2s ease;
}

/* Button hover enhancements */
.btn-chat:hover {
    background-color: #007bff;
    color: white;
    transition: background-color 0.3s ease;
}

/* Subtle hover effect for images */
.message-user-left-img img, .message-user-right-img img {
    transition: transform 0.3s ease;
}

.message-user-left-img img:hover, .message-user-right-img img:hover {
    transform: scale(1.1);
}

.chat-messages {
    margin-top:5rem;
       height: 74vh !important;
    max-height: 74vh !important;
     background-color: #f8f2ea !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220'%3E%3Cg fill='none' stroke='%23e7dccd' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round' opacity='0.7'%3E%3Ccircle cx='32' cy='30' r='12'/%3E%3Cpath d='M70 28c10-10 28-10 38 0s10 28 0 38-28 10-38 0-10-28 0-38Z'/%3E%3Cpath d='M132 34h34m-17-17v34'/%3E%3Cpath d='M177 28c10 0 18 8 18 18s-8 18-18 18-18-8-18-18 8-18 18-18Z'/%3E%3Cpath d='M34 88h30l-8 14 8 14H34l8-14Z'/%3E%3Cpath d='M90 92c12 0 22 10 22 22s-10 22-22 22-22-10-22-22 10-22 22-22Z'/%3E%3Cpath d='M150 90c16 0 29 13 29 29s-13 29-29 29-29-13-29-29 13-29 29-29Z'/%3E%3Cpath d='M140 118h20M150 108v20'/%3E%3Cpath d='M34 166c18-18 48-18 66 0'/%3E%3Cpath d='M30 194h42'/%3E%3Cpath d='M124 172c0-12 10-22 22-22s22 10 22 22'/%3E%3Cpath d='M120 196h50'/%3E%3Cpath d='M186 166l10 10-10 10-10-10Z'/%3E%3C/g%3E%3C/svg%3E");
}

body .mobile-bottom-cta,
body #footer,
body .footer {
    display: none !important;
}

body.non-home-page-layout {
    padding-top: 0 !important;
}

body.non-home-page-layout .wrapper,
body,
main.content.chat-page-shell {
    margin-top: 0 !important;
    padding-top: 0 !important;
}

.chat-page-shell .container.p-0 {
    width: 100%;
    max-width: 100%;
    margin: 0 !important;
    padding: 0 !important;
}

.chat-page-title {
    font-weight: 700;
    color: #24313f;
}

.chat-page-card {
    border: 1px solid #ece6dd;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 18px 42px rgba(69, 54, 39, 0.08);
}

.chat-page-header {
    display: block !important;
    position: fixed;
    top: 96px;
    left: 0;
    right: 0;
    width: 100%;
    z-index: 30;
    padding:14px;
    background: var(--theme-purple-dark);
    color: #fff;
    box-shadow: 0 8px 20px rgba(26, 11, 48, 0.22);
}

.chat-page-contact {
    min-width: 0;
}

.chat-page-contact strong {
    display: block;
    font-size: 16px;
    color: #fff;
}

.chat-page-contact-meta {
    font-size: 12px;
    color: rgba(255, 255, 255, 0.72);
}

.chat-page-timer {
    text-align: right;
    white-space: nowrap;
}

.chat-page-timer .text-muted {
    color: #fff !important;
}

.chat-page-end-btn {
    border: 0;
    border-radius: 999px;
    background: #e45e5e;
    color: #fff;
    padding: 6px 14px;
    font-size: 12px;
    line-height: 1;
}

.chat-page-end-btn:hover {
    color: #fff;
    background: #d24e4e;
}

.chat-message-center .rounded-pill {
    width: auto !important;
    max-width: 85%;
}

.chat-page-composer-wrap {
    position: fixed;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 20;
    background: transparent;
    padding: 14px 18px calc(18px + env(safe-area-inset-bottom));
    border-top: 0;
}

.chat-page-composer {
    display: flex;
    align-items: center;
    gap: 12px;
}

.chat-page-input-shell {
    flex: 1 1 auto;
    display: flex;
    align-items: center;
    gap: 12px;
    min-height: 58px;
    padding: 8px 14px;
    background: #ffffff;
    border: 1px solid #e7e3dc;
    border-radius: 999px;
    box-shadow: 0 6px 18px rgba(87, 74, 58, 0.12);
}

.chat-page-action {
    width: 36px;
    height: 36px;
    border: 0;
    border-radius: 50%;
    background: transparent;
    color: #7f7f7f;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    cursor: pointer;
    padding: 0;
    margin: 0;
    flex: 0 0 36px;
    transition: background-color 0.2s ease, color 0.2s ease;
}

.chat-page-action:hover {
    color: #4d4d4d;
    background: #f5f5f5;
}

.chat-page-input {
    flex: 1 1 auto;
    border: 0;
    box-shadow: none !important;
    background: transparent;
    color: #3d3d3d;
    border-radius: 0;
    font-size: 18px;
    padding: 0 4px;
    min-width: 0;
}

.chat-page-input::placeholder {
    color: #9a9a9a;
}

.chat-page-send {
    width: 76px;
    height: 76px;
    border: 0;
    border-radius: 50%;
    background: linear-gradient(180deg, #20b45d 0%, #13a94f 100%);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 34px;
    box-shadow: 0 18px 28px rgba(23, 167, 81, 0.28);
}

.chat-page-send:hover {
    color: #fff;
    background: linear-gradient(180deg, #1dad58 0%, #0f9445 100%);
}

.chat-page-camera {
    position: relative;
}

.chat-page-leading-action {
    background: #f3f3f3;
    color: #8a8a8a;
}

.chat-page-leading-action:hover {
    background: #ececec;
}

.chat-page-send-icon {
    background: #f3f3f3;
    color: #6f6f6f;
}

.chat-page-send-icon:hover {
    background: #ececec;
}

.chat-page-camera input[type="file"] {
    position: absolute;
    inset: 0;
    opacity: 0;
    cursor: pointer;
}

@media (max-width: 767.98px) {
    body {
        padding-bottom: 0 !important;
    }

    .astroway-breadcrumb {
        display: none !important;
    }

    .chat-page-shell {
        min-height: 100vh;
        background: #f8f2ea;
    }

    .chat-page-shell .p-0 {
        max-width: 100%;
    }

    .chat-page-title {
        display: none;
    }

    .chat-page-card {
        border: 0;
        border-radius: 0;
        box-shadow: none;
        background: #f8f2ea;
        min-height: 100vh;
    }

    .chat-page-header {
        padding: 14px 16px !important;
        top:75px;
    }

    .chat-page-header .d-flex {
        align-items: center !important;
        gap: 10px;
    }

    .chat-page-contact strong {
        font-size: 14px;
    }

    .chat-page-contact-meta {
        font-size: 10px;
    }

    .chat-page-timer {
        font-size: 10px;
    }

    .chat-page-end-btn {
        margin-top: 4px;
        padding: 5px 12px;
    }

    .chat-page-stage {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        padding-top: 88px;
    }

    .chat-messages {
        margin-top:0;
        flex: 1 1 auto;
        min-height: 0;
        /* height: auto !important; */
        max-height: 36rem !important;
        padding: 24px 14px 140px !important;
        background-color: #f8f2ea !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220'%3E%3Cg fill='none' stroke='%23e7dccd' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round' opacity='0.7'%3E%3Ccircle cx='32' cy='30' r='12'/%3E%3Cpath d='M70 28c10-10 28-10 38 0s10 28 0 38-28 10-38 0-10-28 0-38Z'/%3E%3Cpath d='M132 34h34m-17-17v34'/%3E%3Cpath d='M177 28c10 0 18 8 18 18s-8 18-18 18-18-8-18-18 8-18 18-18Z'/%3E%3Cpath d='M34 88h30l-8 14 8 14H34l8-14Z'/%3E%3Cpath d='M90 92c12 0 22 10 22 22s-10 22-22 22-22-10-22-22 10-22 22-22Z'/%3E%3Cpath d='M150 90c16 0 29 13 29 29s-13 29-29 29-29-13-29-29 13-29 29-29Z'/%3E%3Cpath d='M140 118h20M150 108v20'/%3E%3Cpath d='M34 166c18-18 48-18 66 0'/%3E%3Cpath d='M30 194h42'/%3E%3Cpath d='M124 172c0-12 10-22 22-22s22 10 22 22'/%3E%3Cpath d='M120 196h50'/%3E%3Cpath d='M186 166l10 10-10 10-10-10Z'/%3E%3C/g%3E%3C/svg%3E");
        background-size: 220px 220px;
        background-repeat: repeat;
    }

    .message-user-left-text,
    .message-user-right-text {
        font-size: 12px;
        line-height: 1.3;
        padding: 9px 13px;
    }

    .chat-message-center .rounded-pill {
        font-size: 11px;
    }

    .chat-page-composer-wrap {
        padding: 12px 12px calc(12px + env(safe-area-inset-bottom));
    }

    .chat-page-input-shell {
        min-height: 54px;
        padding: 7px 12px;
        gap: 8px;
        border-radius: 999px;
    }

    .chat-page-action {
        width: 34px;
        height: 34px;
        font-size: 17px;
    }

    .chat-page-input {
        font-size: 17px;
    }

    .chat-page-send {
        width: 68px;
        height: 68px;
        font-size: 30px;
        flex: 0 0 68px;
    }

    .message-user-left-img strong,
    .message-user-right-img strong,
    .message-user-left-img small,
    .message-user-right-img small {
        display: none;
    }

    .message-user-left-text,
.message-user-right-text {
        max-width: min(82vw, 320px);
    }
}

.chat-waiting-overlay {
    position: fixed;
    inset: 0;
    background: rgba(12, 20, 24, 0.78);
    z-index: 2000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
}

.chat-waiting-card {
    width: min(420px, 100%);
    background: #fff;
    border-radius: 18px;
    padding: 32px 24px;
    text-align: center;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.18);
}

.chat-waiting-card .spinner-border {
    width: 3rem;
    height: 3rem;
    color: #207678;
}

.chat-waiting-card h3 {
    margin: 18px 0 10px;
    font-size: 24px;
    font-weight: 700;
}

.chat-waiting-card p {
    margin: 0;
    color: #5b666b;
    font-size: 15px;
}

</style>

@section('content')
    @if (authcheck())
        @php
            $userId = authcheck()['id'];
            $astrologerId = request()->query('astrologerId');
            $chatId = request()->query('chatId');
            $firebaseChatId = $chatrequest->chatId ?: ('chat_session_' . $chatId);
            $latestIntakeForm = DB::table('intakeform')->where('userId', $userId)->latest('id')->first();
            $automatedIntakePayload = [
                'astrologerName' => $getAstrologer['recordList'][0]['name'] ?? 'Astrologer',
                'name' => $latestIntakeForm->name ?? authcheck()['name'] ?? '',
                'gender' => $latestIntakeForm->gender ?? authcheck()['gender'] ?? '',
                'birthDate' => $latestIntakeForm->birthDate ?? authcheck()['birthDate'] ?? '',
                'birthTime' => $latestIntakeForm->birthTime ?? authcheck()['birthTime'] ?? '',
                'birthPlace' => $latestIntakeForm->birthPlace ?? authcheck()['birthPlace'] ?? '',
                'maritalStatus' => $latestIntakeForm->maritalStatus ?? '',
                'topicOfConcern' => $latestIntakeForm->topicOfConcern ?? '',
            ];
            $defaultChatProfileImage = asset('frontend/astrowaycdn/dashaspeaks/web/content/images/user-img-new.png');
            $rawAstroProfileImage = $getAstrologer['recordList'][0]['profileImage'] ?? '';
            $astroProfileImage = !empty($rawAstroProfileImage)
                ? full_asset_path($rawAstroProfileImage, $defaultChatProfileImage)
                : $defaultChatProfileImage;
            $astroProfileImageFallback = !empty($rawAstroProfileImage) && !\Illuminate\Support\Str::startsWith($rawAstroProfileImage, ['http://', 'https://'])
                ? asset(ltrim($rawAstroProfileImage, '/'))
                : $defaultChatProfileImage;
            $astroProfileImageS3 = !empty($rawAstroProfileImage) && !\Illuminate\Support\Str::startsWith($rawAstroProfileImage, ['http://', 'https://']) && config('filesystems.disks.s3.url')
                ? rtrim(config('filesystems.disks.s3.url'), '/') . '/' . ltrim($rawAstroProfileImage, '/')
                : $astroProfileImage;
            $rawUserProfileImage = authcheck()['profile'] ?? '';
            $userProfileImage = !empty($rawUserProfileImage)
                ? (\Illuminate\Support\Str::startsWith($rawUserProfileImage, ['http://', 'https://'])
                    ? $rawUserProfileImage
                    : asset(ltrim($rawUserProfileImage, '/')))
                : $defaultChatProfileImage;

            $astrologerUserId = DB::table('astrologers')
            ->where('id', $astrologerId)
            ->value('userId');

            $keywords = DB::table('block-keywords')->get(['type','pattern']);


        @endphp
    @endif


            {{-- Intake Form  chat --}}
            <div class="modal fade  mt-2 mt-md-5 " id="intake" tabindex="-1" role="dialog"
            aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
    
                        <h4 class="modal-title font-weight-bold">
                            Intake Form
                        </h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body pt-0 pb-0">
                        <div class="bg-white body">
                            <div class="row ">
    
                                <div class="col-lg-12 col-12 ">
                                    <div class="mb-3 ">
    
                                        <form class="px-3 font-14" method="post" id="intakeForm">
    
    
                                                  <input type="hidden" name="astrologerId" value="{{ $astrologerId }}">
                                                   @if (authcheck())
                                                  <input type="hidden" name="userId" value="{{ authcheck()['id'] }}">
                                                  @endif
                                                        <div class="col-12 py-3">
                                                            <div class="form-group mb-0">
                                                                <label>Select Time You want to chat<span
                                                                        class="color-red">*</span></label><br>
                                                                <div class="btn-group-toggle" data-toggle="buttons">
                                                                     <label class="btn btn-info btn-sm">
                                                                        <input type="radio" name="chat_duration"
                                                                            id="chat_duration300" value="180"> 3 mins
                                                                    </label>
                                                                    <label class="btn btn-info btn-sm">
                                                                        <input type="radio" name="chat_duration"
                                                                            id="chat_duration300" value="300"> 5 mins
                                                                    </label>
                                                                    <label class="btn btn-info btn-sm">
                                                                        <input type="radio" name="chat_duration"
                                                                            id="chat_duration600" value="600"> 10 mins
                                                                    </label>
                                                                    <label class="btn btn-info btn-sm">
                                                                        <input type="radio" name="chat_duration"
                                                                            id="chat_duration900" value="900"> 15 mins
                                                                    </label>
                                                                    <label class="btn btn-info btn-sm">
                                                                        <input type="radio" name="chat_duration"
                                                                            id="chat_duration1200" value="1200"> 20 mins
                                                                    </label>
                                                                    <label class="btn btn-info btn-sm">
                                                                        <input type="radio" name="chat_duration"
                                                                            id="chat_duration1500" value="1500"> 25 mins
                                                                    </label>
                                                                    <label class="btn btn-info btn-sm mt-2">
                                                                        <input type="radio" name="chat_duration"
                                                                            id="chat_duration1800" value="1800"> 30 mins
                                                                    </label>
                                                                     <label class="btn btn-info btn-sm mt-2">
                                                                        <input type="radio" name="chat_duration"
                                                                            id="chat_duration3600" value="3600"> 1 hour
                                                                    </label>
                                                                       <label class="btn btn-info btn-sm mt-2" >
                                                                        <input type="radio" name="chat_duration"
                                                                            id="chat_duration7200" value="7200"> 2 hour
                                                                    </label>
                                                                 
                                                                </div>
                                                            </div>
                                                        </div>
                                                    
                                            </div>
    
                                            <div class="col-12 col-md-12 py-3">
                                                <div class="row">
    
                                                    <div class="col-12 pt-md-3 text-center mt-2">
                                                        <button class="font-weight-bold ml-0 w-100 btn btn-chat"
                                                            id="loaderintakeBtn" type="button" style="display:none;"
                                                            disabled>
                                                            <span class="spinner-border spinner-border-sm" role="status"
                                                                aria-hidden="true"></span> Loading...
                                                        </button>
                                                        <button type="submit"
                                                            class="btn btn-block btn-chat px-4 px-md-5 mb-2"
                                                            id="intakeBtn" style="transition: background-color 0.3s;" onmouseover="this.style.backgroundColor='#ffd700e0';"onmouseout="this.style.backgroundColor='';" >Continue Chat</button>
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

    <div class="pt-1 pb-1 bg-red d-none d-md-block astroway-breadcrumb">
        <div class="container">
            <div class="row afterLoginDisplay">
                <div class="col-md-12 d-flex align-items-center">

                    <span style="text-transform: capitalize; ">


                        <span class="text-white breadcrumbs">
                            <a href="{{ route('front.home') }}" style="color:white;text-decoration:none">
                                <i class="fa fa-home font-18"></i>
                            </a>
                            <i class="fa fa-chevron-right"></i> <span
                                class="breadcrumbtext">Chat</span>

                        </span>

                    </span>

                </div>
            </div>
        </div>
    </div>

    @if (!empty($isWaitingForAcceptance))
        <div class="chat-waiting-overlay" id="chatWaitingOverlay">
            <div class="chat-waiting-card">
                <div class="spinner-border" role="status" aria-hidden="true"></div>
                <h3>Wait for astrologer to accept</h3>
                <p>Your chat will start automatically as soon as the astrologer accepts your request.</p>
                <div class="mt-4">
                    <button class="btn btn-danger" id="cancelChatReqBtn">Cancel Request</button>
                </div>
            </div>
        </div>
    @endif

    <main class="content chat-page-shell">
        <div class=" p-0">

            <div class="chat-page-card">
                <div class="row g-0">

                    <div class="col-12 col-lg-12 col-xl-12">

                        <div class="chat-page-header">
                            <div class="d-flex align-items-center py-1">
                                <div class="position-relative">
                                    @if($getAstrologer['recordList'][0]['profileImage'])
                                    <img width="40" height="40" class="rounded-circle mr-1" src="{{ Str::startsWith($getAstrologer['recordList'][0]['profileImage'], ['http://','https://']) ? $getAstrologer['recordList'][0]['profileImage'] : $getAstrologer['recordList'][0]['profileImage'] }}" onerror="this.onerror=null;this.src='/build/assets/images/person.png';" alt="Astro Image" />
                                    @else
                                    <img src="{{ asset('frontend/astrowaycdn/dashaspeaks/web/content/images/user-img-new.png') }}"
                                        class="rounded-circle mr-1" alt="Sharon Lessman" width="40" height="40">
                                    @endif
                                </div>
                                <div class="flex-grow-1 pl-3 chat-page-contact">
                                    <strong>{{ $getAstrologer['recordList'][0]['name'] }}</strong>
                                    <div class="chat-page-contact-meta">Consultation in progress</div>
                                </div>
                                <!-- <a 
                                data-toggle="modal" 
                                data-target="#intake" 
                                class="btn btn-report mr-3 mb-2 add-topup-btnn" 
                                id="addTopupLink">
                                Add Topup
                              </a> -->
                                <div id="timerContainer" class="chat-page-timer">
                                    <div class="small">Remaining : <span id="remainingTime"
                                            class="text-white">{{ $chatrequest->chat_duration }} seconds &nbsp;</span><span>
                                            <form id="endChatForm" class="d-inline-block">
                                                <input type="hidden" name="chatId" value="{{ $chatId }}">
                                                <input type="hidden" name="totalMin" id="totalMin" value="">
                                                <button class="btn chat-page-end-btn" id="endChat">End</button>
                                            </form>

                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="position-relative chat-page-stage">
                            <div class="chat-messages p-4">
                            </div>

                            <div class="flex-grow-0 chat-page-composer-wrap">
                                <div class="input-group chat-page-composer">
                                    <div class="chat-page-input-shell">
                                        <button type="button" class="chat-page-action chat-page-leading-action" data-toggle="modal" data-target="#intake" aria-label="Top up">
                                            <i class="fa-solid fa-indian-rupee-sign"></i>
                                        </button>
                                        <input type="file" id="fileInput" class="d-none">
                                        <input type="text" id="fileDisplay" class="form-control chat-page-input" placeholder="Message">
                                        <label for="fileInput" class="chat-page-action attachment-icon mb-0" aria-label="Attach file">
                                            <i class="fas fa-paperclip"></i>
                                        </label>
                                        <button type="button" class="chat-page-action chat-page-camera chat-page-send-icon mb-0" id="sendButton" aria-label="Send message">
                                            <i class="fa-brands fa-telegram"></i>
                                        </button>
                                    </div>
                                    
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
    </main>

    <!-- Confirmation Modal -->
<div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Confirmation</h5>
                <button type="button" class="close" id="closeModal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to leave? Your chat will be ended.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="cancelLeave">No</button>
                <button type="button" class="btn btn-danger" id="confirmLeave">Yes</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="insufficientTopUpModal" tabindex="-1" aria-labelledby="insufficientTopUpModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content">
    
      <div class="modal-header">
        <h5 class="modal-title text-danger" id="insufficientTopUpModalLabel">Update Top Up</h5>
         <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      
      <div class="modal-body text-center">
        <p>Your current session will be expire soon. Please Top Up Now.</p>
      </div>
      
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button
          type="button"
          class="btn btn-warning text-white"
          data-dismiss="modal"
          data-toggle="modal"
          data-target="#intake"
          style="transition: background-color 0.3s;"
          onmouseover="this.style.backgroundColor='#ffd700e0';"
          onmouseout="this.style.backgroundColor='';"
        >
          Top Up Now
        </button>      
        </div>
      
    </div>
  </div>
</div>


@endsection


@section('scripts')
    <script>
        const isWaitingForAcceptance = @json(!empty($isWaitingForAcceptance));
        const pendingChatId = '{{ $chatId }}';
        const pendingAstrologerId = '{{ $astrologerId }}';
        const firebaseChatThreadId = '{{ $firebaseChatId }}';
        const automatedIntakePayload = @json($automatedIntakePayload);

        document.getElementById('fileInput').addEventListener('change', function() {
            const fileInput = this;
            const fileName = fileInput.files[0] ? fileInput.files[0].name : 'No file chosen';
            document.getElementById('fileDisplay').value = fileName;
        });

        var userId = "{{ $userId }}";
        var astrologerId = "{{ $astrologerId }}";
        var astrologerUserId = "{{$astrologerUserId}}";

        var patterns = {!! json_encode($keywords) !!};
        console.log("Raw Keywords:", patterns);  // Check the raw data in the console

        // Function to decode and parse patterns
        function decodeAndParsePatterns(patterns) {
            // Ensure that the patterns is an array of objects and process accordingly
            try {
                patterns.forEach(item => {
                    if (item.type === 'offensive-word' && item.pattern) {
                        try {
                            // If the pattern is a stringified array, parse it into an actual array
                            item.pattern = JSON.parse(item.pattern);
                             console.error('item.pattern:', item.pattern);
                        } catch (e) {
                            console.error('Error parsing offensive word pattern:', e);
                            item.pattern = []; // Set it to an empty array if parsing fails
                        }
                    }
                });

                return patterns;
            } catch (error) {
                console.error("Error in decodeAndParsePatterns:", error);
                return []; // Return an empty array if an error occurs
            }
        }

        // Decode and parse the patterns
        const parsedPatterns = decodeAndParsePatterns(patterns);
        console.log("Parsed Patterns:", parsedPatterns);  // Check the final parsed patterns

        let sensitiveWordsCount = 0;
        var defaulter = 0;

        // Function to mask sensitive words
        function maskSensitiveWord(word, type) {
            if (type === 'email') {
                const parts = word.split('@');
                const localPart = parts[0];
                const domainPart = parts[1];

                const maskedLocalPart = localPart.length > 2
                ? localPart.charAt(0) + '*'.repeat(localPart.length - 2) + localPart.slice(-1)
                : localPart; // If it's too short, don't mask
                return maskedLocalPart + '@' + domainPart;
            }

            if (type === 'phone') {
                return word.length > 2
                ? word.charAt(0) + '*'.repeat(word.length - 2) + word.charAt(word.length - 1)
                : word; // If it's too short, don't mask
            }

            if (type === 'url') {
                // Mask URL (e.g., https://www.******.com)
                const urlParts = word.split('://');
                return urlParts[0] + '://*****.com';
            }

            if (type === 'offensive-word') {
                // Mask offensive words
                const firstChar = word.charAt(0);
                const lastChar = word.charAt(word.length - 1);
                const masked = firstChar + '*'.repeat(word.length - 2) + lastChar;
                return masked;
            }

            return word; // Return word unchanged if no pattern matches
        }

        // Function to process the message and mask sensitive words
        function processMessage(message) {
            let maskedMessage = message;
            sensitiveWordsCount = 0; // Reset the count at the start of each message processing

            // Check and mask all sensitive words based on patterns
            parsedPatterns.forEach((pattern) => {
                // Handle 'phone' and 'email' types when pattern is "true"
                if (pattern.pattern === 'true') {
                    // Phone regex pattern
                    if (pattern.type === 'phone') {
                        const phoneRegex = /\b(\+91|91)?\d{10}\b/g;
                        const matches = message.match(phoneRegex);
                        if (matches) {
                            defaulter = 1;
                            sensitiveWordsCount += matches.length;
                            matches.forEach((match) => {
                                const maskedWord = maskSensitiveWord(match, 'phone');
                                maskedMessage = maskedMessage.replace(match, maskedWord);
                            });
                        }
                    }

                    // Email regex pattern
                    if (pattern.type === 'email') {
                        const emailRegex = /\b[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}\b/g;
                        const matches = message.match(emailRegex);
                        if (matches) {
                            defaulter = 1;
                            sensitiveWordsCount += matches.length;
                            matches.forEach((match) => {
                                const maskedWord = maskSensitiveWord(match, 'email');
                                maskedMessage = maskedMessage.replace(match, maskedWord);
                            });
                        }
                    }
                }

                // Offensive word pattern, if it is an array
                if (pattern.type === 'offensive-word' && Array.isArray(pattern.pattern)) {
                    const offensiveWordsRegex = new RegExp(`\\b(${pattern.pattern.join('|')})\\b`, 'gi');
                    const matches = message.match(offensiveWordsRegex);
                    if (matches) {
                        defaulter = 1;
                        sensitiveWordsCount += matches.length;
                        matches.forEach((match) => {
                            const maskedWord = maskSensitiveWord(match, 'offensive-word');
                            maskedMessage = maskedMessage.replace(match, maskedWord);
                        });
                    }
                }
            });

            return maskedMessage;
        }

// ----------------------------------------end-defaulter---------------------------



        const firestore = firebase.firestore();

        // Function to send a message
        function sendMessage(senderId, receiverId, message, isEndMessage, attachementPath) {
            const writeMessage = () => {
                const chatRef = firestore.collection('chats').doc(firebaseChatThreadId).collection('userschat').doc(
                    receiverId).collection('messages');
                const timestamp = new Date();
                const messageId = chatRef.doc().id;

                return chatRef.doc(messageId).set({
                        id: null,
                        createdAt: timestamp,
                        invitationAcceptDecline: null,
                        isDelete: false,
                        isEndMessage: isEndMessage,
                        isRead: false,
                        messageId: messageId,
                        reqAcceptDecline: null,
                        status: null,
                        updatedAt: timestamp,
                        url: null,
                        userId1: senderId,
                        userId2: receiverId,
                        message: message,
                        attachementPath: attachementPath,
                    })
                    .catch((error) => {
                        console.error("Error sending message: ", error);
                    });
            };

            if (window.firebaseReadyPromise) {
                window.firebaseReadyPromise.then(writeMessage);
            } else {
                writeMessage();
            }
        }

        function buildAutomatedIntakeMessage() {
            const details = [
                `Hi ${automatedIntakePayload.astrologerName}`,
                `Below are my details:`,
                ``,
                `Name: ${automatedIntakePayload.name || '-'}`,
                `Gender: ${automatedIntakePayload.gender || '-'}`,
                `DOB: ${automatedIntakePayload.birthDate || '-'}`,
                `TOB: ${automatedIntakePayload.birthTime || '-'}`,
                `POB: ${automatedIntakePayload.birthPlace || '-'}`,
                `Marital status: ${automatedIntakePayload.maritalStatus || '-'}`,
                `TOPIC: ${automatedIntakePayload.topicOfConcern || '-'}`,
                ``,
                `This is an automated message to confirm that chat has started.`
            ];

            return details.join('\n');
        }

        function maybeSendAutomatedIntakeMessage() {
            if (isWaitingForAcceptance) {
                return;
            }

            const sessionKey = `chat-intake-sent-${pendingChatId}`;
            if (localStorage.getItem(sessionKey) === '1') {
                return;
            }

            const sendIfNeeded = () => {
                const chatRef = firestore.collection('chats').doc(firebaseChatThreadId)
                    .collection('userschat').doc(astrologerId).collection('messages');

                chatRef.limit(1).get().then((snapshot) => {
                    if (!snapshot.empty) {
                        localStorage.setItem(sessionKey, '1');
                        return;
                    }

                    localStorage.setItem(sessionKey, '1');
                    sendMessage(userId, astrologerId, buildAutomatedIntakeMessage(), false, '');
                }).catch((error) => {
                    console.error('Unable to send automated intake message:', error);
                });
            };

            if (window.firebaseReadyPromise) {
                window.firebaseReadyPromise.then(sendIfNeeded);
            } else {
                sendIfNeeded();
            }
        }


        $(document).on('keydown', '#fileDisplay', function(event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    $('#sendButton').click();
                }
        });

        $(document).ready(function() {
            $(document).on('click', '#sendButton', function() {
                // ---------------------store-defaulter-message------------------------------------------------
                const originalMessage = $('#fileDisplay').val();  // Get the original message
                const processedMessage = processMessage(originalMessage);  // Process to mask sensitive words
                $('#fileDisplay').val(processedMessage);

                if(defaulter == 1){
                    $.ajax({
                        url: '/store-defaulter-message',  // Replace with your actual backend URL
                        type: 'POST',
                        data: {
                            message: originalMessage,
                            userId: userId,
                            type: 'user',
                            sender_type: 'user',
                            sender_id: userId,
                            receiver_type: 'astrologer',
                            receiver_id: astrologerUserId,
                            _token: '{{ csrf_token() }}'  // CSRF token for Laravel (or your backend framework)
                        },
                        success: function(response) {
                            defaulter = 0;
                            toastr.warning(response.message);

                        },
                        error: function(xhr, status, error) {
                            alert('Error sending message: ' + error);
                        }
                    });

                }else{
                    defaulter = 0;

                }
            // --------------------end-defaulter-message-store----------------------------------------------

                const messageInput = $(this).closest('.input-group').find('.form-control');
                // console.log('Input field value:', messageInput.val());

                const message = messageInput.val().trim();
                // console.log('Trimmed message:', message);

                const fileInput = $(this).closest('.input-group').find('#fileInput')[0];
                const file = fileInput.files[0]; // Get the selected file

                if (message !== '' || file) { // Check if message or file is not empty
                    console.log('Message or file is not empty');

                    // Check if file is present, if so, upload it to Firebase Storage
                    if (file) {
                        const storageRef = firebase.storage().ref();
                        const fileName = `${astrologerId}_${userId}/${file.name}`;
                        const fileRef = storageRef.child(fileName);

                        fileRef.put(file).then((snapshot) => {
                            console.log('File uploaded successfully');
                            snapshot.ref.getDownloadURL().then((downloadURL) => {
                                // console.log('File download URL:', downloadURL);
                                // Send the message as null when a file is attached
                                sendMessage(userId, astrologerId, null, false,
                                    downloadURL); // Pass download URL to sendMessage
                                messageInput.val('');
                                fileInput.value = ''; // Clear file input after sending
                            });
                        }).catch((error) => {
                            console.error('Error uploading file:', error);
                        });

                    } else {
                        // If no file, simply send the message
                        sendMessage(userId, astrologerId, message, false,
                            ''); // Pass empty string as attachment path
                        messageInput.val('');
                    }
                } else {
                    toastr.error('Message and file are empty');
                }
            });
        });


        let chatOpenedTime = Date.now();

        function fetchAndRenderMessages(receiverId, senderId) {
            const attachMessageListener = () => {
                const senderChatRef = firestore.collection('chats').doc(firebaseChatThreadId).collection('userschat')
                    .doc(receiverId).collection('messages');

                senderChatRef.orderBy('createdAt', 'asc').onSnapshot(snapshot => {
                    snapshot.docChanges().forEach(change => {
                        const message = change.doc.data();
                        if (change.type === 'added') {
                            
                            renderMessage(message, receiverId);
                            scrollToBottom();

                            if (message.createdAt && message.createdAt.toMillis() > chatOpenedTime) {
                                if (message.isEndMessage) {
                                    clearInterval(timerInterval);
                                    endChat(); 
                                }
                            }
                        }
                    
                    });
                }, error => {
                    console.error("Firebase message listener error:", error);
                });
            };

            if (window.firebaseReadyPromise) {
                window.firebaseReadyPromise.then(attachMessageListener);
            } else {
                attachMessageListener();
            }
        }

        function scrollToBottom() {
            const chatMessagesContainer = document.querySelector('.chat-messages');
            chatMessagesContainer.scrollTop = chatMessagesContainer.scrollHeight;
        }



        function renderMessage(message, receiverId) {
            const chatMessagesContainer = document.querySelector('.chat-messages');
            const isScrolledToBottom = chatMessagesContainer.scrollHeight - chatMessagesContainer.clientHeight <=
                chatMessagesContainer.scrollTop + 1;

            const messageElement = document.createElement('div');
            messageElement.classList.add('chat-message');

            const timestamp = message.createdAt.toDate();
            const formattedTime = timestamp.toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit'
            });



            var newupdateTime = new Date("{{ $chatrequest->updated_at }}").toLocaleString('en-US', {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
            });
            var newtimestamp = timestamp.toLocaleString('en-US', {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
            });
            var astroprofile = @json($astroProfileImage);
            var userprofile = @json($userProfileImage);

            if (message.isEndMessage == true) {
    messageElement.innerHTML = `
        <div class="chat-message chat-message-center d-flex m-3" style="justify-content: center;">
            <div class="color-red bg-pink rounded-pill border py-1 px-3 mr-3 mb-2 text-center" style="width: 60%;">
                ${convertToLink(message.message)}
            </div>
        </div>`;
            } else if (message.userId1 === receiverId) {
                // Message sent by the receiver, render on the left side
                messageElement.classList.add('chat-message-left');
                messageElement.innerHTML = `
                    <div  class="message-user-left-img">
                        <strong>{{ $getAstrologer['recordList'][0]['name'] }}</strong>
                            <small>${formattedTime}</small>
                    </div>
                    <div class="message-user-left-text">
                        ${message.attachementPath ? renderAttachment(message.attachementPath) : `<strong>${convertToLink(message.message)}</strong>`}
                    </div>`;
            } else {
                // Message sent by the sender, render on the right side
                messageElement.classList.add('chat-message-right');
                messageElement.innerHTML = `
                    <div class="message-user-right-img ">
                        <strong>You</strong>
                          <small>${formattedTime}</small>
                        
                    </div>
                    <div class="message-user-right-text">
                        ${message.attachementPath ? renderAttachment(message.attachementPath) : `<strong>${convertToLink(message.message)}</strong>`}
                    </div>`;
            }
            if (message.isEndMessage == true && (newtimestamp >= newupdateTime)) {
                clearInterval(timerInterval);
                // endChat();
                // window.location.href = "{{ route('front.home') }}"; // Reload the page
            }


            chatMessagesContainer.appendChild(messageElement);

            if (isScrolledToBottom) {
                chatMessagesContainer.scrollTop = chatMessagesContainer.scrollHeight;
            }
        }


         function convertToLink(message) {
            const urlPattern = /(https?:\/\/[^\s]+)/g;
            return message.replace(urlPattern, '<a href="$1" target="_blank">$1</a>');
        }


        function renderAttachment(attachementPath) {
            if (!attachementPath) return ''; // No attachment provided

            // Remove query parameters from the URL
            const filePathWithoutParams = attachementPath.split('?')[0];

            // Extract the file extension
            const fileExtension = filePathWithoutParams.split('.').pop().toLowerCase();

            // List of image file extensions
            const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];

            // If the file is an image, render it as an image
            if (imageExtensions.includes(fileExtension)) {
                return `<img src="${attachementPath}" style="max-height:250px;" alt="Attachment" class="img-fluid">`;
            }

            // Define icons for different file types
            const fileIcons = {
                pdf: 'fa-file-pdf',
                xlsx: 'fa-file-excel',
                xls: 'fa-file-excel',
                docx: 'fa-file-word',
                doc: 'fa-file-word',
                txt: 'fa-file-alt',
                csv: 'fa-file-csv',
                zip: 'fa-file-archive',
                // Add more file types as needed
            };

            // Default icon for unknown file types
            const defaultIcon = 'fa-file';

            // Get the appropriate icon for the file type
            const fileIcon = fileIcons[fileExtension] || defaultIcon;

            // Render the file attachment with an icon and download link
            return `
                <div class="file-attachment" style="cursor: pointer;" onclick="downloadFile('${attachementPath}')">
                    <i class="fas ${fileIcon}"></i>
                    <p class="mt-2">Attachment</p>
                </div>`;
        }
        // Function to check if a URL points to an image
        function isImage(url) {
            return /\.(jpeg|jpg|gif|png)$/i.test(url);
        }


        document.addEventListener('DOMContentLoaded', function() {
            if (isWaitingForAcceptance) {
                return;
            }
            fetchAndRenderMessages(astrologerId, userId);
            maybeSendAutomatedIntakeMessage();
        });


        function downloadFile(url) {
            window.open(url, '_blank');

        }
    </script>


    <script>
        let timerInterval;
    $(document).ready(function() {
        if (isWaitingForAcceptance) {
            return;
        }
        let updateTime = new Date("{{ $chatrequest->updated_at }}").getTime();
        let chatDuration = {{ $chatrequest->chat_duration }};
        let serverTime = remainingTime = '';
        // Fetch server time and then start the timer
        $.get("{{ route('front.getDateTime') }}", function(response) {
            // Assuming the response contains the server time in 'Y-m-d H:i:s' format
            serverTime = new Date(response).getTime();

            // Calculate elapsed time and remaining time
            let elapsedTime = Math.floor((serverTime - updateTime) / 1000);
            remainingTime = chatDuration - elapsedTime;

            // Ensure remainingTime is not negative
            if (remainingTime < 0) {
                remainingTime = 0;
            }

            startTimer();

        }).fail(function() {
            console.error("Error fetching server time");
        });


        // Update the timer UI
        function updateTimer() {
            if(chatEnded)
                return false;

            let minutes = Math.floor(remainingTime / 60);
            let seconds = remainingTime % 60;
            let formattedTime = (minutes < 10 ? '0' : '') + minutes + ':' + (seconds < 10 ? '0' : '') + seconds;
            document.getElementById('remainingTime').innerHTML = formattedTime + '&nbsp;&nbsp;&nbsp;';

        }

        function startTimer(){
            setupFirebaseListener();
            setInterval(function() {
                if(chatEnded)
                    return false;

                remainingTime--; // Decrement remaining time

                if (remainingTime <= 0) {
                    remainingTime = 0; // Prevent negative time
                    clearInterval(timerInterval);
                    endChat(); // Call endChat if time is up
                }

                // Update the timer UI
                updateTimer();

                  if(remainingTime == 90){
                   $('#insufficientTopUpModal').modal('show');
                }
                if(remainingTime == 30){
                   $('#insufficientTopUpModal').modal('show');
                }

                // fetchCurrentChatDuration();

                 let totalSeconds = chatDuration - remainingTime;
                $("#endChat").prop("disabled", totalSeconds < 60);

             }, 1000);

        }

        function setupFirebaseListener() {
            const chatId = '{{ $chatId }}'; // Your Laravel chat ID
            const db = firebase.firestore();
            
            const attachDurationListener = () => {
                db.collection('updatechat').doc(chatId)
                    .onSnapshot((doc) => {
                        if (doc.exists) {
                            const firebaseData = doc.data();
                            const newDuration = firebaseData.duration;
                            const previousDuration = chatDuration;

                            chatDuration = newDuration;

                            if (chatDuration > previousDuration) {
                                const additionalTime = chatDuration - previousDuration;
                                remainingTime += additionalTime;
                                console.log("Added additional time from Firebase:", additionalTime);
                                
                                updateTimer();
                            }
                        }
                    }, (error) => {
                        console.error("Firebase listener error:", error);
                    });
            };

            if (window.firebaseReadyPromise) {
                window.firebaseReadyPromise.then(attachDurationListener);
            } else {
                attachDurationListener();
            }
        }

    });


        // Function to end chat
        let chatEnded = false;

        function endChat() {
            if (chatEnded) {
                return;
            }
            chatEnded = true;

            @php
                use Symfony\Component\HttpFoundation\Session\Session;
                $session = new Session();
                $token = $session->get('token');
            @endphp

            var formData = $('#endChatForm').serialize();

            $.ajax({
                url: "{{ route('api.endChatRequest', ['token' => $token]) }}",
                type: 'POST',
                data: formData,
                success: function(response) {
                    toastr.success('Chat Ended Successfully');
                    sendMessage(userId, astrologerId, "{{ authcheck()['name'] }} -> Chat Ended", true, null);
                    window.location.href = "{{ route('front.home') }}";
                },
                error: function(xhr, status, error) {
                    toastr.error(xhr.responseText);
                }
            });
        }

        $(document).ready(function() {
            if (isWaitingForAcceptance) {
                return;
            }

            $('#endChat').click(function(e) {
                e.preventDefault();
                endChat();
            });
        });



        $(window).on('beforeunload', function () {
            if (isWaitingForAcceptance) {
                return;
            }

            if (!chatEnded) {
                sendMessage(userId, astrologerId, "{{ authcheck()['name'] }} -> Chat Ended", true, null);
                endChat();
            }
        });


        $(document).ready(function () {
        if (isWaitingForAcceptance) {
            return;
        }

        $('#intakeBtn').click(function (e) {
            e.preventDefault();
    
            // Show loader and hide button
            $('#intakeBtn').hide();
            $('#loaderintakeBtn').show();
    
            setTimeout(function () {
                $('#intakeBtn').show();
                $('#loaderintakeBtn').hide();
            }, 3000);
    
            // Variables from PHP
            var astrocharge = {{ (float) $getAstrologer['recordList'][0]['charge'] }};
            var wallet_amount = {{ authcheck() ? $walletAmount : 0 }};
            var chatId = "{{ $chatId }}";
            var token = "{{ session('token') }}";
            var astrologerId = "{{ $getAstrologer['recordList'][0]['id'] }}";
            var userId = {{ authcheck() ? authcheck()['id'] : 'null' }};
    
            // AJAX to get current chat duration
            $.ajax({
                url: "{{ route('api.getcurrentDuration', ['chatId' => $chatId]) }}",
                type: 'POST',
                success: function (response) {
                    if (response.chatDuration) {
                        // Calculate the remaining wallet amount
                        let chatDurationMinutes = response.chatDuration / 60;
                        let remainingWalletAmount = wallet_amount - (chatDurationMinutes * astrocharge);
                        remainingWalletAmount = remainingWalletAmount.toFixed(2);
    
                        // Form data
                        var formData = $('#intakeForm').serialize();
                        var urlParams = new URLSearchParams(formData);
                        var chat_duration = parseInt(urlParams.get('chat_duration'));
                        var chat_duration_minutes = Math.ceil(chat_duration / 60);
                        var total_charge = astrocharge * chat_duration_minutes;
                        
                        console.log(remainingWalletAmount);
    
                        if (total_charge <= remainingWalletAmount) {
                            // Continue chat
                            $.ajax({
                                url: "{{ route('api.updatechatMinute') }}",
                                type: 'POST',
                                data: {
                                    chat_duration: chat_duration,
                                    chatId: chatId,
                                },
                                success: function () {
                                    toastr.success('Chat Continued');
                                    $('#intake').modal('hide');
                                    $('.modal-backdrop').remove(); // Ensure backdrop removal
                                    $('body').removeClass('modal-open'); // Re-enable scrolling
                                   
                                },
                                error: function (xhr) {
                                    toastr.error(xhr.responseText);
                                },
                            });
                        } else {
                            // Redirect to payment
                            $.ajax({
                                url: "{{ route('user.addpayment', ['token' => $token]) }}",
                                type: 'POST',
                                data: {
                                    amount: total_charge,
                                    payment_for:"topupchat",
                                    durationchat: chat_duration,
                                    chatId: chatId,
                                },
                                success: function (response) {
                                      $('#intake').modal('hide');
                                    $('.modal-backdrop').remove(); // Ensure backdrop removal
                                    $('body').removeClass('modal-open'); // Re-enable scrolling
                                     window.open(response.url, '_blank', 'width=800,height=600,resizable=yes,scrollbars=yes');
                                },
                                error: function (xhr) {
                                    toastr.error(xhr.responseText);
                                },
                            });
                        }
                    } else {
                        toastr.error('Invalid chat duration.');
                    }
                },
                error: function (xhr) {
                    let errorMessage = xhr.responseJSON ? xhr.responseJSON.message : xhr.responseText;
                    toastr.error(errorMessage || 'An error occurred while fetching the chat duration.');
                },
            });
        });
    });

    </script>
    @if (!empty($isWaitingForAcceptance))
        <script>
            $(document).ready(function() {
                $('#cancelChatReqBtn').on('click', function() {
                    var btn = $(this);
                    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Cancelling...');
                    @php
                        $session = new \Symfony\Component\HttpFoundation\Session\Session();
                        $apiToken = $session->get('token');
                    @endphp
                    $.ajax({
                        url: "{{ route('api.rejectChatRequestFromCustomer', ['token' => $apiToken]) }}",
                        type: 'POST',
                        data: {
                            chatId: pendingChatId,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            toastr.success('Chat request cancelled successfully.');
                            window.location.href = "{{ route('front.chatList') }}";
                        },
                        error: function(xhr) {
                            toastr.error('Failed to cancel request. It might have already been accepted or rejected.');
                            btn.prop('disabled', false).text('Cancel Request');
                        }
                    });
                });
            });

            (function waitForChatAcceptance() {
                const poller = setInterval(function() {
                    $.get("{{ route('front.chatRequestStatus') }}", {
                        chatId: pendingChatId
                    }).done(function(response) {
                        if (response.chatStatus === 'Confirmed') {
                            clearInterval(poller);
                            window.location.href = "{{ route('front.chat') }}" + "?astrologerId=" +
                                pendingAstrologerId + "&chatId=" + pendingChatId;
                        } else if (response.chatStatus === 'Rejected' || response.chatStatus === 'Completed') {
                            clearInterval(poller);
                            toastr.error('This chat request is no longer available.');
                            window.location.href = "{{ route('front.home') }}";
                        }
                    }).fail(function() {
                        clearInterval(poller);
                        toastr.error('Unable to track chat request status right now.');
                        window.location.href = "{{ route('front.home') }}";
                    });
                }, 3000);
            })();
        </script>
    @endif
@endsection
