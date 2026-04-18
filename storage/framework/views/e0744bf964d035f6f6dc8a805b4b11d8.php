<?php $__env->startSection('content'); ?>
    <style>
        /* Modern Purple Mockup Redesign for Intake Modal */
        #intake.modal .modal-content {
            border-radius: 24px !important;
            border: none !important;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2) !important;
            overflow: hidden !important;
            background: #fff !important;
        }

        #intake.modal .modal-header {
            background: #613994 !important; /* Primary Purple from Mockup */
            border: none !important;
            padding: 1.2rem 2.5rem !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
        }

        #intake.modal .modal-title {
            font-size: 1.5rem !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            margin-bottom: 0 !important;
        }

        #intake.modal .btn-close-modal {
            background: rgba(255, 255, 255, 0.2) !important;
            border: 1.5px solid rgba(255, 255, 255, 0.4) !important;
            color: #ffffff !important;
            padding: 6px 20px !important;
            border-radius: 30px !important;
            font-weight: 700 !important;
            font-size: 0.9rem !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }

        #intake.modal .btn-close-modal:hover {
            background: rgba(255, 255, 255, 0.3) !important;
            transform: scale(1.05) !important;
        }

     

        #intake.modal .form-group label {
            font-weight: 700 !important;
            color: #333 !important;
            font-size: 1rem !important;
            margin-bottom: 10px !important;
            display: block !important;
        }

        #intake.modal .form-control {
            height: 52px !important;
            border-radius: 16px !important;
            border: 1.5px solid #eaeaea !important;
            font-size: 1rem !important;
            color: #444 !important;
            padding: 0 20px !important;
            transition: all 0.3s !important;
            background-color: #fff !important;
            box-shadow: none !important;
        }

        #intake.modal .form-control:focus {
            border-color: #613994 !important;
            box-shadow: 0 0 0 4px rgba(97, 57, 148, 0.1) !important;
        }

        #intake.modal .country-code-container {
            display: flex !important;
            border: 1.5px solid #eaeaea !important;
            border-radius: 16px !important;
            overflow: hidden !important;
            background: #fff !important;
            height: 52px !important;
        }

        #intake.modal .country-code-container select {
            border: none !important;
            border-right: 1px solid #eee !important;
            border-radius: 0 !important;
            width: 90px !important;
            background: #fcfcfc !important;
            font-weight: 600 !important;
            height: 100% !important;
        }

        #intake.modal .country-code-container input {
            border: none !important;
            flex: 1 !important;
            font-weight: 500 !important;
            height: 100% !important;
        }

        /* Duration Chips Styling */
        #intake.modal .duration-chips {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 12px !important;
            margin-top: 15px !important;
        }

        #intake.modal .duration-chips label.btn {
            border: 2px solid #ffcc29 !important; /* Yellow Border from Mockup */
            background: #fff !important;
            color: #333 !important;
            border-radius: 30px !important;
            padding: 10px 24px !important;
            font-size: 0.9rem !important;
            font-weight: 700 !important;
            margin: 0 !important;
            cursor: pointer !important;
            transition: all 0.3s ease !important;
            flex: 0 0 auto !important;
            text-align: center !important;
            box-shadow: none !important;
        }

        #intake.modal .duration-chips label.btn:hover {
            background: #ffcc29 !important;
            color: #000 !important;
        }

        #intake.modal .duration-chips label.btn.active {
            background: #ffcc29 !important;
            border-color: #ffcc29 !important;
            color: #000 !important;
            box-shadow: 0 4px 15px rgba(255, 204, 41, 0.3) !important;
        }

        #intake.modal .duration-chips label.btn input {
            display: none !important;
        }

        #intake.modal .modal-dialog {
            max-width: 850px !important;
            top:5.5rem !important;
        }

        #intake.modal .col-md-6 {
            padding-bottom: 5px !important;
        }

        #intake.modal .form-group {
            margin-bottom: 0.8rem !important;
        }

        /* Action Buttons */
        #intake.modal #intakeBtn {
            background: #613994 !important; /* Theme Purple */
            border: none !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            font-size: 1.1rem !important;
            padding: 16px !important;
            border-radius: 20px !important;
            transition: all 0.3s !important;
            width: 100% !important;
            margin-top: 2rem !important;
            box-shadow: 0 8px 25px rgba(97, 57, 148, 0.3) !important;
            display: block !important;
        }

        #intake.modal #intakeBtn:hover {
            background: #4e2e77 !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 12px 30px rgba(97, 57, 148, 0.4) !important;
        }
    </style>

<?php
$countries = DB::table('countries')
->orderByRaw("CASE WHEN phonecode = 91 THEN 0 ELSE 1 END")
->get();


use Symfony\Component\HttpFoundation\Session\Session;
$session = new Session();
$token = $session->get('token');

?>

<script>
    var isAuthenticated = <?php echo json_encode(authcheck() ? true : false, 15, 512) ?>;
</script>

<style>


    .call-list-page {
        --call-card-bg: #ffffff;
        --call-border: rgba(76, 44, 112, 0.12);
        --call-shadow: 0 10px 28px rgba(44, 19, 68, 0.12);
        --call-soft-text: #6d6878;
        --call-accent: var(--theme-purple-dark);
        --call-gold: #f1c644;
        width: 100%;
        max-width: 100%;    
        overflow-x: hidden;
    }


    .call-list-page .astroway-breadcrumb,
    .call-list-page .expert-search-section,
    .call-list-page #expert-list {
        width: 100%;
        max-width: 100%;
        overflow-x: hidden;
    }

    .call-list-page .container,
    .call-list-page .container-fluid {
        width: 100%;
        max-width: 100%;
        padding-left: 15px;
        padding-right: 15px;
    }

    .call-list-page .row {
        margin-left: 0;
        margin-right: 0;
    }

    .call-list-page .expert-search-form {
        background: linear-gradient(135deg, var(--theme-purple-dark) 0%, #4a2871 100%);
        border-radius: 22px;
        padding: 1rem 1.1rem;
        box-shadow: 0 20px 40px rgba(46, 16, 70, 0.18);
    }

    .call-list-page .expert-search-form .round {
        gap: 12px;
    }

    .call-list-page .expert-search-form .bg-white,
    .call-list-page .expert-search-form .form-control,
    .call-list-page .expert-search-form select {
        border-radius: 14px !important;
        border: 1px solid rgba(255, 255, 255, 0.2);
        min-height: 48px;
    }

    .call-list-page .expert-search-form h1,
    .call-list-page .expert-search-form #searchIcon,
    .call-list-page .expert-search-form #closeIcon {
        color: #fff;
    }

    .call-list-page .search-box {
        position: relative;
    }

    .call-list-page .search-box .search-btn {
        position: absolute;
        top: 50%;
        right: 8px;
        transform: translateY(-50%);
        border-radius: 10px;
        background: var(--theme-purple-dark);
        color: #fff;
        min-width: 40px;
        min-height: 40px;
    }

    .call-list-page .expert-search-section-height {
        min-height: 60vh;

    }

    .call-list-page #expert-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
        gap: 1.2rem;
        align-items: stretch;
    }

    .call-list-page .call-astrologer-card {
        position: relative;
        border-radius: 28px;
        border: 1px solid rgba(90, 50, 163, 0.1);
        background: #fff;
        box-shadow: 0 14px 32px rgba(30, 12, 56, 0.08);
        padding: 1.5rem;
        margin-bottom: 0;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        height: 100%;
    }

    .call-list-page .call-astrologer-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 18px 40px rgba(90, 50, 163, 0.14);
    }

    .call-list-page .call-card-link {
        display: block;
        color: inherit;
        text-decoration: none;
    }

    .call-list-page .call-card-header {
        display: flex;
        align-items: flex-start;
        gap: 1.25rem;
    }

    .call-list-page .call-card-avatar {
        width: 86px;
        min-width: 86px;
        text-align: center;
    }

    .call-list-page .call-card-avatar img {
        width: 82px;
        height: 82px;
        object-fit: cover;
        border: 4px solid rgba(255, 255, 255, 0.96);
        box-shadow: 0 10px 24px rgba(90, 50, 163, 0.16);
        border-radius: 50%;
    }

    .call-list-page .call-card-body {
        flex: 1;
        min-width: 0;
    }

    .call-list-page .call-card-title {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        margin-bottom: 0.55rem;
        line-height: 1.25;
        font-weight: 800;
        color: #1f1b25 !important;
        font-size: 1.35rem;
    }

    .call-list-page .call-card-title svg {
        flex-shrink: 0;
    }

    .call-list-page .call-card-meta {
        display: block;
        margin-bottom: 0.45rem;
        line-height: 1.35;
        color: #4e5564 !important;
        font-size: 14px;
    }

    .call-list-page .call-card-price {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
        margin-top: 0.7rem;
        color: #1f1b25 !important;
        font-weight: 700;
        font-size: 16px;
    }

    .call-list-page .call-card-price .exprt-price {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }

    .call-list-page .call-card-price .free-badge {
        border-radius: 999px;
        background: rgba(255, 95, 126, 0.12);
        padding: 0.2rem 0.55rem;
        font-size: 11px;
        font-weight: 700;
    }

    .call-list-page .call-card-status {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.28rem;
        width: 100%;
        margin-top: -0.45rem;
    }

    .call-list-page .call-sponsored-badge {
        top: 12px;
        left: 14px;
        z-index: 2;
        background: linear-gradient(135deg, var(--theme-purple-dark), #7d54b1);
        border-radius: 999px;
        padding: 0.28rem 0.7rem;
        letter-spacing: 0.04em;
    }

    .call-list-page .call-card-footer {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        margin: 1rem;
        padding-top: 1rem;
        border-top: 1px dashed rgba(90, 50, 163, 0.18);
    }

    .call-list-page .call-card-rating {
        display: flex;
        flex: 1;
        min-width: 0;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        width: auto;
    }

    .call-list-page .call-card-rating .rating-value {
        color: #ffbc00;
        font-size: 15px;
        font-weight: 700;
    }

    .call-list-page .call-card-rating .call-sessions {
        color: var(--call-soft-text) !important;
        font-size: 12px;
    }

    .call-list-page .call-card-actions {
        display: flex;
        gap: 0.4rem;
        flex: 1.5;
        min-width: 0;
        margin-top: 0;
        align-items: center;
        justify-content: flex-end;
    }

    .call-list-page .call-card-actions .btn-call {
        width: 100%;
        margin-top: 0;
        min-width: 0;
        height: 42px;
        font-size: 14px !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px !important;
        border: 0 !important;
        background:  #2a1c40 !important;
        color: #fff !important;
        box-shadow: 0 10px 20px rgba(90, 50, 163, 0.2) !important;
    }

    .call-list-page .call-astrologer-card .btn {
        min-width: 0;
    }

    .call-list-page .call-card-actions .btn-call.disabled,
    .call-list-page .call-card-actions .btn-call[disabled] {
        background: var(--theme-purple-dark) !important;
        color: #fff !important;
        box-shadow: none !important;
    }

    .call-list-page .call-astrologer-card > a {
        display: block;
    }

    .call-list-page .call-astrologer-card ul.list-unstyled {
        align-items: flex-start;
        gap: 1rem;
    }

    .call-list-page .psychic-presence {
        width: 92px;
        min-width: 92px;
        text-align: center;
    }

    .call-list-page .must-try-badge {
        top: 12px;
        left: 14px;
        z-index: 2;
        background: linear-gradient(135deg, var(--theme-purple-dark), #7d54b1);
        border-radius: 999px;
        padding: 0.28rem 0.7rem;
        letter-spacing: 0.04em;
    }

    .call-list-page .psyich-img img {
        width: 82px;
        height: 82px;
        object-fit: cover;
        border: 2px solid var(--call-gold);
        box-shadow: 0 8px 18px rgba(63, 29, 92, 0.14);
    }

    .call-list-page .status-badge-txt {
        margin-top: 0.35rem;
        font-size: 12px;
        font-weight: 700;
    }

    .call-list-page .status-badge.specific-Clr-Online,
    .call-list-page .status-badge.specific-Clr-Busy,
    .call-list-page .status-badge.specific-Clr-Offline {
        box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.94);
    }

    .call-list-page .status-badge-txt.text-center {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 10px;
        border-radius: 20px;
        box-shadow: 0 8px 14px rgba(0, 0, 0, 0.06);
    }

    .call-list-page .specific-Clr-Online.status-badge-txt {
        background: rgba(40, 167, 69, 0.1);
    }

    .call-list-page .specific-Clr-Busy.status-badge-txt {
        background: rgba(220, 53, 69, 0.1);
    }

    .call-list-page .specific-Clr-Offline.status-badge-txt {
        background: rgba(108, 117, 125, 0.1);
    }

    .call-list-page .w-100.color-black {
        min-width: 0;
    }

    .call-list-page .color-black.font-weight-bold,
    .call-list-page .psy-review-section span,
    .call-list-page .exprt-price {
        color: #1f1b25 !important;
    }

    .call-list-page .exp-language,
    .call-list-page .font-13.d-block,
    .call-list-page .psy-review-section div:last-child span {
        color: var(--call-soft-text) !important;
    }

    .call-list-page .color-black.font-weight-bold.font16 {
        display: flex !important;
        align-items: center;
        gap: 0.35rem;
        margin-bottom: 0.25rem !important;
        line-height: 1.2;
    }

    .call-list-page .color-black.font-weight-bold.font16 svg {
        flex-shrink: 0;
    }

    .call-list-page .w-100.color-black .font-13 {
        margin-bottom: 0.2rem;
        line-height: 1.35;
    }

    .call-list-page .exprt-price {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-weight: 700;
    }

    .call-list-page .font-weight-semi-bold.d-flex {
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
        margin-top: 0.4rem;
    }

    .call-list-page .free-badge {
        border-radius: 999px;
        background: rgba(255, 95, 126, 0.12);
        padding: 0.2rem 0.55rem;
        font-size: 11px;
        font-weight: 700;
    }

    .call-list-page .d-flex.align-items-end.position-relative {
        margin-top: 0.55rem;
        padding-top: 0.35rem;
        border-top: 0;
    }

    .call-list-page .d-flex.align-items-end.position-relative > .d-block {
        width: 100%;
    }

    .call-list-page .d-flex.align-items-end.position-relative .row {
        align-items: end;
    }

    .call-list-page .psy-review-section {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }

    .call-list-page .psy-review-section > div:last-child {
        text-align: right;
    }

    .call-list-page .responsiveCallBtn,
    .call-list-page .responsiveVideoBtn {
        margin-top: 0.65rem !important;
    }

    .call-list-page .btn-call {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        border-radius: 12px;
        border: 1px solid rgba(76, 44, 112, 0.28);
        min-height: 40px;
        font-size: 13px !important;
        font-weight: 700;
        margin-top: 10px;
        line-height: 1;
        box-shadow: none;
        transition: transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
    }

    .call-list-page .btn-audio-call {
        background: rgba(103, 66, 148, 0.08);
        color: var(--theme-purple-dark) !important;
        border-color: rgba(76, 44, 112, 0.22);
    }

    .call-list-page .btn-video-call {
        background: var(--theme-purple-dark);
        color: #fff !important;
        border-color: var(--theme-purple-dark);
    }

    .call-list-page .btn-audio-call:hover,
    .call-list-page .btn-video-call:hover {
        transform: translateY(-1px);
    }

    .call-list-page .btn-call.disabled,
    .call-list-page .btn-call[style*="Offline"],
    .call-list-page .btn-call[style*="Busy"] {
        box-shadow: none;
        background: #f1eef6 !important;
        color: #8a8396 !important;
        border-color: #e0dbe8 !important;
    }

    .call-list-page .btn-call i {
        font-size: 14px;
    }

    .call-list-page .filled-star {
        color: var(--call-gold);
    }

    .call-list-page .empty-star {
        color: #d6d0de;
    }

    .call-list-page .btn-load-more {
        border: 0;
        border-radius: 999px;
        background: linear-gradient(135deg, var(--theme-purple-dark) 0%, #6f43a2 100%);
        color: #fff;
        padding: 0.85rem 1.6rem;
        box-shadow: 0 16px 32px rgba(46, 16, 70, 0.18);
    }

    .call-list-page #callintake .modal-content {
        border: 0;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 28px 60px rgba(40, 14, 61, 0.22);
    }

    .call-list-page #callintake .modal-dialog {
        max-width: 760px;
        margin: 1rem auto;
        padding: 0 0.35rem;
    }

    .call-list-page #callintake .modal-header {
        background: linear-gradient(135deg, var(--theme-purple-dark) 0%, #5b3487 100%);
        color: #fff;
        align-items: center;
        justify-content: space-between;
        padding: 1.15rem 1.25rem 1rem;
        border-bottom: 0;
    }

    .call-list-page #callintake .modal-title {
        margin: 0;
        font-size: 1.15rem;
        letter-spacing: 0.01em;
    }

    .call-list-page #callintake .modal-header .btn-primary {
        min-width: 88px;
        min-height: 40px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        border-color: rgba(255, 255, 255, 0.18);
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        box-shadow: none;
    }

    .call-list-page #callintake .modal-body {
        padding: 0;
        background: linear-gradient(180deg, #fbf8ff 0%, #ffffff 100%);
    }

    .call-list-page #callintake .body {
        border-radius: 0 0 24px 24px;
    }

    .call-list-page #callintake form#callintakeForm {
        padding: 1.15rem 1.15rem 0 !important;
    }

    .call-list-page #callintake .form-group label,
    .call-list-page #callintake label {
        margin-bottom: 0.45rem;
        color: #352646;
        font-size: 13px;
        font-weight: 700;
    }

    .call-list-page #callintake .form-control,
    .call-list-page #callintake .select2-container--default .select2-selection--single,
    .call-list-page #callintake .country-dropdown-container {
        min-height: 48px;
        border-radius: 14px !important;
    }

    .call-list-page #callintake input.form-control,
    .call-list-page #callintake select.form-control {
        border: 1px solid rgba(91, 43, 134, 0.14);
        box-shadow: none !important;
        font-size: 14px;
        color: #2f243d;
        background: #fff;
    }

    .call-list-page #callintake .form-control:focus,
    .call-list-page #callintake .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: rgba(91, 43, 134, 0.34) !important;
        box-shadow: 0 0 0 4px rgba(91, 43, 134, 0.08) !important;
    }

    .call-list-page #callintake .country-dropdown-container {
        display: flex;
        align-items: stretch;
        overflow: hidden;
        border: 1px solid rgba(91, 43, 134, 0.14) !important;
        border-radius: 14px !important;
        background: #fff;
    }

    .call-list-page #callintake .country-dropdown-container .form-control,
    .call-list-page #callintake .country-dropdown-container .select2-container--default .select2-selection--single {
        min-height: 46px;
        border: 0 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        background: transparent;
    }

    .call-list-page #callintake .country-dropdown-container select {
        flex: 0 0 92px;
        max-width: 92px;
        width: 92px !important;
        padding-left: 0.35rem;
        padding-right: 1.4rem;
        border-right: 1px solid rgba(91, 43, 134, 0.12) !important;
        text-align: center;
        text-align-last: center;
        font-size: 13px !important;
        font-weight: 700;
    }

    .call-list-page #callintake .country-dropdown-container .select2-container {
        flex: 0 0 92px !important;
        max-width: 92px !important;
        width: 92px !important;
    }

    .call-list-page #callintake .country-dropdown-container .select2-container--default .select2-selection--single {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
    }

    .call-list-page #callintake .country-dropdown-container .select2-container--default .select2-selection__rendered {
        padding-left: 0 !important;
        padding-right: 18px !important;
        text-align: center;
        font-size: 13px !important;
        font-weight: 700;
        line-height: 46px !important;
    }

    .call-list-page #callintake .country-dropdown-container input {
        flex: 1 1 auto;
        width: 100% !important;
        min-width: 0;
        border: 0 !important;
        padding-left: 0.85rem;
    }

    .call-list-page #callintake .btn-group-toggle {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
        margin-top: 0.55rem;
    }

    .call-list-page #callintake .btn-group-toggle .btn-info,
    .call-list-page #callintake .btn-group-toggle .btn-light {
        border-radius: 999px;
        min-width: 88px;
        padding: 0.7rem 1rem;
        border: 1px solid rgba(91, 43, 134, 0.18);
        background: #fff !important;
        color: #4a3560;
        font-size: 13px;
        font-weight: 700;
        box-shadow: none;
    }

    .call-list-page #callintake .btn-group-toggle .btn-info.active,
    .call-list-page #callintake .btn-group-toggle .btn-info:hover,
    .call-list-page #callintake .btn-group-toggle .btn-info:focus,
    .call-list-page #callintake .btn-group-toggle .btn-light.active,
    .call-list-page #callintake .btn-group-toggle .btn-light:hover,
    .call-list-page #callintake .btn-group-toggle .btn-light:focus {
        background: var(--theme-purple-dark) !important;
        border-color: var(--theme-purple-dark);
        color: #fff;
        box-shadow: 0 14px 28px rgba(91, 43, 134, 0.16);
    }

    .call-list-page #callintake .btn-group-toggle .btn-info input,
    .call-list-page #callintake .btn-group-toggle .btn-light input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .call-list-page #callintake #scheduleFields {
        margin: 0;
        padding-top: 0.5rem !important;
    }

    .call-list-page #callintake .row > .col-12.col-md-12.py-3,
    .call-list-page #callintake .row > .col-12.py-3 {
        padding-top: 0.5rem !important;
    }

    .call-list-page #callintake #callloaderintakeBtn,
    .call-list-page #callintake #callintakeBtn {
        min-height: 50px;
        border-radius: 16px;
        font-size: 15px;
        font-weight: 700;
        letter-spacing: 0.01em;
        box-shadow: 0 16px 28px rgba(91, 43, 134, 0.18);
    }

    .call-list-page #callintake #callloaderintakeBtn,
    .call-list-page #callintake #callintakeBtn,
    .call-list-page #callintake #callloaderintakeBtn:hover,
    .call-list-page #callintake #callintakeBtn:hover {
        background: var(--theme-purple-dark);
        border-color: var(--theme-purple-dark);
        color: #fff;
    }

    .call-list-page #callintake .spinner-border {
        width: 1rem;
        height: 1rem;
    }

    @media (min-width: 992px) {
        .call-list-page #expert-list {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 767px) {
        .call-list-page #expert-list {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .call-list-page .expert-search-form {
            border-radius: 18px;
            padding: 0.9rem;
        }

        .call-list-page .call-astrologer-card {
            border-radius: 20px;
            padding: 1.1rem;
        }

        .call-list-page .call-astrologer-card ul.list-unstyled {
            gap: 0.85rem;
        }

        .call-list-page .psychic-presence {
            width: 74px;
            min-width: 74px;
        }

        .call-list-page .psyich-img img {
            width: 70px;
            height: 70px;
        }

        .call-list-page .call-card-status {
            margin-top: 0.35rem;
        }

        .call-list-page .psy-review-section {
            flex-direction: column;
            align-items: flex-start;
        }

        .call-list-page .psy-review-section > div:last-child {
            text-align: left;
        }

        .call-list-page .btn-call {
            min-height: 44px;
            font-size: 12px !important;
        }

        .call-list-page #callintake .modal-dialog {
            max-width: 96%;
            margin: 0.75rem auto;
        }

        .call-list-page #callintake .modal-content {
            border-radius: 18px;
        }

        .call-list-page #callintake .modal-header {
            padding: 1rem 1rem 0.9rem;
        }

        .call-list-page #callintake .modal-title {
            font-size: 1rem;
        }

        .call-list-page #callintake form#callintakeForm {
            padding: 0.95rem 0.95rem 0 !important;
        }

        .call-list-page #callintake .country-dropdown-container {
            flex-direction: row;
        }

        .call-list-page #callintake .country-dropdown-container select {
            flex: 0 0 88px;
            max-width: 88px;
            width: 88px !important;
        }

        .call-list-page #callintake .country-dropdown-container .select2-container {
            flex: 0 0 88px !important;
            max-width: 88px !important;
            width: 88px !important;
        }

        .call-list-page #callintake .btn-group-toggle .btn-info,
        .call-list-page #callintake .btn-group-toggle .btn-light {
            min-width: 82px;
            padding: 0.65rem 0.8rem;
        }

        .call-list-page #callintake .form-group label,
        .call-list-page #callintake label {
            font-size: 12px;
        }

        .call-list-page #callintake .form-control,
        .call-list-page #callintake .select2-container--default .select2-selection--single,
        .call-list-page #callintake .country-dropdown-container {
            min-height: 44px;
        }

        .call-list-page #callintake input.form-control,
        .call-list-page #callintake select.form-control,
        .call-list-page #callintake .select2-container--default .select2-selection--single {
            font-size: 13px !important;
        }

        .call-list-page #callintake .country-dropdown-container .select2-container--default .select2-selection__rendered {
            font-size: 13px !important;
        }

        .call-list-page #callintake #callloaderintakeBtn,
        .call-list-page #callintake #callintakeBtn {
            min-height: 46px;
            font-size: 14px;
        }
    }

    @media (max-width: 575px) {
        .call-list-page .call-card-header {
            align-items: flex-start;
        }

        .call-list-page .call-card-footer {
            flex-direction: column;
            align-items: stretch;
            gap: 0.75rem;
        }

        .call-list-page .call-card-avatar {
            width: 74px;
            min-width: 74px;
            text-align: center;
        }

        .call-list-page .call-card-title {
            font-size: 1.02rem;
        }

        .call-list-page .call-card-actions {
            grid-template-columns: 1fr;
            width: 100%;
            min-width: 0;
        }

        .call-list-page .call-card-status {
            margin-top: 0.45rem;
        }

        .call-list-page .status-badge.specific-Clr-Online,
        .call-list-page .status-badge.specific-Clr-Busy,
        .call-list-page .status-badge.specific-Clr-Offline {
            position: static;
            display: block;
            margin: 0 auto;
        }

        .call-list-page .status-badge-txt.text-center {
            padding: 3px 8px;
            min-height: auto;
        }

        .call-list-page #callintake .modal-header {
            flex-direction: column;
        }

        .call-list-page #callintake .modal-header .btn-primary {
            width: 100%;
        }

        .call-list-page #callintake .country-dropdown-container {
            display: flex;
            flex-direction: row;
            flex-wrap: nowrap;
            align-items: stretch;
        }

        .call-list-page #callintake .country-dropdown-container select {
            flex: 0 0 74px;
            max-width: 74px;
            width: 74px !important;
            border-right: 1px solid rgba(91, 43, 134, 0.12) !important;
            border-bottom: 0 !important;
        }

        .call-list-page #callintake .country-dropdown-container .select2-container {
            flex: 0 0 74px !important;
            max-width: 74px !important;
            width: 74px !important;
        }

        .call-list-page #callintake .country-dropdown-container input {
            flex: 1 1 auto;
            width: 1% !important;
            min-width: 0;
        }

        .call-list-page #callintake .btn-group-toggle .btn-info,
        .call-list-page #callintake .btn-group-toggle .btn-light {
            min-width: 100%;
            flex: 1 1 100%;
        }

        .call-list-page #callintake .modal-dialog {
            margin: 0.45rem auto;
            padding: 0.2rem;
            max-width: 850px !important;
        }

        .call-list-page #callintake .modal-content {
            border-radius: 16px;
        }

        .call-list-page #callintake .modal-header {
            padding: 0.85rem 0.85rem 0.75rem;
        }

        .call-list-page #callintake .modal-title {
            font-size: 0.95rem;
        }

        .call-list-page #callintake form#callintakeForm {
            padding: 0.8rem 0.8rem 0 !important;
        }

        .call-list-page #callintake .row > [class*="col-"] {
            padding-top: 0.35rem !important;
            padding-bottom: 0.35rem !important;
        }

        .call-list-page #callintake .form-group label,
        .call-list-page #callintake label {
            font-size: 0.8rem;
        }

        .call-list-page #callintake .form-control,
        .call-list-page #callintake .select2-container--default .select2-selection--single,
        .call-list-page #callintake .country-dropdown-container {
            min-height: 40px;
        }

        .call-list-page #callintake input.form-control,
        .call-list-page #callintake select.form-control,
        .call-list-page #callintake .select2-container--default .select2-selection--single,
        .call-list-page #callintake .country-dropdown-container .select2-container--default .select2-selection__rendered {
            font-size: 12px !important;
        }

        .call-list-page #callintake #callloaderintakeBtn,
        .call-list-page #callintake #callintakeBtn {
            min-height: 42px;
            font-size: 13px;
            border-radius: 14px;
        }
    }
</style>
<div class="call-list-page">
<!-- <div class="pt-1 pb-1 bg-red d-none d-md-block astroway-breadcrumb">
    <div class="container">
        <div class="row afterLoginDisplay">
            <div class="col-md-12 d-flex align-items-center">

                <span style="text-transform: capitalize; ">
                    <span class="text-white breadcrumbs">
                        <a href="<?php echo e(route('front.home')); ?>" style="color:white;text-decoration:none">
                            <i class="fa fa-home font-18"></i>
                        </a>
                        <i class="fa fa-chevron-right"></i> <span class="breadcrumbtext">Talk To <?php echo e(ucfirst($professionTitle)); ?></span>
                    </span>
                </span>

            </div>
        </div>
    </div>
</div> -->




<div class="modal fade rounded mt-2 mt-md-5 " id="callintake" tabindex="-1" role="dialog"
    aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">

                <h4 class="modal-title font-weight-bold">
                    Birth Details
                </h4>
                <button type="button" class="btn btn-sm btn-primary" data-dismiss="modal">Close</button>
                <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
            </div>
            <div class="modal-body pt-0 pb-0">
                <div class="bg-white body">
                    <div class="row ">

                        <div class="col-lg-12 col-12 ">
                            <div class="mb-3 ">

                                <form class="px-3 font-14" method="get" action="javascript:void(0)" id="callintakeForm" onsubmit="return false;">

                                    <?php if(authcheck()): ?>
                                    <input type="hidden" name="userId" value="<?php echo e(authcheck()['id']); ?>">
                                    <?php endif; ?>

                                    <input type="hidden" name="call_type" id="call_type" value="">
                                    <input type="hidden" name="astrocharge" id="astrocharge" value="">
                                    <input type="hidden" name="astrologerId" id="astroId" value="">

                                    <div class="row">
                                        <div class="col-12 col-md-6 py-2">
                                            <div class="form-group mb-0">
                                                <label for="Name">Name<span class="color-red">*</span></label>
                                                <input class="form-control border-pink matchInTxt shadow-none"
                                                    id="Name" name="name" placeholder="Enter Name"
                                                    type="text"
                                                    value="<?php echo e($getIntakeForm['recordList'][0]['name'] ?? ''); ?>"
                                                    pattern="^[a-zA-Z\s]{2,50}$"
                                                    title="Name should contain only letters and be between 2 and 50 characters long."
                                                    required
                                                    oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 py-2">
                                            <label for="profileImage">Contact No*</label>
                                            <div class="d-flex inputform country-dropdown-container" style="border: 1px solid #ddd; border-radius: 4px; overflow: hidden;">
                                                <!-- Country Code Dropdown -->
                                                <select class="form-control select2" id="countryCode1" name="countryCode" style="border: none; border-right: 1px solid #ddd; border-radius: 0; width: 20%;">
                                                    <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option data-country="in" value="<?php echo e($getIntakeForm['recordList'][0]['countryCode'] ?? $country->phonecode); ?>" data-ucname="India">
                                                        +<?php echo e($country->phonecode); ?> <?php echo e($country->iso); ?>

                                                    </option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                                <!-- Mobile Number Input -->
                                                <input class="form-control mobilenumber text-box single-line" id="contact" maxlength="12"
                                                    name="phoneNumber" type="number"
                                                    value="<?php echo e($getIntakeForm['recordList'][0]['phoneNumber'] ?? ''); ?>"
                                                    style="border: none; border-radius: 0; width: 130%;" required>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 py-2">
                                            <div class="form-group">
                                                <label for="Gender">Gender <span class="color-red">*</span></label>
                                                <select class="form-control" id="Gender" name="gender" required>
                                                    <option value="Male" <?php echo e(isset($getIntakeForm['recordList'][0]['gender']) && $getIntakeForm['recordList'][0]['gender'] == 'Male' ? 'selected' : ''); ?>>Male</option>
                                                    <option value="Female" <?php echo e(isset($getIntakeForm['recordList'][0]['gender']) && $getIntakeForm['recordList'][0]['gender'] == 'Female' ? 'selected' : ''); ?>>Female</option>
                                                    <option value="Other" <?php echo e(isset($getIntakeForm['recordList'][0]['gender']) && $getIntakeForm['recordList'][0]['gender'] == 'Other' ? 'selected' : ''); ?>>Other</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 py-2">
                                            <div class="form-group mb-0">
                                                <label for="BirthDate">Birthdate<span class="color-red">*</span></label>
                                                <input class="form-control border-pink matchInTxt shadow-none"
                                                    id="BirthDate" name="birthDate" placeholder="Enter Birthdate"
                                                    type="date"
                                                    value="<?php echo e(isset($getIntakeForm['recordList'][0]['birthDate']) ? date('Y-m-d', strtotime($getIntakeForm['recordList'][0]['birthDate'])) : ''); ?>" required>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 py-2">
                                            <div class="form-group mb-0">
                                                <label for="BirthTime">Birthtime</label>
                                                <input class="form-control border-pink matchInTxt shadow-none"
                                                    id="BirthTime" name="birthTime" placeholder="Enter Birthtime"
                                                    type="time"
                                                    value="<?php echo e($getIntakeForm['recordList'][0]['birthTime'] ?? ''); ?>">
                                            </div>
                                        </div>

                                        <input type="hidden" id="latitude" name="latitude" value="<?php echo e($getIntakeForm['recordList'][0]['latitude'] ?? ''); ?>">
                                        <input type="hidden" id="longitude" name="longitude" value="<?php echo e($getIntakeForm['recordList'][0]['longitude'] ?? ''); ?>">
                                        <input type="hidden" id="timezone" name="timezone" value="<?php echo e($getIntakeForm['recordList'][0]['timezone'] ?? '5.5'); ?>">

                                        <div class="col-12 col-md-6 py-2">
                                            <div class="form-group mb-0">
                                                <label for="BirthPlace">Birthplace<span class="color-red">*</span></label>
                                                <input class="form-control border-pink matchInTxt shadow-none"
                                                    id="BirthPlace" name="birthPlace" placeholder="Enter Birthplace"
                                                    type="text"
                                                    value="<?php echo e($getIntakeForm['recordList'][0]['birthPlace'] ?? ''); ?>" required>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 py-2">
                                            <div class="form-group mb-0">
                                                <label for="MaritalStatus">Marital Status<span class="color-red">*</span></label>
                                                <select class="form-control" id="MaritalStatus" name="maritalStatus" required>
                                                    <option value="Single" <?php echo e(isset($getIntakeForm['recordList'][0]['maritalStatus']) && $getIntakeForm['recordList'][0]['maritalStatus'] == 'Single' ? 'selected' : ''); ?>>Single</option>
                                                    <option value="Married" <?php echo e(isset($getIntakeForm['recordList'][0]['maritalStatus']) && $getIntakeForm['recordList'][0]['maritalStatus'] == 'Married' ? 'selected' : ''); ?>>Married</option>
                                                    <option value="Divorced" <?php echo e(isset($getIntakeForm['recordList'][0]['maritalStatus']) && $getIntakeForm['recordList'][0]['maritalStatus'] == 'Divorced' ? 'selected' : ''); ?>>Divorced</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 py-2">
                                            <div class="form-group mb-0">
                                                <label for="Occupation">Occupation</label>
                                                <input class="form-control border-pink matchInTxt shadow-none"
                                                    id="Occupation" name="occupation" placeholder="Enter Occupation"
                                                    type="text"
                                                    value="<?php echo e($getIntakeForm['recordList'][0]['occupation'] ?? ''); ?>">
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 py-2">
                                            <div class="form-group mb-0">
                                                <label for="TopicOfConcern">Topic Of Concern</label>
                                                <input class="form-control border-pink matchInTxt shadow-none"
                                                    id="TopicOfConcern" name="topicOfConcern"
                                                    placeholder="Enter Topic Of Concern" type="text"
                                                    value="<?php echo e($getIntakeForm['recordList'][0]['topicOfConcern'] ?? ''); ?>">
                                            </div>
                                        </div>

                                        <?php if(authcheck()): ?>
                                        <?php if($isFreeAvailable == false): ?>
                                        <input type="hidden" name="isFreeSession" value="0">
                                        <div class="col-12 py-3">
                                            <div class="form-group mb-0">
                                                <label>Select Time You want to call<span class="color-red">*</span></label><br>
                                                <div class="btn-group-toggle" data-toggle="buttons">
                                                    <label class="btn btn-info btn-sm mt-2">
                                                        <input type="radio" name="call_duration" value="60" required> 1 mins
                                                    </label>
                                                    <label class="btn btn-info btn-sm mt-2">
                                                        <input type="radio" name="call_duration" value="300" required> 5 mins
                                                    </label>
                                                    <label class="btn btn-info btn-sm mt-2">
                                                        <input type="radio" name="call_duration" value="600" required> 10 mins
                                                    </label>
                                                    <label class="btn btn-info btn-sm mt-2">
                                                        <input type="radio" name="call_duration" value="900" required> 15 mins
                                                    </label>
                                                    <label class="btn btn-info btn-sm mt-2">
                                                        <input type="radio" name="call_duration" value="1200" required> 20 mins
                                                    </label>
                                                    <label class="btn btn-info btn-sm mt-2">
                                                        <input type="radio" name="call_duration" value="1500" required> 25 mins
                                                    </label>
                                                    <label class="btn btn-info btn-sm mt-2">
                                                        <input type="radio" name="call_duration" value="1800" required> 30 mins
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <?php else: ?>
                                        <input type="hidden" name="call_duration" value="<?php echo e($getIntakeForm['default_time']); ?>">
                                        <input type="hidden" name="isFreeSession" value="1">
                                        <?php endif; ?>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Call Mode -->
                                    <div class="col-12 py-3">
                                        <div class="form-group mb-0">
                                            <label>Call Mode <span class="color-red">*</span></label><br>
                                            <div class="btn-group-toggle" data-toggle="buttons">
                                                <!--<label id="instantBtn" class="btn btn-light btn-sm mt-2 active">-->
                                                <!--    <input type="radio" name="IsSchedule" value="0" checked-->
                                                <!--        onclick="toggleSchedule(false)"> Instant Call-->
                                                <!--</label>-->
                                                <label id="scheduleBtn" class="btn btn-light btn-sm mt-2">
                                                    <input type="radio" name="IsSchedule" value="1"
                                                        onclick="toggleSchedule(true)"> Schedule Appointment
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Schedule Fields -->
                                    <div id="scheduleFields" class="col-12 row py-3" style="display:none;">
                                        <div class="col-12 col-md-6 py-2">
                                            <div class="form-group mb-0">
                                                <label for="schedule_date">Schedule Date<span class="color-red">*</span></label>
                                                <input type="date" class="form-control" id="schedule_date" name="schedule_date">
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 py-2">
                                            <div class="form-group mb-0">
                                                <label for="schedule_time">Schedule Time<span class="color-red">*</span></label>
                                                <input type="time" class="form-control" id="schedule_time" name="schedule_time">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Submit Buttons -->
                                    <div class="col-12 col-md-12 py-3">
                                        <div class="row">
                                            <div class="col-12 pt-md-3 text-center mt-2">
                                                <button class="font-weight-bold ml-0 w-100 btn btn-chat"
                                                    id="callloaderintakeBtn" type="button" style="display:none;" disabled>
                                                    <span class="spinner-border spinner-border-sm" role="status"
                                                        aria-hidden="true"></span> Loading...
                                                </button>
                                                <button type="submit" class="btn btn-block btn-chat px-4 px-md-5 mb-2"
                                                    id="callintakeBtn">Start Call</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>

                                <!-- JS Logic -->


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>






<div class="py-md-3 expert-search-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12" id="experts" style="overflow:hidden;">
                <div id="expert-search" class="my-3 my-md-0">
                    <!--For Serach Component-->
                    <div class="expert-search-form">
                        <div class="row mx-auto px-2 px-md-0 flex-md-nowrap align-items-center round">
                            <div
                                class="col-12 col-md-3 col-sm-auto text-left d-flex justify-content-between align-items-center w-100  px-0">
                                <h1 class="font-22 font-weight-bold text-white">Talk to <?php echo e(ucfirst($professionTitle)); ?></h1>
                                
                                <div class="searchIcon1">
                                    <i id="searchIcon" class="fa-solid fa-filter" onClick="toggleSearchBox()"></i>
                                    <i id="closeIcon" class="fa-solid fa-xmark close-icon d-none" onClick="toggleSearchBox()"></i>

                                </div>
                            </div>
                            <div class="col-ms-12 col-md-3 d-none d-md-block" id="searchExpert">
                                <form action="<?php echo e(route('front.talkList')); ?>" method="GET">
                                    <div class="search-box">
                                        <input value="<?php echo e(isset($searchTerm) ? $searchTerm : ''); ?>"
                                            class="form-control rounded" name="s"
                                            placeholder="Search <?php echo e(ucfirst($professionTitle)); ?>s" type="search" autocomplete="off">
                                        <button type="submit" class="btn  search-btn" id="search-button">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <div class="col-ms-12 col-md-2 d-none d-md-flex nowrap align-items-center pl-md-0 pt-2 pb-2 "
                                id="sortExpert">
                                <select class="form-control font13 rounded" name="sortBy"
                                    onchange="onSortExpertList()" id="psychicOrderBy">
                                    <option value="1" <?php echo e($sortBy == '1' ? 'selected' : ''); ?>>Sort Filter</option>
                                    <option value="experienceLowToHigh"
                                        <?php echo e($sortBy == 'experienceLowToHigh' ? 'selected' : ''); ?>>Low Experience
                                    </option>
                                    <option value="experienceHighToLow"
                                        <?php echo e($sortBy == 'experienceHighToLow' ? 'selected' : ''); ?>>High Experience
                                    </option>
                                    <option value="priceLowToHigh"
                                        <?php echo e($sortBy == 'priceLowToHigh' ? 'selected' : ''); ?>>
                                        Lowest Price</option>
                                    <option value="priceHighToLow"
                                        <?php echo e($sortBy == 'priceHighToLow' ? 'selected' : ''); ?>>
                                        Highest Price</option>
                                </select>

                            </div>

                            <div class="col-ms-12 col-md-2 d-none d-md-flex nowrap align-items-center pl-md-0 pt-2 pb-2"
                                id="filterExpertCategory">
                                <select name="astrologerCategoryId" onchange="onFilterExpertCategoryList()"
                                    class="form-control font13 rounded" id="psychicCategories">
                                    <option value="0" <?php echo e($astrologerCategoryId == '0' ? 'selected' : ''); ?>>All
                                    </option>
                                    <?php $__currentLoopData = $getAstrologerCategory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($category['id']); ?>"
                                        <?php echo e($astrologerCategoryId == $category['id'] ? 'selected' : ''); ?>>
                                        <?php echo e($category['name']); ?>

                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>

                            </div>


                            <div class="col-ms-12 col-md-2 d-none d-md-flex nowrap align-items-center pl-md-0 pt-2 pb-2"
                                id="clear">
                                <button type="button" id="clearButton" class="btn btn-secondary bg-white text-black">
                                    <i class="fa-solid fa-xmark"></i> Clear
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>






<div class="container">
    <div class="row">
        <div class="col-lg-12 expert-search-section-height">
            <div id="expert-list" class="py-4 ">

                <?php $__currentLoopData = $getAstrologer; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $astrologer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="overflow-hidden expertOnline ask-guruji call-astrologer-card" data-astrologer-id="<?php echo e($astrologer['id']); ?>">
                    <?php if($astrologer['is_boosted'] == 1): ?>
                    <span class="call-sponsored-badge font-10 position-absolute font-weight-semi text-center align-items-center justify-content-center text-white">Sponsored</span>
                    <?php endif; ?>

                    <a href="<?php echo e(route('front.astrologerDetails', ['slug' => $astrologer['slug']])); ?>" class="call-card-link">
                        <div class="call-card-header">
                            <div class="call-card-avatar position-relative">
                                <?php if($astrologer['profileImage']): ?>
                                <img loading="lazy" src="<?php echo e(full_asset_path($astrologer['profileImage'])); ?>" onerror="this.onerror=null;this.src='/build/assets/images/person.png';" alt="<?php echo e($astrologer['name']); ?>" onclick="openImage('<?php echo e(full_asset_path($astrologer['profileImage'])); ?>')" />
                                <?php else: ?>
                                <img src="<?php echo e(asset('build/assets/images/person.png')); ?>" width="85" height="85" alt="<?php echo e($astrologer['name']); ?>">
                                <?php endif; ?>

                                <div class="call-card-status">
                                    <?php if($astrologer['callStatus']=='Busy'): ?>
                                    <div class="status-badge specific-Clr-Busy" title="Online"></div>
                                    <div class="status-badge-txt text-center specific-Clr-Busy"><span class="status-badge-txt specific-Clr-Busy tooltipex"><?php echo e($astrologer['callStatus']); ?></span></div>
                                    <?php elseif($astrologer['callStatus']=='Offline' || empty($astrologer['callStatus'])): ?>
                                        <?php if($astrologer['callStatus']=='Offline' && $astrologer['emergencyCallStatus']): ?>
                                        <div class="status-badge specific-Clr-Busy" title="Emergency"></div>
                                        <div class="status-badge-txt text-center specific-Clr-Busy"><span class="status-badge-txt specific-Clr-Busy tooltipex">Emergency</span></div>
                                        <?php else: ?>
                                        <div class="status-badge specific-Clr-Offline" title="Offline"></div>
                                        <div class="status-badge-txt text-center specific-Clr-Offline"><span class="status-badge-txt specific-Clr-Offline tooltipex"><?php echo e($astrologer['callStatus'] ?? 'Offline'); ?></span></div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                    <div class="status-badge specific-Clr-Online" title="Online"></div>
                                    <div class="status-badge-txt text-center specific-Clr-Online"><span class="status-badge-txt specific-Clr-Online tooltipex"><?php echo e($astrologer['callStatus']); ?></span></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="call-card-body">
                                <span class="call-card-title text-capitalize" data-toggle="tooltip" title="">
                                    <?php echo e($astrologer['name']); ?>

                                    <svg id="Layer_1" fill="#495057" height="16" width="16" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 106.11 122.88">
                                        <defs><style>.cls-1 { fill-rule: evenodd; }</style></defs>
                                        <title>secure</title>
                                        <path class="cls-1" d="M56.36,2.44A104.34,104.34,0,0,0,79.77,13.9a48.25,48.25,0,0,0,19.08,2.57l6.71-.61.33,6.74c1.23,24.79-2.77,46.33-11.16,63.32C86,103.6,72.58,116.37,55.35,122.85l-4.48,0c-16.84-6.15-30.16-18.57-39-36.47C3.62,69.58-.61,47.88.07,22l.18-6.65,6.61.34A64.65,64.65,0,0,0,28.23,13.5,60.59,60.59,0,0,0,48.92,2.79L52.51,0l3.85,2.44ZM52.93,19.3C66.46,27.88,78.68,31.94,89.17,31,91,68,77.32,96.28,53.07,105.41c-23.43-8.55-37.28-35.85-36.25-75,12.31.65,24.4-2,36.11-11.11ZM45.51,61.61a28.89,28.89,0,0,1,2.64,2.56,104.48,104.48,0,0,1,8.27-11.51c8.24-9.95,5.78-9.3,17.21-9.3L72,45.12a135.91,135.91,0,0,0-11.8,15.3,163.85,163.85,0,0,0-10.76,17.9l-1,1.91-.91-1.94a47.17,47.17,0,0,0-6.09-9.87,33.4,33.4,0,0,0-7.75-7.12c1.49-4.89,8.59-2.38,11.77.31Zm7.38-53.7c17.38,11,33.07,16.22,46.55,15,2.35,47.59-15.23,82.17-46.37,93.9C23,105.82,5.21,72.45,6.53,22.18,22.34,23,37.86,19.59,52.89,7.91Z" />
                                    </svg>
                                </span>

                                <span class="call-card-meta color-red">
                                    <img src="<?php echo e(asset('frontend/homeimage/horoscope2.svg')); ?>" height="16" width="16" alt="">&nbsp;
                                    <?php echo e(implode(' | ', array_slice(explode(',', $astrologer['primarySkill']), 0, 3))); ?>

                                </span>

                                <span class="call-card-meta exp-language">
                                    <img src="<?php echo e(asset('frontend/homeimage/language-icon.svg')); ?>" height="16" width="16" alt="">&nbsp;
                                    <?php echo e(implode(' | ', array_slice(explode(',', $astrologer['languageKnown']), 0, 3))); ?>

                                </span>

                                <span class="call-card-meta">
                                    <img src="<?php echo e(asset('frontend/homeimage/experience-expert-icon.svg')); ?>" height="16" width="16" alt="">&nbsp; Experience :<?php echo e($astrologer['experienceInYears']); ?> Years
                                </span>

                                <span class="call-card-price">
                                    <?php if($astrologer['emergencyCallStatus']): ?>
                                        <span class="exprt-price">
                                            <i class="fa-solid fa-phone mr-1"></i>
                                            <?php if($walletType == 'coin'): ?>
                                                <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                            <?php else: ?>
                                                <?php echo e($currency['value']); ?>

                                            <?php endif; ?>
                                            <?php echo e($astrologer['emergency_audio_charge']); ?>

                                        </span>
                                        <i class="fa-solid fa-video mt-1 mr-1"></i>
                                        <?php if($walletType == 'coin'): ?>
                                            <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                        <?php else: ?>
                                            <?php echo e($currency['value']); ?>

                                        <?php endif; ?>
                                        <?php echo e($astrologer['emergency_video_charge']); ?>

                                    <?php elseif($isFreeAvailable == true): ?>
                                        <span class="exprt-price">
                                            <del>
                                                <?php if($walletType == 'coin'): ?>
                                                    <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                                <?php else: ?>
                                                    <?php echo e($currency['value']); ?>

                                                <?php endif; ?>
                                                <?php echo e($astrologer['charge']); ?>

                                            </del>/Min
                                        </span>
                                        <span class="free-badge text-uppercase color-red">Free</span>
                                    <?php else: ?>
                                        <span class="exprt-price">
                                            <i class="fa-solid fa-phone mr-1"></i>
                                            <?php if($walletType == 'coin'): ?>
                                                <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                            <?php else: ?>
                                                <?php echo e($currency['value']); ?>

                                            <?php endif; ?>
                                            <?php echo e($astrologer['charge']); ?>

                                        </span>
                                        <i class="fa-solid fa-video mt-1 mr-1"></i>
                                        <?php if($walletType == 'coin'): ?>
                                            <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                        <?php else: ?>
                                            <?php echo e($currency['value']); ?>

                                        <?php endif; ?>
                                        <?php echo e($astrologer['videoCallRate']); ?>

                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                    </a>

                    <div class="call-card-footer">
                        <div class="call-card-rating">
                            <div>
                                <span class="color-black font-12 m-0 p-0 d-block">
                                    <span class="rating-value"><?php echo e($astrologer['rating']); ?></span>
                                    <span>
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <?php if($i <= $astrologer['rating']): ?>
                                            <i class="fas fa-star filled-star" style="font-size:10px"></i>
                                            <?php else: ?>
                                            <i class="far fa-star empty-star" style="font-size:10px"></i>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </span>
                                    <div><span class="call-sessions"><?php echo e($astrologer['totalOrder'] ?? 0); ?> Sessions</span></div>
                                </span>
                            </div>
                            
                        </div>

                        <div class="call-card-actions">
                            <?php if($astrologer['callStatus']=='Busy' || $astrologer['callStatus']=='Offline' || empty($astrologer['callStatus'])): ?>
                                <?php if($astrologer['emergencyCallStatus'] && $astrologer['callStatus']=='Offline'): ?>
                                <button type="button" class="btn btn-call btn-audio-call align-items-center" data-toggle="modal" <?php if(!authcheck()): ?> data-target="#loginSignUp" <?php else: ?> data-target="#callintake" <?php endif; ?>>
                                    <i class="fa-solid fa-phone-volume"></i>&nbsp;Voice Call
                                </button>
                                <?php else: ?>
                                <button type="button" class="btn btn-call align-items-center disabled" disabled><?php echo e($astrologer['callStatus'] ?? 'Offline'); ?></button>
                                <?php endif; ?>
                            <?php elseif($astrologer['call_sections']==0 || $Callsection['value']==0): ?>
                                <button type="button" class="btn btn-call align-items-center disabled" disabled></i>&nbsp;Voice Call</button>
                            <?php else: ?>
                                <button type="button" class="btn btn-call btn-audio-call align-items-center" data-toggle="modal" <?php if(!authcheck()): ?> data-target="#loginSignUp" <?php else: ?> data-target="#callintake" <?php endif; ?>>
                                    Voice Call
                                </button>
                            <?php endif; ?>

                            <?php if($astrologer['callStatus']=='Busy' || $astrologer['callStatus']=='Offline' || empty($astrologer['callStatus'])): ?>
                                <?php if($astrologer['emergencyCallStatus'] && $astrologer['callStatus']=='Offline'): ?>
                                <button type="button" class="btn btn-call btn-video-call align-items-center" data-toggle="modal" <?php if(!authcheck()): ?> data-target="#loginSignUp" <?php else: ?> data-target="#callintake" <?php endif; ?>>
                                    
                                    Video Call
                                </button>
                                <?php else: ?>
                                <button type="button" class="btn btn-call align-items-center disabled" disabled><?php echo e($astrologer['callStatus'] ?? 'Offline'); ?></button>
                                <?php endif; ?>
                            <?php elseif($astrologer['call_sections']==0 || $Callsection['value']==0): ?>
                                <button type="button" class="btn btn-call align-items-center disabled" disabled>Video Call</button>
                            <?php else: ?>
                                <button type="button" class="btn btn-call btn-video-call align-items-center" data-toggle="modal" <?php if(!authcheck()): ?> data-target="#loginSignUp" <?php else: ?> data-target="#callintake" <?php endif; ?>>
                                    Video Call
                                </button>
                            <?php endif; ?>

                            <?php if($astrologer['chatStatus'] == 'Busy' || $astrologer['chatStatus'] == 'Offline' || empty($astrologer['chatStatus'])): ?>
                                <?php if($astrologer['emergencyChatStatus'] && $astrologer['chatStatus'] == 'Offline'): ?>
                                <a class="btn btn-call align-items-center" href="javascript:void(0)" role="button" data-toggle="modal" data-bs-toggle="modal" <?php if(!authcheck()): ?> data-target="#loginSignUp" data-bs-target="#loginSignUp" <?php else: ?> data-target="#intake" data-bs-target="#intake" <?php endif; ?>>
                                     <span>Chat</span>
                                </a>
                                <?php else: ?>
                                <a class="btn btn-call align-items-center" style="font-size: 14px !important;"><span>Chat</span></a>
                                <?php endif; ?>
                            <?php elseif($astrologer['chat_sections'] == 0 || $Chatsection['value'] == 0): ?>
                                <a class="btn btn-call align-items-center disabled">< <span>Chat</span></a>
                            <?php else: ?>
                                <a class="btn btn-call align-items-center" role="button" data-toggle="modal" <?php if(!authcheck()): ?> data-target="#loginSignUp" <?php else: ?> data-target="#intake" <?php endif; ?>> <span>Chat</span></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>
            <?php if($getAstrologer->hasMorePages()): ?>
            <div class="text-center mb-5">
                <button id="load-more" class="btn-load-more" data-next-page="<?php echo e($getAstrologer->currentPage() + 1); ?>">Load More</button>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
 </div>
<?php $__env->stopSection(); ?>

<?php
$randomAstrologer = DB::table('astrologers')
->where('callStatus', 'Online')
->where('isVerified', '1')
->inRandomOrder()
->first();
?>

<?php if(Auth::check()): ?>
<div class="modal fade rounded mt-2 mt-md-5 " id="intake" tabindex="-1" role="dialog"
    aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <?php if($isFreeAvailable == true): ?>
                    <h5 class="modal-title font-weight-bold">Are you connected with an astrologer?</h5>
                <?php else: ?>
                    <h4 class="modal-title font-weight-bold">Birth Details</h4>
                <?php endif; ?>
                <button type="button" class="btn-close-modal" data-dismiss="modal">Close</button>
            </div>
            <div class="modal-body">
                <div class="body">
                    <div class="row ">

                        <div class="col-lg-12 col-12 ">
                            <div class="mb-3 ">

                                <form class="px-3 font-14" method="get" action="javascript:void(0)" id="intakeForm" onsubmit="return false;">

                                    <?php if(authcheck()): ?>
                                    <input type="hidden" name="userId" value="<?php echo e(authcheck()['id']); ?>">
                                    
                                    <?php endif; ?>
                                    <!-- <input type="hidden" name="astrologerId" id="astroId" value=""> -->
                                    <input type="hidden" name="astrologerId" id="astroId" value="<?php echo e($randomAstrologer->id ?? ''); ?>">
                                    <input type="hidden" name="charge" id="astroCharge" value="">
                                    <input type="hidden" id="astroName" value="">
                                    <div class="row">
                                        <div class="col-12 col-md-6 py-2">
                                            <div class="form-group mb-0">
                                                <label for="Name">Name<span class="color-red">*</span></label>
                                                <input class="form-control border-pink matchInTxt shadow-none"
                                                    id="Name" name="name" placeholder="Enter Name"
                                                    type="text"
                                                    value="<?php echo e($getIntakeForm['recordList'][0]['name'] ?? ''); ?>" pattern="^[a-zA-Z\s]{2,50}$" title="Name should contain only letters and be between 2 and 50 characters long." required
                                                    oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 py-2">
                                            <label for="contact">Contact No<span class="color-red">*</span></label>
                                            <div class="country-code-container">
                                                <!-- Country Code Dropdown -->
                                                <select class="form-control" id="countryCode1" name="countryCode">
                                                    <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <option value="<?php echo e($country->phonecode); ?>"
                                                            <?php echo e((isset($getIntakeForm['recordList'][0]['countryCode']) && $getIntakeForm['recordList'][0]['countryCode'] == $country->phonecode) || $country->phonecode == '91' ? 'selected' : ''); ?>>
                                                            +<?php echo e($country->phonecode); ?>

                                                        </option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                                <!-- Mobile Number Input -->
                                                <input class="form-control" id="contact" maxlength="12"
                                                    name="phoneNumber" type="number"
                                                    value="<?php echo e($getIntakeForm['recordList'][0]['phoneNumber'] ?? ''); ?>"
                                                    placeholder="Mobile Number" required>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 py-2">
                                            <div class="form-group">
                                                <label for="Gender">Gender <span class="color-red">*</span></label>
                                                <select class="form-control" id="Gender" name="gender" required>
                                                    <option value="Male"
                                                        <?php echo e(isset($getIntakeForm['recordList'][0]['gender']) && $getIntakeForm['recordList'][0]['gender'] == 'Male' ? 'selected' : ''); ?>>
                                                        Male</option>
                                                    <option value="Female"
                                                        <?php echo e(isset($getIntakeForm['recordList'][0]['gender']) && $getIntakeForm['recordList'][0]['gender'] == 'Female' ? 'selected' : ''); ?>>
                                                        Female</option>
                                                    <option value="Other"
                                                        <?php echo e(isset($getIntakeForm['recordList'][0]['gender']) && $getIntakeForm['recordList'][0]['gender'] == 'Other' ? 'selected' : ''); ?>>
                                                        Other</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 py-2">
                                            <div class="form-group mb-0">
                                                <label for="BirthDate">Birthdate<span
                                                        class="color-red">*</span></label>
                                                <input class="form-control border-pink matchInTxt shadow-none"
                                                    id="BirthDate" name="birthDate" placeholder="Enter Birthdate"
                                                    type="date"
                                                    value="<?php echo e(isset($getIntakeForm['recordList'][0]['birthDate']) ? date('Y-m-d', strtotime($getIntakeForm['recordList'][0]['birthDate'])) : ''); ?>" required>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 py-2">
                                            <div class="form-group mb-0">
                                                <label for="BirthTime">Birthtime<span
                                                        class="color-red">*</span></label>
                                                <input class="form-control border-pink matchInTxt shadow-none"
                                                    id="BirthTime" name="birthTime" placeholder="Enter Birthtime"
                                                    type="time"
                                                    value="<?php echo e($getIntakeForm['recordList'][0]['birthTime'] ?? ''); ?>" required>
                                                <!-- <div id="birthTimeError" class="error">Please provide a birth time or select 'Don't know birth time'.</div>-->
                                                <!--<input type="checkbox" id="dontKnowTime"> Don't know birth time.-->
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 py-2">
                                            <div class="form-group mb-0">
                                                <label for="BirthPlace">Birthplace<span
                                                        class="color-red">*</span></label>
                                                <input class="form-control border-pink matchInTxt shadow-none"
                                                    id="BirthPlace" name="birthPlace" placeholder="Enter Birthplace"
                                                    type="text"
                                                    value="<?php echo e($getIntakeForm['recordList'][0]['birthPlace'] ?? ''); ?>" required>
                                            </div>
                                        </div>
                                        <input type="hidden" id="latitude" name="latitude" value="<?php echo e($getIntakeForm['recordList'][0]['latitude'] ?? ''); ?>">
                                        <input type="hidden" id="longitude" name="longitude" value="<?php echo e($getIntakeForm['recordList'][0]['longitude'] ?? ''); ?>">
                                        <input type="hidden" id="timezone" name="timezone" value="<?php echo e($getIntakeForm['recordList'][0]['timezone'] ?? '5.5'); ?>">
                                        <div class="col-12 col-md-6 py-2">
                                            <div class="form-group mb-0">
                                                <label for="MaritalStatus">Marital Status<span
                                                        class="color-red">*</span></label>
                                                <select class="form-control" id="MaritalStatus" name="maritalStatus" required>
                                                    <option value="Single"
                                                        <?php echo e(isset($getIntakeForm['recordList'][0]['maritalStatus']) && $getIntakeForm['recordList'][0]['maritalStatus'] == 'Single' ? 'selected' : ''); ?>>
                                                        Single</option>
                                                    <option value="Married"
                                                        <?php echo e(isset($getIntakeForm['recordList'][0]['maritalStatus']) && $getIntakeForm['recordList'][0]['maritalStatus'] == 'Married' ? 'selected' : ''); ?>>
                                                        Married</option>
                                                    <option value="Divorced"
                                                        <?php echo e(isset($getIntakeForm['recordList'][0]['maritalStatus']) && $getIntakeForm['recordList'][0]['maritalStatus'] == 'Divorced' ? 'selected' : ''); ?>>
                                                        Divorced</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 py-2">
                                            <div class="form-group mb-0">
                                                <label for="Occupation">Occupation<span
                                                        class="color-red">*</span></label>
                                                <input class="form-control border-pink matchInTxt shadow-none"
                                                    id="Occupation" name="occupation" placeholder="Enter Occupation"
                                                    type="text"
                                                    value="<?php echo e($getIntakeForm['recordList'][0]['occupation'] ?? ''); ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 py-2">
                                            <div class="form-group mb-0">
                                                <label for="TopicOfConcern">Topic Of Concern<span
                                                        class="color-red">*</span></label>
                                                <input class="form-control border-pink matchInTxt shadow-none"
                                                    id="TopicOfConcern" name="topicOfConcern"
                                                    placeholder="Enter Topic Of Concern" type="text"
                                                    value="<?php echo e($getIntakeForm['recordList'][0]['topicOfConcern'] ?? ''); ?>" required>
                                            </div>
                                        </div>

                                        <?php if(authcheck()): ?>
                                            <?php if($isFreeAvailable == false): ?>
                                                <input type="hidden" name="isFreeSession" value="0">
                                                <div class="col-12 py-3">
                                                    <div class="form-group mb-0">
                                                        <label>Select Duration<span class="color-red">*</span></label>
                                                        <div class="duration-chips btn-group-toggle" data-toggle="buttons">
                                                            <label class="btn btn-info">
                                                                <input type="radio" name="chat_duration" value="300" required> 5 mins
                                                            </label>
                                                            <label class="btn btn-info">
                                                                <input type="radio" name="chat_duration" value="600" required> 10 mins
                                                            </label>
                                                            <label class="btn btn-info">
                                                                <input type="radio" name="chat_duration" value="900" required> 15 mins
                                                            </label>
                                                            <label class="btn btn-info">
                                                                <input type="radio" name="chat_duration" value="1200" required> 20 mins
                                                            </label>
                                                            <label class="btn btn-info">
                                                                <input type="radio" name="chat_duration" value="1500" required> 25 mins
                                                            </label>
                                                            <label class="btn btn-info">
                                                                <input type="radio" name="chat_duration" value="1800" required> 30 mins
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                        <input type="hidden" name="chat_duration"
                                            value="<?php echo e($getIntakeForm['default_time']); ?>">
                                        <input type="hidden" name="isFreeSession"
                                            value="1">
                                        <?php endif; ?>
                                        <?php endif; ?>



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
                                                    class="btn btn-block"
                                                    id="intakeBtn">Start Chat</button>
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

<?php endif; ?>


</div>



<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (!localStorage.getItem("hidemyModal")) {
            var modalElement = document.getElementById('intake') || document.getElementById('callintake');
            if (modalElement) {
                var myModal = new bootstrap.Modal(modalElement);
                myModal.show();

                var closeModalBtn = document.getElementById('closeModalBtn');
                if (closeModalBtn) {
                    closeModalBtn.addEventListener('click', function() {
                        myModal.hide();
                    });
                }
            }
        }
    });
</script>
<?php $__env->startSection('scripts'); ?>
<?php
$apikey = DB::table('systemflag')->where('name', 'googleMapApiKey')->first();
?>
<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo e($apikey->value); ?>&libraries=places">
</script>
<script>
    $(document).ready(function() {
        let nextPageUrl = "<?php echo e($getAstrologer->nextPageUrl()); ?>";
        $('#load-more').click(function() {
            let $btn = $(this);
            if (!nextPageUrl) {
                console.log("No more pages to load!");
                return;
            }
            $btn.prop('disabled', true).html('<span class="loader"></span> Loading...');
            authcheck = <?php echo json_encode(authcheck() ? true : false, 15, 512) ?>;
            // Get current filters
            let sortBy = $('select[name="sortBy"]').val(); // Sorting dropdown
            let astrologerCategoryId = $('input[name="astrologerCategoryId"]').val(); // Hidden input or category filter
            let searchTerm = $('input[name="s"]').val(); // Search box

            // Add filters to the nextPageUrl if not already there
            let url = new URL(nextPageUrl, window.location.origin);
            if (sortBy) url.searchParams.set('sortBy', sortBy);
            if (astrologerCategoryId) url.searchParams.set('astrologerCategoryId', astrologerCategoryId);
            if (searchTerm) url.searchParams.set('s', searchTerm);
            $.ajax({
                url: url.toString(),
                type: "GET",
                success: function(response) {

                    if (response.getAstrologer && response.getAstrologer.data.length > 0) {
                        var html = '';
                        response.getAstrologer.data.forEach(function(astrologer) {
                            html += `
                            <div id="ATAAIOfferTile" class="overflow-hidden expertOnline ask-guruji call-astrologer-card" data-astrologer-id="${astrologer.id}">
                                <div class="call-card-link" onclick="window.location='${astrologer.slug ? '/astrologer-details/' + astrologer.slug : '#'}'">
                                    ${astrologer.is_boosted == 1 ? `
                                    <span class="call-sponsored-badge font-10 position-absolute font-weight-semi text-center align-items-center justify-content-center text-white">Sponsored</span>
                                    ` : ''}
                                    <ul class="list-unstyled d-flex mb-0">
                                        <li class="mr-3 position-relative psychic-presence status-online" data-status="online">
                                            <div class="psyich-img position-relative">
                                                ${astrologer.profileImage ? `
                                                    <img src="${resolveAssetPath(astrologer.profileImage)}" width="85" height="85" style="border-radius:50%;" loading="lazy">
                                                ` : `
                                                    <img src="<?php echo e(asset('build/assets/images/person.png')); ?>" width="85" height="85" style="border-radius:50%;">
                                                `}
                                            </div>
                                               ${astrologer.callStatus === 'Busy' ? `
                                                <div class="status-badge specific-Clr-Busy" title="Online"></div>
                                                <div class="status-badge-txt text-center specific-Clr-Busy">
                                                    <span class="status-badge-txt specific-Clr-Busy tooltipex">${astrologer.callStatus}</span>
                                                </div>
                                            ` : (astrologer.callStatus === 'Offline' && astrologer.emergencyCallStatus) ?`
                                              <div class="status-badge specific-Clr-Busy" title="Online"></div>
                                                <div class="status-badge-txt text-center specific-Clr-Busy">
                                                    <span class="status-badge-txt specific-Clr-Busy tooltipex">Emergency</span>
                                                </div>
                                            ` : (astrologer.callStatus === 'Offline' || !astrologer.callStatus) ? `
                                                <div class="status-badge specific-Clr-Offline" title="Offline"></div>
                                                <div class="status-badge-txt text-center specific-Clr-Offline">
                                                    <span class="status-badge-txt specific-Clr-Offline tooltipex">${astrologer.callStatus || 'Offline'}</span>
                                                </div>

                                            ` : `
                                                <div class="status-badge specific-Clr-Online" title="Online"></div>
                                                <div class="status-badge-txt text-center specific-Clr-Online">
                                                    <span class="status-badge-txt specific-Clr-Online tooltipex">${astrologer.callStatus}</span>
                                                </div>
                                            `}
                                        </li>
                                        <li class="w-100 color-black">
                                            <span class="color-black font-weight-bold font16 mt-0 ml-0 mr-0 mb-0 p-0 text-capitalize d-block" data-toggle="tooltip" title="" style="font-weight: bold;color: #495057 !important;">
                                                ${astrologer.name}
                                                <svg id="Layer_1" fill="#495057" height="16" width="16" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 106.11 122.88">
                                                    <path class="cls-1" d="M56.36,2.44A104.34,104.34,0,0,0,79.77,13.9a48.25,48.25,0,0,0,19.08,2.57l6.71-.61.33,6.74c1.23,24.79-2.77,46.33-11.16,63.32C86,103.6,72.58,116.37,55.35,122.85l-4.48,0c-16.84-6.15-30.16-18.57-39-36.47C3.62,69.58-.61,47.88.07,22l.18-6.65,6.61.34A64.65,64.65,0,0,0,28.23,13.5,60.59,60.59,0,0,0,48.92,2.79L52.51,0l3.85,2.44ZM52.93,19.3C66.46,27.88,78.68,31.94,89.17,31,91,68,77.32,96.28,53.07,105.41c-23.43-8.55-37.28-35.85-36.25-75,12.31.65,24.4-2,36.11-11.11ZM45.51,61.61a28.89,28.89,0,0,1,2.64,2.56,104.48,104.48,0,0,1,8.27-11.51c8.24-9.95,5.78-9.3,17.21-9.3L72,45.12a135.91,135.91,0,0,0-11.8,15.3,163.85,163.85,0,0,0-10.76,17.9l-1,1.91-.91-1.94a47.17,47.17,0,0,0-6.09-9.87,33.4,33.4,0,0,0-7.75-7.12c1.49-4.89,8.59-2.38,11.77.31Zm7.38-53.7c17.38,11,33.07,16.22,46.55,15,2.35,47.59-15.23,82.17-46.37,93.9C23,105.82,5.21,72.45,6.53,22.18,22.34,23,37.86,19.59,52.89,7.91Z"/>
                                                </svg>
                                            </span>
                                            <span class="font-13 d-block color-red">
                                                <img src="<?php echo e(asset('frontend/homeimage/horoscope2.svg')); ?>" height="16" width="16" alt="">&nbsp;
                                                ${astrologer.primarySkill ? astrologer.primarySkill.split(',').slice(0, 3).join(' | ') : ''}
                                            </span>
                                            <span class="font-13 d-block exp-language">
                                                <img src="<?php echo e(asset('frontend/homeimage/language-icon.svg')); ?>" height="16" width="16" alt="">&nbsp;
                                                ${astrologer.languageKnown ? astrologer.languageKnown.split(',').slice(0, 3).join(' | ') : ''}
                                            </span>
                                            <span class="font-13 d-block">
                                                <img src="<?php echo e(asset('frontend/homeimage/experience-expert-icon.svg')); ?>" height="16" width="16" alt="">&nbsp; Experience : ${astrologer.experienceInYears} Years
                                            </span>
                                            ${astrologer.emergencyCallStatus ? `
                                              <span class="font-13 font-weight-semi-bold d-flex">
                                                    &nbsp; &nbsp;
                                                    <span class="exprt-price mr-2">
                                                        <i class="fa-solid fa-phone mr-1"></i>${astrologer.emergency_audio_charge}
                                                    </span>
                                                    <i class="fa-solid fa-video mt-1 mr-1"></i>${astrologer.emergency_video_charge}
                                                </span>
                                            `: (astrologer.isFreeAvailable) ? `
                                                <span class="font-13 font-weight-semi-bold d-flex">
                                                    <span class="exprt-price">
                                                        &nbsp; <del> ${astrologer.charge}</del>/Min
                                                    </span>
                                                    <span class="free-badge text-uppercase color-red ml-2">Free</span>
                                                </span>
                                            ` : `
                                                <span class="font-13 font-weight-semi-bold d-flex">
                                                    &nbsp; &nbsp;
                                                    <span class="exprt-price mr-2">
                                                        <i class="fa-solid fa-phone mr-1"></i>${astrologer.charge}
                                                    </span>
                                                    <i class="fa-solid fa-video mt-1 mr-1"></i>${astrologer.videoCallRate}
                                                </span>
                                            `}
                                        </li>
                                    </ul>
                                    <div class="call-card-footer">
                                        <div class="call-card-rating">
                                            <div>
                                                <span class="color-black font-12 m-0 p-0 d-block">
                                                    <span class="rating-value">${astrologer.rating}</span>
                                                    <span>
                                                        ${Array.from({ length: 5 }, (_, i) => `
                                                            ${i < astrologer.rating ? `
                                                                <i class="fas fa-star filled-star" style="font-size:10px"></i>
                                                            ` : `
                                                                <i class="far fa-star empty-star" style="font-size:10px"></i>
                                                            `}
                                                        `).join('')}
                                                    </span>
                                                </span>
                                            </div>
                                            <div><span class="call-sessions">${astrologer.totalOrder || 0} Sessions</span></div>
                                        </div>

                                        <div class="call-card-actions">
                                            ${
                                                (astrologer.callStatus === 'Busy' || astrologer.callStatus === 'Offline' || !astrologer.callStatus)
                                                    ? (
                                                        astrologer.callStatus === 'Offline' && astrologer.emergencyCallStatus
                                                            ? `
                                                                <button type="button" class="btn btn-call btn-audio-call align-items-center" data-toggle="modal" ${!authcheck ? 'data-target="#loginSignUp"' : 'data-target="#callintake"'}>
                                                                    <i class="fa-solid fa-phone-volume"></i>&nbsp;Voice Call
                                                                </button>
                                                            `
                                                            : `
                                                                <button type="button" class="btn btn-call align-items-center disabled" disabled>
                                                                    ${astrologer.callStatus || 'Offline'}
                                                                </button>
                                                            `
                                                    )
                                                    : (
                                                        (astrologer.call_sections === 0 || (response.Callsection && response.Callsection.value === 0))
                                                            ? `
                                                                <button type="button" class="btn btn-call align-items-center disabled" disabled>Voice Call</button>
                                                            `
                                                            : `
                                                                <button type="button" class="btn btn-call btn-audio-call align-items-center" data-toggle="modal" ${!authcheck ? 'data-target="#loginSignUp"' : 'data-target="#callintake"'}>
                                                                    Voice Call
                                                                </button>
                                                            `
                                                    )
                                            }

                                            ${
                                                (astrologer.callStatus === 'Busy' || astrologer.callStatus === 'Offline' || !astrologer.callStatus)
                                                    ? (
                                                        astrologer.callStatus === 'Offline' && astrologer.emergencyCallStatus
                                                            ? `
                                                                <button type="button" class="btn btn-call btn-video-call align-items-center" data-toggle="modal" ${!authcheck ? 'data-target="#loginSignUp"' : 'data-target="#callintake"'}>
                                                                    Video Call
                                                                </button>
                                                            `
                                                            : `
                                                                <button type="button" class="btn btn-call align-items-center disabled" disabled>
                                                                    ${astrologer.callStatus || 'Offline'}
                                                                </button>
                                                            `
                                                    )
                                                    : (
                                                        (astrologer.call_sections === 0 || (response.Callsection && response.Callsection.value === 0))
                                                            ? `
                                                                <button type="button" class="btn btn-call align-items-center disabled" disabled>Video Call</button>
                                                            `
                                                            : `
                                                                <button type="button" class="btn btn-call btn-video-call align-items-center" data-toggle="modal" ${!authcheck ? 'data-target="#loginSignUp"' : 'data-target="#callintake"'}>
                                                                    Video Call
                                                                </button>
                                                            `
                                                    )
                                            }

                                            ${
                                                (astrologer.chatStatus === 'Busy' || astrologer.chatStatus === 'Offline' || !astrologer.chatStatus)
                                                    ? (
                                                        astrologer.chatStatus === 'Offline' && astrologer.emergencyChatStatus
                                                            ? `
                                                                <a class="btn btn-call align-items-center" href="javascript:void(0)" role="button" data-toggle="modal" data-bs-toggle="modal" ${!authcheck ? 'data-target="#loginSignUp" data-bs-target="#loginSignUp"' : 'data-target="#intake" data-bs-target="#intake"'}>
                                                                    <svg id="Layer_1" height="18" width="18" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 122.88 113.94"><defs><style>.cls-1 { fill-rule: evenodd; }</style></defs><title>messenger-chat-bubble</title><path class="cls-1" d="M3.77,0H119.11a3.79,3.79,0,0,1,3.77,3.77V80.94a3.79,3.79,0,0,1-3.77,3.78H61.44l-29.1,21.62c-9.61,9.13-16.08,11.45-15.15-1V84.72H3.77A3.79,3.79,0,0,1,0,80.94V3.77A3.79,3.79,0,0,1,3.77,0ZM62.92,34.34a7.12,7.12,0,1,1-7.12,7.11,7.11,7.11,0,0,1,7.12-7.11Zm27.19,0A7.12,7.12,0,1,1,83,41.45a7.11,7.11,0,0,1,7.11-7.11Zm-54.39,0a7.12,7.12,0,1,1-7.11,7.11,7.11,7.11,0,0,1,7.11-7.11Z" /></svg> <span>Chat</span>
                                                                </a>
                                                            `
                                                            : `
                                                                <a class="btn btn-call align-items-center" style="font-size: 14px !important;"><svg id="Layer_1" height="18" width="18" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 122.88 113.94"><defs><style>.cls-1 { fill-rule: evenodd; }</style></defs><title>messenger-chat-bubble</title><path class="cls-1" d="M3.77,0H119.11a3.79,3.79,0,0,1,3.77,3.77V80.94a3.79,3.79,0,0,1-3.77,3.78H61.44l-29.1,21.62c-9.61,9.13-16.08,11.45-15.15-1V84.72H3.77A3.79,3.79,0,0,1,0,80.94V3.77A3.79,3.79,0,0,1,3.77,0ZM62.92,34.34a7.12,7.12,0,1,1-7.12,7.11,7.11,7.11,0,0,1,7.12-7.11Zm27.19,0A7.12,7.12,0,1,1,83,41.45a7.11,7.11,0,0,1,7.11-7.11Zm-54.39,0a7.12,7.12,0,1,1-7.11,7.11,7.11,7.11,0,0,1,7.11-7.11Z" /></svg> <span>Chat</span></a>
                                                            `
                                                    )
                                                    : (
                                                        (astrologer.chat_sections === 0 || (response.Chatsection && response.Chatsection.value === 0))
                                                            ? `
                                                                <a class="btn btn-call align-items-center disabled"><svg id="Layer_1" height="18" width="18" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 122.88 113.94"><defs><style>.cls-1 { fill-rule: evenodd; }</style></defs><title>messenger-chat-bubble</title><path class="cls-1" d="M3.77,0H119.11a3.79,3.79,0,0,1,3.77,3.77V80.94a3.79,3.79,0,0,1-3.77,3.78H61.44l-29.1,21.62c-9.61,9.13-16.08,11.45-15.15-1V84.72H3.77A3.79,3.79,0,0,1,0,80.94V3.77A3.79,3.79,0,0,1,3.77,0ZM62.92,34.34a7.12,7.12,0,1,1-7.12,7.11,7.11,7.11,0,0,1,7.12-7.11Zm27.19,0A7.12,7.12,0,1,1,83,41.45a7.11,7.11,0,0,1,7.11-7.11Zm-54.39,0a7.12,7.12,0,1,1-7.11,7.11,7.11,7.11,0,0,1,7.11-7.11Z" /></svg> <span>Chat</span></a>
                                                            `
                                                            : `
                                                                <a class="btn btn-call align-items-center" role="button" data-toggle="modal" ${!authcheck ? 'data-target="#loginSignUp"' : 'data-target="#intake"'}>
                                                                    <svg id="Layer_1" height="18" width="18" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 122.88 113.94"><defs><style>.cls-1 { fill-rule: evenodd; }</style></defs><title>messenger-chat-bubble</title><path class="cls-1" d="M3.77,0H119.11a3.79,3.79,0,0,1,3.77,3.77V80.94a3.79,3.79,0,0,1-3.77,3.78H61.44l-29.1,21.62c-9.61,9.13-16.08,11.45-15.15-1V84.72H3.77A3.79,3.79,0,0,1,0,80.94V3.77A3.79,3.79,0,0,1,3.77,0ZM62.92,34.34a7.12,7.12,0,1,1-7.12,7.11,7.11,7.11,0,0,1,7.12-7.11Zm27.19,0A7.12,7.12,0,1,1,83,41.45a7.11,7.11,0,0,1,7.11-7.11Zm-54.39,0a7.12,7.12,0,1,1-7.11,7.11,7.11,7.11,0,0,1,7.11-7.11Z" /></svg> <span>Chat</span>
                                                                </a>
                                                            `
                                                    )
                                            }
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        });
                        $('#expert-list').append(html);

                        // Update the nextPageUrl for the next request
                        nextPageUrl = response.getAstrologer.next_page_url;

                        // If there's no next page, remove the button
                        if (!response.getAstrologer.next_page_url) {
                            $btn.remove();
                        } else {
                            $btn.prop('disabled', false).html('Load More');
                        }
                    } else {
                        $btn.remove();
                    }
                },
                error: function(xhr) {
                    console.log("Error:", xhr.responseText);
                }
            });
        });
    });

    function initializeAutocomplete(inputId) {
        var input = document.getElementById(inputId);
        var autocomplete = new google.maps.places.Autocomplete(input);
        var originLatitude = document.getElementById('latitude');
        var originLongitude = document.getElementById('longitude');

        autocomplete.addListener('place_changed', function(event) {
            var place = autocomplete.getPlace();
            if (place.hasOwnProperty('place_id')) {
                if (!place.geometry) {
                    return;
                }
                originLatitude.value = place.geometry.location.lat();
                originLongitude.value = place.geometry.location.lng();
            } else {
                var service = new google.maps.places.PlacesService(document.createElement('div'));
                service.textSearch({
                    query: place.name
                }, function(results, status) {
                    if (status == google.maps.places.PlacesServiceStatus.OK) {
                        originLatitude.value = results[0].geometry.location.lat();
                        originLongitude.value = results[0].geometry.location.lng();
                    }
                });
            }
        });
    }
    // Initialize when the page loads
    initializeAutocomplete('BirthPlace');
</script>

<script>
    function toggleSearchBox() {
        // Get the screen width to check if it's mobile
        var screenWidth = window.innerWidth || document.documentElement.clientWidth || document.body.clientWidth;

        // Toggle the visibility of the search divs and icons
        var searchExpertDiv = document.getElementById('searchExpert');
        var sortExpertDiv = document.getElementById('sortExpert');
        var filterExpertCategoryDiv = document.getElementById('filterExpertCategory');

        var searchIcon = document.getElementById('searchIcon');
        var closeIcon = document.getElementById('closeIcon');

        // Check if the screen is mobile (max-width: 576px or less)
        if (screenWidth <= 576) {
            // If the divs are hidden, show them and change the icon to 'X'
            if (searchExpertDiv.classList.contains('d-none')) {
                searchExpertDiv.classList.remove('d-none'); // Show the search div
                sortExpertDiv.classList.remove('d-none'); // Show the sort div
                filterExpertCategoryDiv.classList.remove('d-none'); // Show the filter div

                // Change the icon to 'X'
                searchIcon.classList.add('d-none');
                closeIcon.classList.remove('d-none');
            } else {
                // If the divs are already visible, hide them and change the icon back to search
                searchExpertDiv.classList.add('d-none'); // Hide the search div
                sortExpertDiv.classList.add('d-none'); // Hide the sort div
                filterExpertCategoryDiv.classList.add('d-none'); // Hide the filter div

                // Change the icon back to 'search'
                searchIcon.classList.remove('d-none');
                closeIcon.classList.add('d-none');
            }
        }
    }
</script>

<script>
    <?php if(authcheck()): ?>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%' // Ensure Select2 dropdown takes full width of the parent
        });
    });
    <?php endif; ?>

    function onFilterExpertCategoryList() {
        var astrologerCategoryId = $('#psychicCategories').val();
        var url = new URL(window.location.href);
        url.searchParams.set('astrologerCategoryId', astrologerCategoryId);
        window.location.href = url.toString();
    }

    function onSortExpertList() {
        var sortBy = $('#psychicOrderBy').val();
        var url = new URL(window.location.href);
        url.searchParams.set('sortBy', sortBy);
        window.location.href = url.toString();
    }
</script>

<script>
    function resolveAssetPath(path) {
            if (!path) {
                return '';
            }

            if (/^https?:\/\//i.test(path)) {
                return path;
            }

            return '/' + String(path).replace(/^\/+/, '').replace(/^public\//, '');
        }
    // Track selected astrologer and call type in JS variables (reliable, not dependent on DOM)
    var selectedAstrologerId = null;
    var selectedCallType = null;
    var selectedAstroCharge = null;

    $(document).ready(function() {

        // Resume pending intake after login
        var pendingIntake = localStorage.getItem('pending_intake');
        if (pendingIntake && isAuthenticated) {
            localStorage.removeItem('pending_intake');
            var obj = JSON.parse(pendingIntake);
            
            selectedAstrologerId = obj.astrologerId;
            selectedCallType = obj.callType;
            selectedAstroCharge = obj.astroCharge;

            var formSelector = obj.type === 'call' ? '#callintakeForm' : '#intakeForm';
            var modalSelector = obj.type === 'call' ? '#callintake' : '#intake';
            var btnSelector = obj.type === 'call' ? '#callintakeBtn' : '#intakeBtn';

            // Populate form
            var params = new URLSearchParams(obj.data);
            params.forEach((value, key) => {
                var field = $(formSelector + ' [name="' + key + '"]');
                if (field.is(':radio')) {
                    $(formSelector + ' [name="' + key + '"][value="' + value + '"]').prop('checked', true).parent().addClass('active');
                } else {
                    field.val(value);
                }
            });

            $(modalSelector).modal('show');
            
            // Auto-submit after a short delay for better UX
            setTimeout(function() {
                $(btnSelector).click();
            }, 1000);
        }
        

        $(document).on('click', '.btn-audio-call', function(e) {
            e.preventDefault();
            e.stopPropagation();

            var astrologerCard = $(this).closest('.call-astrologer-card');
            selectedAstrologerId = astrologerCard.data('astrologer-id');

            $('#astroId').val(selectedAstrologerId);
            selectedCallType = 10;
            $("#call_type").val(10);

            var astroChargeText = astrologerCard.find('.exprt-price').text().trim();
            selectedAstroCharge = parseFloat(astroChargeText.match(/[\d.]+/)) || 0;
            $('#astrocharge').val(selectedAstroCharge);

            // Manually trigger the modal (since stopPropagation prevents data-toggle)
            $('#callintake').modal('show');
        });


        $(document).on('click', '.btn-video-call', function(e) {
            e.preventDefault();
            e.stopPropagation();

            var astrologerCard = $(this).closest('.call-astrologer-card');
            selectedAstrologerId = astrologerCard.data('astrologer-id');

            $('#astroId').val(selectedAstrologerId);
            selectedCallType = 11;
            $("#call_type").val(11);

            var astroChargeText = astrologerCard.find('.exprt-price').text().trim();
            selectedAstroCharge = parseFloat(astroChargeText.match(/[\d.]+/)) || 0;
            $('#astrocharge').val(selectedAstroCharge);

            // Manually trigger the modal (since stopPropagation prevents data-toggle)
            $('#callintake').modal('show');
        });

        $(document).on('click', '.btn-call:not(.btn-audio-call):not(.btn-video-call)', function(e) {
            e.preventDefault();
            e.stopPropagation();

            var astrologerCard = $(this).closest('.call-astrologer-card');
            selectedAstrologerId = astrologerCard.data('astrologer-id');
            var astrologerName = astrologerCard.find('.call-card-title').text().trim();

            $('#astroId').val(selectedAstrologerId);
            $('#astroName').val(astrologerName);

            var astroChargeText = astrologerCard.find('.exprt-price').text().trim();
            // Look for general charge if not specifically call/video
            selectedAstroCharge = parseFloat(astroChargeText.match(/[\d.]+/)) || 0;
            $('#astroCharge').val(selectedAstroCharge);

            // Manually trigger the modal (since stopPropagation prevents data-toggle)
            $('#intake').modal('show');
        });

        $('#callintakeBtn').click(function(e) {
            e.preventDefault();

            if (!isAuthenticated) {
                var formData = $('#callintakeForm').serialize();
                var pendingObj = {
                    type: 'call',
                    data: formData,
                    astrologerId: selectedAstrologerId,
                    callType: selectedCallType,
                    astroCharge: selectedAstroCharge
                };
                localStorage.setItem('pending_intake', JSON.stringify(pendingObj));
                $('#callintake').modal('hide');
                $('#loginSignUp').modal('show');
                return;
            }

            var form = document.getElementById('callintakeForm');
            if (form.checkValidity() === false) {
                form.reportValidity();
                return;
            }

            <?php

            $session = new Session();
            $token = $session->get('token');
            ?>



            $('#callintakeBtn').hide();
            $('#callloaderintakeBtn').show();
            setTimeout(function() {
                $('#callintakeBtn').show();
                $('#callloaderintakeBtn').hide();
            }, 3000);

            astrocharge = $("#astrocharge").val();



            <?php
            $wallet_amount = '';
            if (authcheck()) {
                $wallet_amount = $walletAmount;
            }
            ?>

            var formData = $('#callintakeForm').serialize();

            // Ensure astrologerId is always appended from the reliable JS variable
            if (selectedAstrologerId) {
                formData = formData + '&astrologerId=' + encodeURIComponent(selectedAstrologerId);
            }
            if (selectedCallType) {
                formData = formData.replace(/call_type=[^&]*/g, '') + '&call_type=' + encodeURIComponent(selectedCallType);
            }

            // Parse form data as URL parameters
            var urlParams = new URLSearchParams(formData);
            var call_duration = parseInt(urlParams.get('call_duration'));

            var call_duration_minutes = Math.ceil(call_duration / 60);

            var astrocharge = selectedAstroCharge || parseFloat($('#astrocharge').val()) || 0;
            var total_charge = astrocharge * call_duration_minutes;

            <?php if($getAstrologer): ?>
            var isFreeAvailable = "<?php echo e($isFreeAvailable); ?>";

            var wallet_amount = "<?php echo e($wallet_amount); ?>";
            <?php endif; ?>

            $.ajax({
                url: "<?php echo e(route('api.checkCallSessionTaken', ['token' => $token])); ?>",
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (!response.recordList)
                        callRequestWallet();
                    else
                        toastr.error('Your request is already there');

                },
                error: function(xhr, status, error) {
                    toastr.error(xhr.responseText);
                }
            });

            function callRequestWallet() {
                // Check if free chat is available and wallet has sufficient balance
                if (isFreeAvailable != true) {
                    if (total_charge <= wallet_amount) {
                        AddCallRequestFunc(formData)
                    } else {
                        toastr.error('Insufficient balance. Please recharge your wallet.');
                        window.location.href = "<?php echo e(route('front.walletRecharge')); ?>";
                    }
                } else {
                    AddCallRequestFunc(formData)
                }
            }


            function AddCallRequestFunc(formData) {
                $.ajax({
                    url: "<?php echo e(route('api.addCallRequest', ['token' => $token])); ?>",
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        $.ajax({
                            url: "<?php echo e(route('api.intakeForm', ['token' => $token])); ?>",
                            type: 'POST',
                            data: formData,
                            success: function(intakeResponse) {
                                toastr.success('Call request sent successfully.');
                                $('#callintakeForm').modal('hide');
                                const astrologer_id = urlParams.get('astrologerId');
                                const call_type = urlParams.get('call_type');
                                window.location.href = "<?php echo e(route('front.call')); ?>" + "?astrologerId=" +
                                    astrologer_id + "&callId=" + response.callId + "&call_type=" + call_type;
                            },
                            error: function(xhr, status, error) {
                                toastr.error(xhr.responseText);
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        if (xhr.responseJSON && xhr.responseJSON.recordList && xhr.responseJSON.recordList.message) {
                            toastr.error(xhr.responseJSON.recordList.message);
                        } else {
                            toastr.error(xhr.responseText);
                        }
                    }
                });

            }
        });

        $('#intakeBtn').click(function(e) {
            e.preventDefault();

            if (!isAuthenticated) {
                var formData = $('#intakeForm').serialize();
                var pendingObj = {
                    type: 'chat',
                    data: formData,
                    astrologerId: selectedAstrologerId,
                    astroCharge: selectedAstroCharge
                };
                localStorage.setItem('pending_intake', JSON.stringify(pendingObj));
                $('#intake').modal('hide');
                $('#loginSignUp').modal('show');
                return;
            }

            var form = document.getElementById('intakeForm');
            if (form.checkValidity() === false) {
                form.reportValidity();
                return;
            }

            <?php
            $token = $session->get('token');
            ?>

            $('#intakeBtn').hide();
            $('#loaderintakeBtn').show();
            setTimeout(function() {
                $('#intakeBtn').show();
                $('#loaderintakeBtn').hide();
            }, 3000);

            var formData = $('#intakeForm').serialize();
            
            // Ensure astrologerId is always appended from the reliable JS variable
            if (selectedAstrologerId) {
                // If astrologerId is already in formData (e.g. from hidden input), replace it or append
                if (formData.indexOf('astrologerId=') > -1) {
                    formData = formData.replace(/astrologerId=[^&]*/, 'astrologerId=' + encodeURIComponent(selectedAstrologerId));
                } else {
                    formData = formData + '&astrologerId=' + encodeURIComponent(selectedAstrologerId);
                }
            }

            // Parse form data as URL parameters
            var urlParams = new URLSearchParams(formData);
            var chat_duration = parseInt(urlParams.get('chat_duration'));
            var chat_duration_minutes = Math.ceil(chat_duration / 60);

            var astrocharge = selectedAstroCharge || parseFloat($('#astroCharge').val()) || 0;
            var total_charge = astrocharge * chat_duration_minutes;

            <?php if($getAstrologer): ?>
            var isFreeAvailable = "<?php echo e($isFreeAvailable); ?>";
            var wallet_amount = "<?php echo e($wallet_amount); ?>";
            <?php endif; ?>

            $.ajax({
                url: "<?php echo e(route('api.checkChatSessionTaken', ['token' => $token])); ?>",
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (!response.recordList)
                        chatRequestWallet();
                    else
                        toastr.error('Your request is already there');
                },
                error: function(xhr, status, error) {
                    toastr.error(xhr.responseText);
                }
            });

            function chatRequestWallet() {
                if (isFreeAvailable != true) {
                    if (total_charge <= wallet_amount) {
                        AddChatRequestFunc(formData)
                    } else {
                        toastr.error('Insufficient balance. Please recharge your wallet.');
                        window.location.href = "<?php echo e(route('front.walletRecharge')); ?>";
                    }
                } else {
                    AddChatRequestFunc(formData)
                }
            }

            function AddChatRequestFunc(formData) {
                $.ajax({
                    url: "<?php echo e(route('api.addChatRequest', ['token' => $token])); ?>",
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        $.ajax({
                            url: "<?php echo e(route('api.intakeForm', ['token' => $token])); ?>",
                            type: 'POST',
                            data: formData,
                            success: function(intakeResponse) {
                                toastr.success('Chat request sent successfully.');
                                $('#intake').modal('hide');
                                const astrologer_id = urlParams.get('astrologerId');
                                window.location.href = "<?php echo e(route('front.chat')); ?>" + "?astrologerId=" +
                                    astrologer_id + "&chatId=" + response.chatId;
                            },
                            error: function(xhr, status, error) {
                                toastr.error(xhr.responseText);
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        if (xhr.responseJSON && xhr.responseJSON.recordList && xhr.responseJSON.recordList.message) {
                            toastr.error(xhr.responseJSON.recordList.message);
                        } else {
                            toastr.error(xhr.responseText);
                        }
                    }
                });
            }
        });
    });

    const clearButton = document.getElementById('clearButton');
    if (clearButton) {
        clearButton.addEventListener('click', function() {
            window.location.href = "<?php echo e(route('front.talkList')); ?>";
        });
    }
</script>


<script>
    function toggleSchedule(show) {
        let scheduleFields = document.getElementById('scheduleFields');
        let scheduleDate = document.getElementById('schedule_date');
        let scheduleTime = document.getElementById('schedule_time');

        if (show) {
            scheduleFields.style.display = 'flex';
            scheduleDate.setAttribute('required', 'required');
            scheduleTime.setAttribute('required', 'required');
        } else {
            scheduleFields.style.display = 'none';
            scheduleDate.removeAttribute('required');
            scheduleTime.removeAttribute('required');
            scheduleDate.value = '';
            scheduleTime.value = '';
        }
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Desktop\yuvaastro\resources\views/frontend/pages/astrologer-call-list.blade.php ENDPATH**/ ?>