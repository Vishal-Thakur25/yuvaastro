<style>
    :root{
        --theme-purple-dark: #2a1c40;
    }
    .cards{
    width: 100%;
    max-width: 100%;
    border: 1px solid #65a9fd24;
    box-shadow: 0 3px 6px #65a9fd24;
    position: relative;
    display: -ms-flexbox;
    display: flex;
    -ms-flex-direction: column;
    flex-direction: column;
    min-width: 0;
    word-wrap: break-word;
    padding-bottom: 110px;
}
.border-bottom {
    background:var(--theme-purple-dark)
}

    .chat-page-header {
        position: sticky;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 30;
        display: block !important;
        background: var(--theme-purple-dark);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
        box-shadow: 0 10px 25px rgba(42, 28, 64, 0.18);
    }

    .chat-page-header .chat-page-header-inner {
        width: 100%;
        min-width: 0;
        gap: 12px;
    }

    .chat-page-header .chat-page-user {
        min-width: 0;
    }

    .chat-page-header .chat-page-user strong {
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .chat-page-header #timerContainer {
        margin-left: auto;
    }

    .chat-page-header #timerContainer > div {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .chat-page-composer {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        width: 100%;
        z-index: 40;
        margin: 0;
        background: #ffffff;
        border-top: 1px solid rgba(42, 28, 64, 0.10) !important;
        box-shadow: 0 -10px 24px rgba(42, 28, 64, 0.08);
    }

    .chat-page-composer .input-group {
        margin-bottom: 0;
    }

    
    .rounded {
        border: 1px solid #e4e5e6;
        border-radius: 10px !important;
    }

    .attachment-icon {
        cursor: pointer;
    }

    .attachment-icon i {
        padding: 10px;
        color: #aaa;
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

    #puja_popup .close {
    position: absolute;
    top: 5px;
    right: 5px;
    background: #fff !important;
    color: #000 !important;
    border: 1px solid #000 !important;
}
#customerExitWaitlist .close, #puja_popup .close {
    border-radius: 50%;
    width: 25px;
    height: 25px;
    display: flex
;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    padding-left: 0;
    z-index: 20;
    padding-bottom: 4px;
    opacity: 1;
    font-weight: 400;
}
 #endChat {
        font-size: 12px;
        padding: 5px 10px;
        background:#fff;
        color:#000;
        font-weight:700;
    }

    /* Show the profile details, timer, and controls in mobile view */
@media (max-width: 767.98px) {
    .chat-messages {
        padding-bottom: 120px;
    }

    .chat-page-header {
        padding: 12px 14px !important;
    }

    #timerContainer {
        display: block !important;
        text-align: center;
    }

   


    .rounded-circle {
        width: 30px;
        height: 30px;
    }


    .flex-grow-1 strong {
        font-size: 14px;
    }

    .chat-page-header .chat-page-header-inner {
        align-items: flex-start !important;
        flex-wrap: wrap;
    }

    .chat-page-header .chat-page-user {
        padding-left: 10px !important;
    }

    .chat-page-header #kundaliButton {
        margin-right: 0 !important;
    }

    .chat-page-header #timerContainer {
        width: 100%;
        margin-left: 0;
    }

    .chat-page-header #timerContainer > div {
        justify-content: space-between;
    }

    .chat-page-composer {
        padding: 12px 14px !important;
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

    .chat-messages {
        width: 100vw !important;
        max-width: 100vw !important;
        margin-left: calc(50% - 50vw);
        margin-right: calc(50% - 50vw);
        height: 57vh !important;
        max-height: 57vh !important;
        padding-bottom: 120px !important;
    }



    .tab-headbox {
        overflow-x: auto;
        /* Enable horizontal scrolling */
        overflow-y: hidden;
        /* Hide vertical overflow */
        white-space: nowrap;
        /* Prevent wrapping of tabs */
        -webkit-overflow-scrolling: touch;
        /* Smooth scrolling on touch devices */
        border-bottom: 1px solid #c2185b !important;
        /* Add border to the container */
    }

    #kundaliTab {
        display: inline-flex;
        /* Use inline-flex for horizontal layout */
        flex-wrap: nowrap;
        /* Prevent wrapping of tabs */
        padding: 0 15px;
        /* Add padding to the tabs container */
        margin-bottom: 0;
        /* Remove default margin */
        list-style: none;
        /* Remove list styling */
    }

    .nav-tabs {
        border-bottom: none !important;
        /* Remove default border */
    }

    .nav-tabs .nav-item {
        margin-bottom: -1px;
        /* Align tabs with the border */
        flex-shrink: 0;
        /* Prevent tabs from shrinking */
    }

    #kundaliTab li a.active {
        border-color: #c2185b #c2185b #FFFFFF !important;
        /* Active tab border color */
        color: #5E5E5E;
        /* Active tab text color */
    }

    #kundaliTab li a {
        font-weight: 600;
        /* Tab text font weight */
        color: #000000;
        /* Tab text color */
        white-space: nowrap;
        /* Prevent text wrapping */
        padding: 0.5rem 1rem !important;
        /* Tab padding */
        border: 1px solid transparent;
        /* Default tab border */
        border-top-left-radius: 0.25rem;
        /* Rounded corners */
        border-top-right-radius: 0.25rem;
        /* Rounded corners */
    }

    .nav-tabs .nav-item.show .nav-link,
    .nav-tabs .nav-link.active {
        color: #495057;
        /* Active tab text color */
        background-color: #fff;
        /* Active tab background color */
        border-color: #dee2e6 #dee2e6 #fff;
        /* Active tab border color */
    }

    .nav-tabs>li>a {
        background: white !important;
        /* Tab background color */
        border-bottom: 1px solid #c2185b !important;
        /* Tab bottom border */
    }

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
        #kundaliTab {
            display: inline-flex !important;
            flex-wrap: wrap !important;
            overflow-x: visible !important;
        }

        .nav-tabs .nav-item {
            flex: 1 1 auto;
            text-align: center;
        }

        #kundaliTab li a {
            padding: 0.5rem 0.75rem !important;
            font-size: 14px;
        }

        #kundaliModal .modal-xl {
            max-width: 95%;
            margin: 1.75rem auto;
        }

        @media (max-width: 576px) {
            #kundaliModal .modal-dialog {
                margin: 0.5rem;
            }
            #kundaliModal .modal-body {
                padding: 10px;
            }
        }
    }

    @media (max-width: 576px) {
        svg {
            height: auto !important;
        }
    }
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
    margin-top:1rem;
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
    top: 116px;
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
        top: 115px;;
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
        margin-top:6rem;
        flex: 1 1 auto;
        min-height: 0;
        /* height: auto !important; */
        max-height: 43rem !important;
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

<?php $__env->startSection('content'); ?>
    <?php
        use Symfony\Component\HttpFoundation\Session\Session;
    ?>
    <?php if(astroauthcheck()): ?>
        <?php

            $userId = request()->query('partnerId');
            $astrologerId = astroauthcheck()['astrologerId'];
            $chatId = request()->query('chatId');
            $chatrequest = DB::table('chatrequest')->where('id', $chatId)->first();
            $firebaseChatId = $chatrequest->chatId ?: ('chat_session_' . $chatId);
            $astroId = astroauthcheck()['id'];

            $session = new Session();
            $token = $session->get('astrotoken');

            $keywords = DB::table('block-keywords')->get(['type', 'pattern']);


        ?>
    <?php endif; ?>

    <!-- <div class="pt-1 pb-1 bg-red d-none d-md-block astroway-breadcrumb">
        <div class="container">
            <div class="row afterLoginDisplay">
                <div class="col-md-12 d-flex align-items-center">

                    <span style="text-transform: capitalize; ">


                        <span class="text-white breadcrumbs">
                            <a href="<?php echo e(route('front.astrologerindex')); ?>" style="color:white;text-decoration:none">
                                <i class="fa fa-home font-18"></i>
                            </a>
                            <i class="fa fa-chevron-right"></i> <span class="breadcrumbtext">Chat</span>

                        </span>

                    </span>

                </div>
            </div>
        </div>
    </div> -->

    <!-- Modal -->

    
    <!-- Kundali Report Modal -->
    <div class="modal fade" id="kundaliModal" tabindex="-1" role="dialog" aria-labelledby="kundaliModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="kundaliModalLabel">Kundali Report</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="kundaliContent">
                    <!-- Content will be loaded here via AJAX -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    

     <div class="modal fade rounded modalcenter" id="gift_popup" tabindex="-1" aria-labelledby="myModel_gift_popup"
        style="display: none;" aria-hidden="true">
        <div class="modal-dialog">
            <form id="giftForm">
                <div class="modal-content">
                    <button type="button" class="close" data-dismiss="modal">×</button>
                    <!-- Modal body -->
                    <div class="modal-body px-0">
                        <div class="position-relative  text-center w-100">
                            <h3 class="d-block font-weight-bold font-20" id="leave-expert-name">Recommend Products (<?php echo e(count($astromallProduct)); ?>)</h3>

                        </div>

                        <div class="bg-white text-center p-2">
                            <div id="loadGiftItems" class="loadGiftItems d-flex flex-wrap" style="height: 400px;">
                                <?php $__currentLoopData = $astromallProduct; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="loadGiftItem d-flex align-items-center justify-content-center"
                                        id="user-gift-<?php echo e($product->id); ?>" style="height: 150px;width: 50%;">
                                        <a href="javascript:void(0)"
                                            onclick="copyReferralLink(<?php echo e($product->id); ?>, <?php echo e($userId); ?>, <?php echo e($astrologerId); ?>, '<?php echo e(url('product/' . $product->slug)); ?>')"
                                            style="width:100%;height:100%;max-width:100%;">
                                            <img src="<?php echo e(full_asset_path($product->productImage)); ?>" class="mt-1"
                                                style="width: 70px;height:70px;border-radius:15%">
                                            <p style="margin-bottom: 0;font-size:14px" class="gift-name text-wrap">
                                                <?php echo e($product->name); ?></p>
                                            <?php echo e($currency->value); ?> <?php echo e($product->amount); ?>

                                        </a>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>

    


 <div class="modal fade rounded modalcenter" id="puja_popup" tabindex="-1" aria-labelledby="myModel_puja_popup"
        style="display: none;" aria-hidden="true">
        <div class="modal-dialog">
            <form id="pujaForm">
                <div class="modal-content">
                    <button type="button" class="close" data-dismiss="modal">×</button>
                    <!-- Modal body -->
                    <div class="modal-body px-0">
                        <div class="position-relative  text-center w-100">
                            <h3 class="d-block font-weight-bold font-20" id="leave-expert-name">Recommend Puja (<?php echo e(count($pujalists)); ?>)</h3>

                        </div>

                        <div class="bg-white text-center p-2">
                            <div id="loadPujaItems" class="loadGiftItems d-flex flex-wrap" style="height: 400px;">
                                <?php $__currentLoopData = $pujalists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $puja): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <?php
                                $images = $puja->puja_images;
                                $firstImage = !empty($images) ? $images[0] : 'path/to/default/image.jpg';

                                ?>
                                    <div class="loadGiftItem d-flex align-items-center justify-content-center"
                                        id="user-puja-<?php echo e($puja->id); ?>" style="height: 150px;width: 50%;">
                                        <a href="javascript:void(0)"
                                            onclick="copyPujaReferralLink(<?php echo e($puja->id); ?>, <?php echo e($userId); ?>, <?php echo e($astrologerId); ?>, '<?php echo e(url('puja-details/' . $puja->slug)); ?>')"
                                            style="width:100%;height:100%;max-width:100%;">
                                            <img src="<?php echo e(full_asset_path($firstImage)); ?>" class="mt-1"
                                                style="width: 70px;height:70px;border-radius:15%">
                                            <p style="margin-bottom: 0;font-size:14px" class="gift-name text-wrap">
                                                <?php echo e(\Illuminate\Support\Str::limit($puja->puja_title, 58, '...')); ?></p>
                                        </a>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>

    

    <main class="content">
        <div class="container p-0">

            <!-- <h1 class="h3 mb-3 mt-4 ml-4">Chat</h1> -->

            <div class="cards">
                <div class="row g-0">

                    <div class="col-12 col-lg-12 col-xl-12">

                        <div class="chat-page-header py-2 px-4 border-bottom">
                            <div class="chat-page-header-inner d-flex align-items-center py-1">
                                <div class="position-relative">
                                    <?php if(!empty($getUser['recordList']) && isset($getUser['recordList'][0]) && !empty($getUser['recordList'][0]['profile'])): ?>
                                        <img src="<?php echo e(full_asset_path($getUser['recordList'][0]['profile'])); ?>" class="rounded-circle mr-1"
                                            alt="User Profile" width="40" height="40">
                                    <?php else: ?>
                                        <img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/images/user-img-new.png')); ?>"
                                            class="rounded-circle mr-1" alt="Default Profile" width="40" height="40">
                                    <?php endif; ?>
                                </div>

                                <div class="chat-page-user flex-grow-1 pl-3 text-white">
                                    <strong><?php echo e(!empty($getUser['recordList']) && isset($getUser['recordList'][0]) ? ($getUser['recordList'][0]['name'] ?? 'User') : 'User'); ?>

                                    </strong>



                                    
                                </div>


                                <button type="button" class="btn btn-report mr-3" id="kundaliButton">
                                    Kundali
                                </button>
                                <div id="timerContainer">
                                    <div class="text-white small">
                                        <span id="statusText">Waiting to Join</span>
                                        <span id="remainingTime" class="text-white" style="display: none;"></span>
                                        <button class="btn bg-wite" id="endChat">End</button>
                                    </div>
                                </div>


                            </div>
                        </div>


                        <div class="position-relative">
                            <div class="chat-messages p-4">

                            </div>

                            <div class="chat-page-composer flex-grow-0 py-3 px-4 border-top">

                            <div class="input-group">
                                    <a href="javascript:void(0)" data-toggle="modal"
                                        <?php if(!astroauthcheck()): ?> data-target="#loginSignUp" <?php else: ?> data-target="#puja_popup" <?php endif; ?>
                                        class="btn btn-raised  waves-effect waves-light ml-2  d-flex align-items-center justify-content-center"
                                        id="send_gift">
                                        <i class="fa-solid fa-hands-praying"></i>
                                    </a>
                                    <a href="javascript:void(0)" data-toggle="modal"
                                        <?php if(!astroauthcheck()): ?> data-target="#loginSignUp" <?php else: ?> data-target="#gift_popup" <?php endif; ?>
                                        class="btn btn-raised  waves-effect waves-light ml-2  d-flex align-items-center justify-content-center"
                                        id="send_gift">
                                        <img src="<?php echo e(asset('frontend/homeimage/shareproduct.png')); ?>"
                                            style="height: 25px" alt="">
                                    </a>
                                    <div class="input-group-append">
                                        <input type="file" id="fileInput_chat" class="d-none">
                                        <label for="fileInput_chat" class="attachment-icon">
                                            <!-- Hidden file input -->
                                            <i class="fas fa-paperclip"></i> <!-- Attachment icon -->
                                        </label>
                                    </div>
                                    <input type="text" id="fileDisplay" class="form-control"
                                        placeholder="Enter your message..">
                                    <button class="btn" id="sendButton"><i class="fa-brands fa-telegram"></i></button>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </main>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('scripts'); ?>
    
    <script>
        function copyReferralLink(productId, userId, astrologerId, referralLink) {
            productId = productId.toString(); // Convert productId to a string if necessary
            userId = userId.toString(); // Convert userId to a string if necessary
            astrologerId = astrologerId.toString(); // Convert astrologerId to a string if necessary

            navigator.clipboard.writeText(referralLink).then(function() {

                $.ajax({
                    url: "<?php echo e(route('api.addProductRecommend')); ?>", // Adjust the URL as necessary
                    method: 'POST',
                    data: {
                        productId: productId,
                        userId: userId,
                        astrologerId: astrologerId
                    },
                    success: function(response) {
                        sendMessage(astrologerId, userId, referralLink, false, '');
                    }
                });

                $('#gift_popup').modal('hide');
            }, function(err) {
                // Error occurred
                console.error("Failed to copy the referral link: ", err);
            });
        }


function copyPujaReferralLink(pujaId, userId, astrologerId, referralLink) {
            pujaId = pujaId.toString(); // Convert productId to a string if necessary
            userId = userId.toString(); // Convert userId to a string if necessary
            astrologerId = astrologerId.toString(); // Convert astrologerId to a string if necessary

            navigator.clipboard.writeText(referralLink).then(function() {

                $.ajax({
                    url: "<?php echo e(route('api.addPujaRecommend')); ?>", // Adjust the URL as necessary
                    method: 'POST',
                    data: {
                        puja_id: pujaId,
                        userId: userId,
                        astrologerId: astrologerId
                    },
                    success: function(response) {
                        sendMessage(astrologerId, userId, referralLink, false, '');
                    }
                });

                $('#puja_popup').modal('hide');
            }, function(err) {
                // Error occurred
                console.error("Failed to copy the referral link: ", err);
            });
        }


        document.getElementById('fileInput_chat').addEventListener('change', function() {
            const fileInput = this;
            const fileName = fileInput.files[0] ? fileInput.files[0].name : 'No file chosen';
            document.getElementById('fileDisplay').value = fileName;
        });


        var userId = "<?php echo e($userId); ?>";
        var astrologerId = "<?php echo e($astrologerId); ?>";
        var astroId = "<?php echo e($astroId); ?>";
        var firebaseChatThreadId = "<?php echo e($firebaseChatId); ?>";


        var patterns = <?php echo json_encode($keywords); ?>;
        console.log("Raw Keywords:", patterns); // Check the raw data in the console

        // Function to decode and parse patterns
        function decodeAndParsePatterns(patterns) {
            // Ensure that the patterns is an array of objects and process accordingly
            try {
                patterns.forEach(item => {
                    if (item.type === 'offensive-word' && item.pattern) {
                        try {
                            console.error('item.pattern-1:', item.pattern);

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
        console.log("Parsed Patterns:", parsedPatterns); // Check the final parsed patterns

        let sensitiveWordsCount = 0;
        var defaulter = 0;

        // Function to mask sensitive words
        function maskSensitiveWord(word, type) {
            if (type === 'email') {
                const parts = word.split('@');
                const localPart = parts[0];
                const domainPart = parts[1];

                const maskedLocalPart = localPart.length > 2 ?
                    localPart.charAt(0) + '*'.repeat(localPart.length - 2) + localPart.slice(-1) :
                    localPart; // If it's too short, don't mask
                return maskedLocalPart + '@' + domainPart;
            }

            if (type === 'phone') {
                return word.length > 2 ?
                    word.charAt(0) + '*'.repeat(word.length - 2) + word.charAt(word.length - 1) :
                    word; // If it's too short, don't mask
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
                    senderId).collection('messages');
                const timestamp = firebase.firestore.FieldValue.serverTimestamp();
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


        $(document).on('keydown', '#fileDisplay', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                $('#sendButton').click();
            }
        });

        $(document).ready(function() {
            $(document).on('click', '#sendButton', function() {
                // ---------------------store-defaulter-message------------------------------------------------
                const originalMessage = $('#fileDisplay').val(); // Get the original message
                const processedMessage = processMessage(originalMessage); // Process to mask sensitive words
                $('#fileDisplay').val(processedMessage);

                if (defaulter == 1) {

                    $.ajax({
                        url: '/store-defaulter-message', // Replace with your actual backend URL
                        type: 'POST',
                        data: {
                            message: originalMessage,
                            userId: astroId,
                            type: 'astrologer',
                            sender_type: 'astrologer',
                            sender_id: astroId,
                            receiver_type: 'user',
                            receiver_id: userId,

                            _token: '<?php echo e(csrf_token()); ?>' // CSRF token for Laravel (or your backend framework)
                        },
                        success: function(response) {
                            defaulter = 0;
                            toastr.warning(response.message);
                        },
                        error: function(xhr, status, error) {
                            alert('Error sending message: ' + error);
                        }
                    });

                } else {
                    defaulter == 0;
                }
                // --------------------end-defaulter-message-store----------------------------------------------

                const messageInput = $(this).closest('.input-group').find('.form-control');
                // console.log('Input field value:', messageInput.val());

                const message = messageInput.val().trim();
                // console.log('Trimmed message:', message);

                const fileInput = $(this).closest('.input-group').find('#fileInput_chat')[0];
                console.log(fileInput);
                const file = fileInput.files[0]; // Get the selected file

                console.log(file);

                if (message !== '' || file) { // Check if message or file is not empty
                    console.log('Message or file is not empty');

                    // Check if file is present, if so, upload it to Firebase Storage
                    if (file) {
                        const storageRef = firebase.storage().ref();
                        const fileName = `${astrologerId}_${userId}/${file.name}`;
                        const fileRef = storageRef.child(fileName);
                        console.log(fileRef);

                        fileRef.put(file).then((snapshot) => {
                            console.log('File uploaded successfully');
                            snapshot.ref.getDownloadURL().then((downloadURL) => {
                                // console.log('File download URL:', downloadURL);
                                // Send the message as null when a file is attached
                                sendMessage(astrologerId, userId, null, false,
                                    downloadURL); // Pass download URL to sendMessage
                                messageInput.val('');
                                fileInput.value = ''; // Clear file input after sending
                            });
                        }).catch((error) => {
                            console.error('Error uploading file:', error);
                        });

                    } else {
                        // If no file, simply send the message
                        sendMessage(astrologerId, userId, message, false,
                            ''); // Pass empty string as attachment path
                        messageInput.val('');
                    }
                } else {
                    toastr.error('Message and file are empty');
                }
            });
        });

        function fetchAndRenderMessages(receiverId, senderId) {
            const attachMessageListener = () => {
                // Both user and astrologer write into the current request-specific chat thread.
                const senderChatRef = firestore.collection('chats').doc(firebaseChatThreadId).collection('userschat')
                    .doc(receiverId).collection('messages');

                senderChatRef.orderBy('createdAt', 'asc').onSnapshot(snapshot => {
                    snapshot.docChanges().forEach(change => {
                        if (change.type === 'added') {
                            const message = change.doc.data();
                            renderMessage(message, receiverId);
                            scrollToBottom();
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



        function renderMessage(message, receiverId) {
            const chatMessagesContainer = document.querySelector('.chat-messages');
            const isScrolledToBottom = chatMessagesContainer.scrollHeight - chatMessagesContainer.clientHeight <=
                chatMessagesContainer.scrollTop + 1;

            const messageElement = document.createElement('div');
            messageElement.classList.add('chat-message');

            const timestamp = message.createdAt ? message.createdAt.toDate() : new Date();
            const formattedTime = timestamp.toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit'
            });



            var newupdateTime = new Date("<?php echo e(\Carbon\Carbon::parse($chatrequest->updated_at)->toIso8601String()); ?>").toLocaleString('en-US', {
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
            <?php if(astroauthcheck()['profile']): ?>
                var astroprofile = "/<?php echo e(astroauthcheck()['profile']); ?>";
            <?php else: ?>
                var astroprofile =
                    "<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/images/user-img-new.png')); ?>";
            <?php endif; ?>

            <?php if($getUser['recordList'][0]['profile']): ?>
                var userprofile = "/<?php echo e($getUser['recordList'][0]['profile']); ?>";
            <?php else: ?>
                var userprofile =
                    "<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/images/user-img-new.png')); ?>";
            <?php endif; ?>

            if (message.isEndMessage == true) {
                messageElement.innerHTML = `
                    <div class="chat-message chat-message-center d-flex m-3" style="justify-content: center;">
                        <div class="color-red bg-pink rounded-pill border py-1 px-3 mr-3 mb-2 text-center" style="width: 60%;">
                            ${convertToLink(message.message)}
                        </div>
                    </div>`;
            } else if (message.userId1 !== receiverId) {
                // Message sent by the user, render on the left side
                messageElement.classList.add('chat-message-left');
                messageElement.innerHTML = `
                    <div  class="message-user-left-img">
                        <strong><?php echo e($getUser['recordList'][0]['name']); ?></strong>
                            <small>${formattedTime}</small>
                    </div>
                    <div class="message-user-left-text">
                        ${message.attachementPath ? renderAttachment(message.attachementPath) : `<strong>${convertToLink(message.message)}</strong>`}
                    </div>`;
            } else {
                // Message sent by the astrologer, render on the right side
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





            chatMessagesContainer.appendChild(messageElement);

            if (isScrolledToBottom) {
                chatMessagesContainer.scrollTop = chatMessagesContainer.scrollHeight;
            }
        }

        function scrollToBottom() {
            const chatMessagesContainer = document.querySelector('.chat-messages');
            chatMessagesContainer.scrollTop = chatMessagesContainer.scrollHeight;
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
            fetchAndRenderMessages(astrologerId, userId);
        });

        function downloadFile(url) {
            window.open(url, '_blank');

        }
    </script>

    <script>
        $(document).ready(function() {
            let timer;
            let timerStarted = false;

            var updateTime = new Date("<?php echo e(\Carbon\Carbon::parse($chatrequest->updated_at)->toIso8601String()); ?>").getTime();
            var chatDuration = <?php echo e($chatrequest->chat_duration); ?>;
            let currentTime = remainingTime = elapsedTime = '';

            $.get("<?php echo e(route('front.getDateTime')); ?>", function(response) {
                // response is now in ISO 8601 format
                currentTime = new Date(response).getTime();

                // Calculate elapsed time and remaining time
                let elapsedTime = Math.floor((currentTime - updateTime) / 1000);
                remainingTime = chatDuration - elapsedTime;

                // Ensure remainingTime is not negative
                if (remainingTime < 0) {
                    remainingTime = 0;
                }



            }).fail(function() {
                console.error("Error fetching server time");
            });

            function updateTimer() {
                var minutes = Math.floor(remainingTime / 60);
                var seconds = remainingTime % 60;
                var formattedTime = (minutes < 10 ? '0' : '') + minutes + ':' + (seconds < 10 ? '0' : '') + seconds;
                document.getElementById('remainingTime').innerHTML = formattedTime + '&nbsp;&nbsp;&nbsp;';
            }

            function startTimer() {
                setupFirebaseListener();
                if (timerStarted) return;
                timerStarted = true;

                $('#statusText').text('Remaining :');
                $('#remainingTime').show();

                timer = setInterval(function() {
                    remainingTime--;
                    if (remainingTime < 0) {
                        remainingTime = 0;
                        clearInterval(timer);
                        sendMessage(astrologerId, userId, "<?php echo e(astroauthcheck()['name']); ?> -> Chat Ended",
                            true, null);
                        setTimeout(function() {
                            window.location.href = "<?php echo e(route('front.astrologerindex')); ?>";
                        }, 2000);
                    }
                    updateTimer();
                    // fetchCurrentChatDuration(); // Periodically update chat duration
                }, 1000);
                // Separate interval for fetchCurrentChatDuration every 3 seconds

            }

            function setupFirebaseListener() {
            const chatId = '<?php echo e($chatId); ?>'; // Your Laravel chat ID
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


            function checkChatStatus() {
                $.ajax({
                    url: "<?php echo e(route('front.chatStatus')); ?>",
                    method: 'GET',
                    data: {
                        chatId: '<?php echo e($chatId); ?>'
                    },
                    success: function(response) {
                        if (response.chatStatus === 'Confirmed' && remainingTime > 0 && !timerStarted) {
                            startTimer();
                            console.log(response);
                        } else if (response.chatStatus === 'Completed') {
                            clearInterval(timer);
                            timerStarted = false;

                            $('#statusText').text('Remaining :');
                            $('#remainingTime').text('00:00');
                            $('#remainingTime').show();

                            setTimeout(function() {
                                window.location.href = "<?php echo e(route('front.astrologerindex')); ?>";
                            }, 2000);
                        } else if (response.chatStatus !== 'Confirmed') {
                            $('#statusText').text('Waiting to Join');
                            $('#remainingTime').hide();
                            clearInterval(timer);
                            timerStarted = false;
                        }
                    }
                });
            }

            setInterval(checkChatStatus, 3000); // Check every 3 seconds
            updateTimer();
        });

        $('#endChat').click(function(e) {

            $.ajax({
                url: "<?php echo e(route('api.addChatStatus')); ?>",
                type: 'POST',
                data: {
                    status: 'Online',
                    token: "<?php echo e($token); ?>",
                    astrologerId: "<?php echo e($astrologerId); ?>"
                },
                success: function(response) {
                    console.log('success');
                },
                error: function(xhr, status, error) {
                    console.error('Error updating chat status:', error);
                }
            });

            $.ajax({
                url: "<?php echo e(route('api.addCallStatus')); ?>",
                type: 'POST',
                data: {
                    status: 'Online',
                    token: "<?php echo e($token); ?>",
                    astrologerId: "<?php echo e($astrologerId); ?>"
                },
                success: function(response) {
                    console.log('success');
                },
                error: function(xhr, status, error) {
                    console.error('Error updating chat status:', error);
                }
            });


            window.location.href = "<?php echo e(route('front.astrologerindex')); ?>";
            sendMessage(astrologerId, userId, "<?php echo e(astroauthcheck()['name']); ?> -> Chat Ended", true, null);
        });



        $(document).ready(function() {
            $('#kundaliButton').click(function() {
                var userId = "<?php echo e($userId); ?>"; // Fetch user ID from PHP

                // Show loading text
                $('#kundaliButton').text('Loading...');

                // Call the API
                $.ajax({
                    url: "<?php echo e(url('/api/kundali/getKundaliReport')); ?>",
                    type: "POST",
                    data: {
                        userId: userId
                    },
                    headers: {
                        "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>"
                    },
                    success: function(response) {
                        //console.log(response); // Debugging

                        // Check for errors in the planet object which contains the core status
                        if (!response || response.error || !response.planet || response.planet.status == 400 || response.planet.status == 402) {
                             var errorMsg = 'No Kundali Found';
                             if (response && response.planet && response.planet.response) {
                                 errorMsg = response.planet.response;
                             } else if (response && response.message) {
                                 errorMsg = response.message;
                             }
                             
                             if (errorMsg === 'Kundali Report Fetched Successfully') {
                                 errorMsg = 'Incomplete Birth Location (Latitude/Longitude missing)';
                             }

                             $('#kundaliContent').html('<h3 class="text-center mt-5 mb-5">' + errorMsg + '</h3>');
                             $('#kundaliModal').modal('show');
                             $('#kundaliButton').text('Kundali');
                             return;
                        }

                        // Populate modal content dynamically
                        var html = generateKundaliReportHTML(response);
                        $('#kundaliContent').html(html);

                        // ✅ Open modal only after successful API response
                        $('#kundaliModal').modal('show');
                        $('#kundaliButton').text('Kundali');
                    },
                    error: function() {
                        $('#kundaliContent').html('<p>Error fetching Kundali report.</p>');
                        $('#kundaliButton').text('Kundali');
                    }
                });
            });

            function generateKundaliReportHTML(response) {
                var html = `
            <ul class="nav nav-tabs" id="kundaliTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="basic-tab" data-toggle="tab" href="#basic" role="tab"
                        aria-controls="basic" aria-selected="true">Basic Details</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="planetaryposition-tab" data-toggle="tab" href="#planetaryposition" role="tab"
                        aria-controls="planetaryposition" aria-selected="false">Planetary Position</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="predictions-tab" data-toggle="tab" href="#predictions" role="tab"
                        aria-controls="predictions" aria-selected="false">Predictions</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="shodashvarga-tab" data-toggle="tab" href="#shodashvarga" role="tab"
                        aria-controls="shodashvarga" aria-selected="false">Shodashvarga</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="ashtakvarga-tab" data-toggle="tab" href="#ashtakvarga" role="tab"
                        aria-controls="ashtakvarga" aria-selected="false">Ashtakvarga</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="mahadasha-tab" data-toggle="tab" href="#mahadasha" role="tab"
                        aria-controls="mahadasha" aria-selected="false">Mahadasha</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="yogini-tab" data-toggle="tab" href="#yogini" role="tab"
                        aria-controls="yogini" aria-selected="false">Yogini Dasha</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="dosha-tab" data-toggle="tab" href="#dosha" role="tab"
                        aria-controls="dosha" aria-selected="false">Dosha</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="report-tab" data-toggle="tab" href="#report" role="tab"
                        aria-controls="report" aria-selected="false">Report</a>
                </li>
            </ul>

            <div class="tab-content" id="kundaliTabContent">
                <!-- Basic Details Tab -->
                <div class="tab-pane fade show active" id="basic" role="tabpanel" aria-labelledby="basic-tab">
                    ${generateBasicDetailsHTML(response)}
                </div>

                <!-- Planetary Position Tab -->
                <div class="tab-pane fade" id="planetaryposition" role="tabpanel" aria-labelledby="planetaryposition-tab">
                    ${generatePlanetaryPositionHTML(response)}
                </div>

                <!-- Predictions Tab -->
                <div class="tab-pane fade" id="predictions" role="tabpanel" aria-labelledby="predictions-tab">
                    ${generatePredictionsHTML(response)}
                </div>

                <!-- Shodashvarga Tab -->
                <div class="tab-pane fade" id="shodashvarga" role="tabpanel" aria-labelledby="shodashvarga-tab">
                    ${generateShodashvargaHTML(response)}
                </div>

                <!-- Ashtakvarga Tab -->
                <div class="tab-pane fade" id="ashtakvarga" role="tabpanel" aria-labelledby="ashtakvarga-tab">
                    ${generateAshtakvargaHTML(response)}
                </div>

                <!-- Mahadasha Tab -->
                <div class="tab-pane fade" id="mahadasha" role="tabpanel" aria-labelledby="mahadasha-tab">
                    ${generateMahadashaHTML(response)}
                </div>

                <!-- Yogini Dasha Tab -->
                <div class="tab-pane fade" id="yogini" role="tabpanel" aria-labelledby="yogini-tab">
                    ${generateYoginiDashaHTML(response)}
                </div>

                <!-- Dosha Tab -->
                <div class="tab-pane fade" id="dosha" role="tabpanel" aria-labelledby="dosha-tab">
                    ${generateDoshaHTML(response)}
                </div>

                <!-- Report Tab -->
                <div class="tab-pane fade" id="report" role="tabpanel" aria-labelledby="report-tab">
                    ${generateReportHTML(response)}
                </div>
            </div>`;

                return html;
            }

            function generateBasicDetailsHTML(response) {
                return `
            <div class="row py-3">
                <div class="col-sm-12 mt-4">
                    <div class="table-responsive table-theme shadow-pink p-3">
                        <table class="table table-bordered border-pink font-14 mb-0">
                            <tbody>
                                <tr><th class="cellhead"><b>Name</b></th><td>${response.recordList.name || 'N/A'}</td></tr>
                                <tr><th class="cellhead"><b>Birth Date</b></th><td>${response.recordList.birthDate || 'N/A'}</td></tr>
                                <tr><th class="cellhead"><b>Birth Time</b></th><td>${response.recordList.birthTime || 'N/A'}</td></tr>
                                <tr><th class="cellhead"><b>Birth Place</b></th><td>${response.recordList.birthPlace || 'N/A'}</td></tr>
                                <tr><th class="cellhead"><b>Latitude</b></th><td>${response.recordList.latitude || 'N/A'}</td></tr>
                                <tr><th class="cellhead"><b>Longitude</b></th><td>${response.recordList.longitude || 'N/A'}</td></tr>
                                <tr><th class="cellhead"><b>Timezone</b></th><td>${response.recordList.timezone || 'N/A'}</td></tr>
                                <tr><th class="cellhead"><b>Rasi</b></th><td>${response.planet.response.rasi || 'N/A'}</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>`;
            }

            function generatePlanetaryPositionHTML(response) {
                if (response.planet.status === 400) {
                    return `<p class="text-center">No Record Found</p>`;
                }

                var filteredData = Object.keys(response.planet.response)
                    .filter(key => !isNaN(key)) // Filter numerical keys (0 to 9)
                    .map(key => response.planet.response[key]);

                var rows = filteredData.map(planet => `
        <tr>
            <td>${planet.full_name || 'N/A'}</td>
            <td>${planet.is_combust ? 'C' : ''}</td>
            <td>${planet.retro ? 'R' : ''}</td>
            <td>${planet.zodiac || 'N/A'}</td>
            <td>${planet.local_degree || 'N/A'}</td>
            <td>${planet.global_degree || 'N/A'}</td>
            <td>${planet.nakshatra || 'N/A'}</td>
            <td>${planet.nakshatra_pada || 'N/A'}</td>
        </tr>
    `).join('');

                return `
        <div class="row">
            <div class="col-12">
                <div class="table-responsive table-theme shadow-pink p-3">
                    <table class="table table-bordered border-pink font-14 mb-0">
                        <thead class="matchV_thead bg-pink color-red">
                            <tr>
                                <th class="cellhead">Planet</th>
                                <th class="cellhead">C</th>
                                <th class="cellhead">R</th>
                                <th class="cellhead">Rashi</th>
                                <th class="cellhead">Local Degree</th>
                                <th class="cellhead">Global Degree</th>
                                <th class="cellhead">Nakshatra</th>
                                <th class="cellhead">Pada</th>
                            </tr>
                        </thead>
                        <tbody>${rows}</tbody>
                    </table>
                </div>
            </div>
        </div>`;
            }

            function generatePredictionsHTML(response) {
                if (response.personal.status === 400) {
                    return `<p class="text-center">No Record Found</p>`;
                }

                var predictions = response.personal.response.map((prediction, index) => {
                    var houseNumber = index + 1;
                    var houseWord = ['First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth', 'Seventh',
                        'Eighth', 'Ninth', 'Tenth', 'Eleventh', 'Twelfth'
                    ][houseNumber - 1] || houseNumber;

                    return `
            <div class="panel panel-default mb-3">
                <div class="panel-heading">
                    <h3 class="panel-title mb-0">
                        <a class="accordion-toggle font-weight-semi d-block py-2 colorblack font-16" data-toggle="collapse" data-parent="#accordion" href="#accAbount_${index}">
                            ${houseWord} House
                        </a>
                    </h3>
                </div>
                <div id="accAbount_${index}" class="panel-collapse collapse ${index === 0 ? 'show' : ''}" data-parent="#accordion">
                    <div class="panel-body px-0 px-md-3 py-4 border-top">
                        <p>${prediction.personalised_prediction}</p>
                    </div>
                </div>
            </div>`;
                }).join('');

                return `
        <div class="row">
            <div class="col-12">
                <h2 class="font-24 p-3">Predictions</h2>
            </div>
            <div class="col-12">
                <div class="panel-group my-1 p-3" id="accordion">${predictions}</div>
            </div>
        </div>`;
            }

            function generateShodashvargaHTML(response) {
                if (!response.charts) {
                    return `<p class="text-center">No Record Found</p>`;
                }

                var chartNames = {
                    'D1': 'Rasi',
                    'D2': 'Hora',
                    'D3': 'Drekkana',
                    'D4': 'Chaturthamsa',
                    'D5': 'Panchamamsa',
                    'D6': 'Shastamsa',
                    'D7': 'Saptamsa',
                    'D8': 'Astamsa',
                    'D9': 'Navamsa',
                    'D10': 'Dasamsa',
                    'D11': 'Rudramsa',
                    'D12': 'Dwadasamsa',
                    'D16': 'Shodasamsa',
                    'D20': 'Vimsamsa',
                    'D24': 'Siddhamsa',
                    'D27': 'Nakshatramsa',
                    'D30': 'Trimsamsa',
                    'D40': 'Khavedamsa',
                    'D45': 'Akshavedamsa',
                    'D60': 'Shastyamsa',
                    'chalit': 'Chalit',
                    'sun': 'Sun',
                    'moon': 'Moon',
                    'kp_chalit': 'Kp Chalit'
                };

                var charts = Object.keys(response.charts).map(key => `
        <div class="col-md-4 col-sm-6 col-12 mt-3">
            <p class="font-16 mb-1"><strong>${chartNames[key] || key}</strong></p>
            <div class="svg-container">${response.charts[key]}</div>
        </div>
    `).join('');

                return `
        <h2 class="p-3">Horoscope Chart</h2>
        <div class="row p-3">${charts}</div>`;
            }

            function generateAshtakvargaHTML(response) {
                if (response.ashtakvarga.status === 400) {
                    return `<p class="text-center">No Record Found</p>`;
                }

                var ashtakvargaRows = response.ashtakvarga.response.ashtakvarga_order
                    .filter(name => name !== 'Ascendant')
                    .map((name, index) => `
            <tr>
                <td>${name}</td>
                ${response.ashtakvarga.response.ashtakvarga_points[index].map(point => `<td>${point}</td>`).join('')}
            </tr>
        `).join('');

                var binnashtakvargaRows = Array.from({
                    length: 12
                }, (_, i) => `
        <tr>
            ${Object.values(response.binnashtakvarga.response).map(points => `<td>${points[i]}</td>`).join('')}
        </tr>
    `).join('');

                return `
        <div class="row">
            <div class="col-12">
                <h2 class="font-24 p-3">Ashtakvarga</h2>
            </div>
            <div class="col-12">
                <div class="table-responsive table-theme shadow-pink mb-3 p-3">
                    <table class="table table-bordered border-pink font-14 mb-0">
                        <thead class="font-13">
                            <tr class="bg-pink color-red font-weight-normal">
                                <th class="cellhead">&nbsp;</th>
                                <th>Ar</th><th>Ta</th><th>Ge</th><th>Ca</th><th>Le</th><th>Vi</th>
                                <th>Li</th><th>Sc</th><th>Sa</th><th>Ca</th><th>Aq</th><th>Pi</th>
                            </tr>
                        </thead>
                        <tbody>${ashtakvargaRows}</tbody>
                    </table>
                </div>
            </div>
            <div class="col-12">
                <h2 class="font-24 p-3">Binnashtakvarga</h2>
            </div>
            <div class="col-12">
                <div class="table-responsive table-theme shadow-pink mb-3 p-3">
                    <table class="table table-bordered border-pink font-14 mb-0">
                        <thead class="font-13">
                            <tr class="bg-pink color-red font-weight-normal">
                                ${Object.keys(response.binnashtakvarga.response).map(name => `<th>${name}</th>`).join('')}
                            </tr>
                        </thead>
                        <tbody>${binnashtakvargaRows}</tbody>
                    </table>
                </div>
            </div>
        </div>`;
            }

            function generateMahadashaHTML(response) {
                if (response.mahaDasha.status === 400) {
                    return `<p class="text-center">No Record Found</p>`;
                }

                var mahadashaRows = response.mahaDasha.response.mahadasha.map((dasha, index) => `
        <tr>
            <td>${dasha}</td>
            <td>${response.mahaDasha.response.mahadasha_order[index]}</td>
        </tr>
    `).join('');

                var predictions = response.mahaDashaPrediction.response.dashas.map(prediction => `
        <div class="prediction-block mb-4 p-3">
            <h4 class="font-18">${prediction.dasha} (${prediction.dasha_start_year} - ${prediction.dasha_end_year})</h4>
            <p class="font-14"><strong>Prediction:</strong> ${prediction.prediction}</p>
            <p class="font-14"><strong>Planet in Zodiac:</strong> ${prediction.planet_in_zodiac}</p>
        </div>
    `).join('');

                return `
        <div class="row">
            <div class="col-12">
                <h2 class="font-24 p-3">Mahadasha</h2>
            </div>
            <div class="col-12">
                <div class="table-responsive table-theme shadow-pink mb-3 p-3">
                    <table class="table table-bordered border-pink font-14 mb-0">
                        <thead class="font-13">
                            <tr class="bg-pink color-red font-weight-normal">
                                <th class="cellhead">MahaDasha</th>
                                <th class="cellhead">MahaDasha Order</th>
                            </tr>
                        </thead>
                        <tbody>${mahadashaRows}</tbody>
                    </table>
                </div>
            </div>
            <div class="col-12">
                <h3 class="font-20 mb-2 p-3">Mahadasha Predictions</h3>
            </div>
            <div class="col-12">${predictions}</div>
        </div>`;
            }

            function generateYoginiDashaHTML(response) {
                if (response.yoginiDashaMain.status === 400) {
                    return `<p class="text-center">No Record Found</p>`;
                }

                var rows = response.yoginiDashaMain.response.dasha_list.map((dasha, index) => `
        <tr>
            <td>${dasha}</td>
            <td>${response.yoginiDashaMain.response.dasha_lord_list[index]}</td>
            <td>${response.yoginiDashaMain.response.dasha_end_dates[index]}</td>
        </tr>
    `).join('');

                return `
        <div class="row">
            <div class="col-12">
                <div class="table-responsive table-theme shadow-pink mb-3 p-3">
                    <table class="table table-bordered border-pink font-14 mb-0">
                        <thead class="font-13">
                            <tr class="bg-pink color-red font-weight-normal">
                                <th class="cellhead">Dasha</th>
                                <th class="cellhead">Dasha Lord</th>
                                <th class="cellhead">End Date</th>
                            </tr>
                        </thead>
                        <tbody>${rows}</tbody>
                    </table>
                </div>
            </div>
        </div>`;
            }

            function generateDoshaHTML(response) {
                var doshas = ['mangalDosh', 'kaalsarpDosh', 'manglikDosh', 'pitraDosh', 'papasamayaDosh'];
                var doshaHTML = doshas.map(dosha => {
                    if (response[dosha].status === 400) {
                        return `<p class="text-center">No Record Found for ${dosha}</p>`;
                    }

                    return `
            <div class="col-12 mb-3">
                <div class="table-responsive table-theme shadow-pink p-3">
                    <table class="table table-bordered border-pink font-14 mb-0">
                        <thead class="font-13">
                            <tr class="bg-pink color-red font-weight-normal">
                                <th class="cellhead" colspan="2">${dosha.replace(/([A-Z])/g, ' $1').trim()}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="2">
                                    <p>${response[dosha].response.bot_response}</p>
                                    ${response[dosha].response.remedies ? `
                                            <h5 class="font-16">Remedies</h5>
                                            <div class="dosha-remedies">
                                                ${response[dosha].response.remedies.map(remedy => `<p>${remedy}</p>`).join('')}
                                            </div>
                                        ` : ''}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>`;
                }).join('');

                return `
        <div class="row">
            <div class="col-12">
                <h2 class="font-24 p-3">Doshas</h2>
            </div>
            ${doshaHTML}
        </div>`;
            }

            function generateReportHTML(response) {
                var ascendantReport = response.ascendantReport.status === 200 ? `
        <div class="col-12">
            <h2 class="font-24 p-3">Ascendant Report</h2>
            <div class="table-responsive table-theme shadow-pink mb-3 p-3">
                <table class="table table-bordered border-pink font-14 mb-0">
                    <thead class="font-13">
                        <tr class="bg-pink color-red font-weight-normal">
                            <th class="cellhead">Aspect</th>
                            <th class="cellhead">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${response.ascendantReport.response.map(ascendant => `
                                <tr><td><strong>Ascendant</strong></td><td>${ascendant.ascendant}</td></tr>
                                <tr><td><strong>Ascendant Lord</strong></td><td>${ascendant.ascendant_lord}</td></tr>
                                <tr><td><strong>Ascendant Lord Location</strong></td><td>${ascendant.ascendant_lord_location} (${ascendant.ascendant_lord_house_location}th house)</td></tr>
                                <tr><td><strong>General Prediction</strong></td><td>${ascendant.general_prediction}</td></tr>
                                <tr><td><strong>Personalized Prediction</strong></td><td>${ascendant.personalised_prediction}</td></tr>
                                <tr><td><strong>Verbal Location</strong></td><td>${ascendant.verbal_location}</td></tr>
                                <tr><td><strong>Ascendant Lord Strength</strong></td><td>${ascendant.ascendant_lord_strength}</td></tr>
                                <tr><td><strong>Symbol</strong></td><td>${ascendant.symbol}</td></tr>
                                <tr><td><strong>Zodiac Characteristics</strong></td><td>${ascendant.zodiac_characteristics}</td></tr>
                                <tr><td><strong>Lucky Gem</strong></td><td>${ascendant.lucky_gem}</td></tr>
                                <tr><td><strong>Day for Fasting</strong></td><td>${ascendant.day_for_fasting}</td></tr>
                                <tr><td><strong>Gayatri Mantra</strong></td><td>${ascendant.gayatri_mantra}</td></tr>
                                <tr><td><strong>Flagship Qualities</strong></td><td>${ascendant.flagship_qualities}</td></tr>
                                <tr><td><strong>Spirituality Advice</strong></td><td>${ascendant.spirituality_advice}</td></tr>
                                <tr><td><strong>Good Qualities</strong></td><td>${ascendant.good_qualities}</td></tr>
                                <tr><td><strong>Bad Qualities</strong></td><td>${ascendant.bad_qualities}</td></tr>
                            `).join('')}
                    </tbody>
                </table>
            </div>
        </div>
    ` : `<p class="text-center">No Ascendant Record Found</p>`;

                var planetReport = Object.keys(response.planetReport).map(planet => {
                    if (response.planetReport[planet].status === 200) {
                        return response.planetReport[planet].response.map(planetDetails => `
                <div class="col-12">
                    <div class="table-responsive table-theme shadow-pink mb-3 p-3">
                        <table class="table table-bordered border-pink font-14 mb-0">
                            <thead class="font-13">
                                <tr class="bg-pink color-red font-weight-normal">
                                    <th class="cellhead">
                                                                        <th class="cellhead">${planet} Report</th>
                                    <th class="cellhead">Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td><strong>Planet Location</strong></td><td>${planetDetails.planet_location} (${planetDetails.planet_native_location}th house)</td></tr>
                                <tr><td><strong>Planet Zodiac</strong></td><td>${planetDetails.planet_zodiac}</td></tr>
                                <tr><td><strong>Zodiac Lord</strong></td><td>${planetDetails.zodiac_lord}</td></tr>
                                <tr><td><strong>Zodiac Lord Location</strong></td><td>${planetDetails.zodiac_lord_location} (${planetDetails.zodiac_lord_house_location}th house)</td></tr>
                                <tr><td><strong>General Prediction</strong></td><td>${planetDetails.general_prediction}</td></tr>
                                <tr><td><strong>Planet Definitions</strong></td><td>${planetDetails.planet_definitions}</td></tr>
                                <tr><td><strong>Gayatri Mantra</strong></td><td>${planetDetails.gayatri_mantra}</td></tr>
                                <tr><td><strong>Qualities Long</strong></td><td>${planetDetails.qualities_long}</td></tr>
                                <tr><td><strong>Qualities Short</strong></td><td>${planetDetails.qualities_short}</td></tr>
                                <tr><td><strong>Affliction</strong></td><td>${planetDetails.affliction}</td></tr>
                                <tr><td><strong>Personalized Prediction</strong></td><td>${planetDetails.personalised_prediction || ''}</td></tr>
                                <tr><td><strong>Verbal Location</strong></td><td>${planetDetails.verbal_location}</td></tr>
                                <tr><td><strong>Planet Zodiac Prediction</strong></td><td>${planetDetails.planet_zodiac_prediction}</td></tr>
                                <tr><td><strong>Character Keywords Positive</strong></td><td>${planetDetails.character_keywords_positive.join(', ')}</td></tr>
                                <tr><td><strong>Character Keywords Negative</strong></td><td>${planetDetails.character_keywords_negative.join(', ')}</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            `).join('');
                    } else {
                        return `<p class="text-center">No ${planet} Record Found</p>`;
                    }
                }).join('');

                return `
        <div class="row">
            ${ascendantReport}
            <div class="col-12 mt-4">
                <h2 class="font-24 p-3">Planet Report</h2>
                ${planetReport}
            </div>
        </div>`;
            }

        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.astrologers.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Desktop\yuvaastro\resources\views/frontend/astrologers/pages/astrologer-chatpage.blade.php ENDPATH**/ ?>