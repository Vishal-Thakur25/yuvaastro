

<?php
use Symfony\Component\HttpFoundation\Session\Session;
$session = new Session();
$token = session('token') ?: $session->get('token');
$countries = DB::table('countries')
->orderByRaw("CASE WHEN phonecode = 91 THEN 0 ELSE 1 END")
->get();

?>

<?php $__env->startSection('content'); ?>
<style>
    .chat-list-page {
        --chat-card-border: rgba(76, 44, 112, 0.12);
        --chat-card-shadow: 0 10px 28px rgba(44, 19, 68, 0.12);
        --chat-soft-text: #6d6878;
        --chat-gold: #f1c644;
        width: 100%;
        max-width: 100%;
        overflow-x: hidden;
    }

    .chat-list-page .astroway-breadcrumb,
    .chat-list-page .expert-search-section,
    .chat-list-page #expert-list {
        width: 100%;
        max-width: 100%;
        overflow-x: hidden;
    }

    .chat-list-page .container,
    .chat-list-page .container-fluid {
        width: 100%;
        max-width: 100% !important;
        padding-left: 0;
        padding-right: 0;
    }

    .chat-list-page .row {
        margin-left: 0;
        margin-right: 0;
    }

    @media (min-width: 992px) {
        .chat-list-page #expert-list {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .chat-list-page .container {
            padding-left: 0;
            padding-right: 0;
        }

        .chat-list-page #expert-list .chat-card-shell {
            align-items: flex-start;
            gap: 1.5rem;
        }

        .chat-list-page #expert-list .chat-astrologer-card {
            padding: 1.55rem 1.9rem;
        }

        .chat-list-page #expert-list .chat-card-action,
        .chat-list-page #expert-list .responsiveChatBtn {
            flex: 0 0 176px;
            width: 176px;
            min-width: 176px;
            margin-top: 4.1rem !important;
            align-self: flex-start;
        }

        .chat-list-page #expert-list .w-100.color-sblack,
        .chat-list-page #expert-list .w-100.colorblack {
            padding-right: 0.5rem;
        }
    }

    .chat-list-page .expert-search-form {
        background: linear-gradient(90deg, #3f265f 0%, #6b42a6 100%);
        border-radius: 24px;
        padding: 1.15rem 1.2rem;
        box-shadow: 0 20px 40px rgba(46, 16, 70, 0.18);
    }

    .chat-list-page .expert-search-form .round {
        gap: 14px;
        align-items: center !important;
    }

    .chat-list-page .expert-search-form .round > [class*="col-"] {
        display: flex;
        align-items: center;
    }

    .chat-list-page .expert-search-form .bg-white,
    .chat-list-page .expert-search-form .form-control,
    .chat-list-page .expert-search-form select {
        border-radius: 999px !important;
        border: 1px solid rgba(255, 255, 255, 0.18);
        min-height: 50px;
    }

    .chat-list-page .expert-search-form h1,
    .chat-list-page .expert-search-form #searchIcon,
    .chat-list-page .expert-search-form #closeIcon {
        color: #fff;
    }

    .chat-list-page .expert-search-form .toolbar-title-box {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        min-height: 72px;
        padding: 0 1.2rem;
        border-radius: 22px;
    }

    .chat-list-page .expert-search-form .toolbar-title-box h1 {
        margin: 0;
        font-size: 1.05rem !important;
        font-weight: 800;
        color: #fff !important;
    }

    .chat-list-page .expert-search-form .toolbar-title-icon {
        width: 22px;
        height: 22px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.1rem;
    }

    .chat-list-page .expert-search-form #searchExpert form,
    .chat-list-page .expert-search-form #sortExpert,
    .chat-list-page .expert-search-form #filterExpertCategory,
    .chat-list-page .expert-search-form #clear {
        width: 100%;
        margin-bottom: 0;
    }

    .chat-list-page .expert-search-form #searchExpert,
    .chat-list-page .expert-search-form #sortExpert,
    .chat-list-page .expert-search-form #filterExpertCategory,
    .chat-list-page .expert-search-form #clear {
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }

    .chat-list-page .search-box {
        position: relative;
    }

    .chat-list-page .search-box input,
    .chat-list-page .expert-search-form select.form-control {
        background: rgba(255, 255, 255, 0.14) !important;
        color: #fff !important;
        padding-left: 1.2rem;
        padding-right: 1.2rem;
    }

    .chat-list-page .search-box input::placeholder {
        color: rgba(255, 255, 255, 0.82);
    }

    .chat-list-page .expert-search-form select.form-control option {
        color: #2f2141;
    }

    .chat-list-page .search-box .search-btn {
        position: absolute;
        top: 50%;
        right: 8px;
        transform: translateY(-50%);
        border-radius: 999px;
        background: transparent;
        color: #fff;
        min-width: 40px;
        min-height: 40px;
    }

    .chat-list-page .expert-search-form #clearButton {
        min-height: 50px;
        border-radius: 999px;
        background: #fff !important;
        border: 0 !important;
        color: #241537 !important;
        font-weight: 700;
        /*width: 100%;*/
        box-shadow: 0 10px 22px rgba(24, 8, 39, 0.16);
    }

    .chat-list-page .expert-search-form #clearButton i {
        margin-right: 0.45rem;
    }

    .chat-list-page .expert-search-section-height {
        min-height: 60vh;
    }

    .chat-list-page #expert-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
        gap: 1.2rem;
        align-items: stretch;
    }

    .chat-list-page #expert-list .chat-astrologer-card {
        position: relative;
        margin-bottom: 0;
        border: 1px solid rgba(90, 50, 163, 0.1);
        border-radius: 28px;
        background: #fff;
        box-shadow: 0 14px 32px rgba(30, 12, 56, 0.08);
        padding: 1.5rem;
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        height: 100%;
    }

    .chat-list-page #expert-list .chat-astrologer-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 18px 40px rgba(90, 50, 163, 0.14);
    }

    .chat-list-page #expert-list .chat-card-shell {
        display: flex;
        align-items: stretch;
        justify-content: space-between;
        flex-wrap: nowrap;
        gap: 1rem;
    }

    .chat-list-page #expert-list .chat-card-link {
        flex: 1;
        min-width: 0;
        display: flex;
        align-items: stretch;
        overflow: hidden;
        text-decoration: none;
        color: inherit;
    }

    .chat-list-page #expert-list .chat-card-header {
        display: flex;
        align-items: flex-start;
        gap: 1.25rem;
        width: 100%;
        min-width: 0;
    }

    .chat-list-page #expert-list .chat-card-avatar,
    .chat-list-page #expert-list .psychic-presence {
        width: 86px;
        min-width: 86px;
        text-align: center;
    }

    .chat-list-page #expert-list .chat-card-avatar img,
    .chat-list-page #expert-list .psyich-img img {
        width: 82px;
        height: 82px;
        object-fit: cover;
        border: 4px solid rgba(255, 255, 255, 0.96);
        box-shadow: 0 10px 24px rgba(90, 50, 163, 0.16);
        border-radius: 50%;
    }

    .chat-list-page #expert-list .chat-card-status {
        margin-top: -0.45rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.28rem;
        width: 100%;
    }

    .chat-list-page #expert-list .chat-card-title {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        flex-wrap: wrap;
        margin-bottom: 0.55rem !important;
        line-height: 1.25;
        font-size: 1.35rem !important;
        font-weight: 800;
        color: #1f1b25 !important;
    }

    .chat-list-page #expert-list .chat-card-title svg {
        flex-shrink: 0;
    }

    .chat-list-page #expert-list .w-100.color-sblack,
    .chat-list-page #expert-list .w-100.colorblack {
        display: flex;
        flex-direction: column;
        min-width: 0;
        min-height: 100%;
    }

    .chat-list-page #expert-list .font-13.d-block {
        margin-bottom: 0.45rem;
        line-height: 1.35;
        color: #4e5564 !important;
        font-size: 14px !important;
    }

    .chat-list-page #expert-list .exprt-price {
        color: #1f1b25 !important;
        font-weight: 700;
    }

    .chat-list-page #expert-list .font-weight-semi-bold.d-flex {
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem;
        margin-top: 0.7rem;
    }

    .chat-list-page #expert-list .free-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
        background: rgba(103, 66, 148, 0.1);
        color: var(--theme-purple-dark) !important;
        font-size: 11px;
        font-weight: 700;
    }

    .chat-list-page #expert-list .chat-card-footer {
        margin-top: auto;
        padding-top: 1rem;
        border-top: 1px dashed rgba(90, 50, 163, 0.18);
    }

    .chat-list-page #expert-list .psy-review-section {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        width: 100%;
        margin: 0;
        padding: 0;
        border: 0;
    }

    .chat-list-page #expert-list .psy-review-section > div:last-child {
        margin-left: auto;
        text-align: right;
    }

    .chat-list-page #expert-list .rating-value {
        color: var(--accent-yellow, #ffbc00) !important;
        font-size: 15px;
        font-weight: 700;
    }

    .chat-list-page #expert-list .filled-star {
        color: var(--chat-gold);
    }

    .chat-list-page #expert-list .empty-star {
        color: #d6d0de;
    }

    .chat-list-page #expert-list .chat-card-action,
    .chat-list-page #expert-list .responsiveChatBtn {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 156px;
        width: 85px;
        min-width: 85px;
        margin-left: auto;
        margin-top: 0 !important;
        align-self: center;
    }

    .chat-list-page #expert-list .btn-call {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        width: 100% !important;
        min-width: 0 !important;
        height: 42px !important;
        padding: 0 18px !important;
        border-radius: 10px !important;
        border: 0 !important;
        background: linear-gradient(135deg, var(--theme-purple-dark) 0%, #7445b6 100%) !important;
        color: #fff !important;
        box-shadow: 0 10px 20px rgba(90, 50, 163, 0.2) !important;
        font-size: 14px !important;
        font-weight: 700 !important;
        line-height: 1;
        transition: transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
    }

    .chat-list-page #expert-list .btn-call:hover {
        transform: translateY(-1px);
    }

    .chat-list-page #expert-list .btn-call.disabled,
    .chat-list-page #expert-list .btn-call[disabled],
    .chat-list-page #expert-list .btn-call[style*="Unavailable"] {
        background: #5b6473 !important;
        color: #fff !important;
        box-shadow: none !important;
    }

    .chat-list-page #expert-list .btn-call svg,
    .chat-list-page #expert-list .btn-call svg path {
        fill: currentColor !important;
    }

    .chat-list-page #expert-list .must-try-badge {
        top: 12px;
        left: 14px;
        z-index: 2;
        background: linear-gradient(135deg, var(--theme-purple-dark), #7d54b1);
        border-radius: 999px;
        padding: 0.28rem 0.7rem;
        letter-spacing: 0.04em;
        color: #fff !important;
    }

    .chat-list-page #expert-list .status-badge-txt {
        margin-top: 0.35rem;
        font-size: 12px;
        font-weight: 700;
    }

    .chat-list-page #expert-list .status-badge.specific-Clr-Online,
    .chat-list-page #expert-list .status-badge.specific-Clr-Busy,
    .chat-list-page #expert-list .status-badge.specific-Clr-Offline {
        box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.94);
    }

    .chat-list-page #expert-list .status-badge-txt.text-center {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 10px;
        border-radius: 20px;
        box-shadow: 0 8px 14px rgba(0, 0, 0, 0.06);
    }

    .chat-list-page #expert-list .specific-Clr-Online.status-badge-txt {
        background: rgba(40, 167, 69, 0.1);
    }

    .chat-list-page #expert-list .specific-Clr-Busy.status-badge-txt {
        background: rgba(220, 53, 69, 0.1);
    }

    .chat-list-page #expert-list .specific-Clr-Offline.status-badge-txt {
        background: rgba(108, 117, 125, 0.1);
    }

    .chat-list-page .btn-load-more {
        border: 0;
        border-radius: 999px;
        background: linear-gradient(135deg, var(--theme-purple-dark) 0%, #6f43a2 100%);
        color: #fff;
        padding: 0.85rem 1.6rem;
        box-shadow: 0 16px 32px rgba(46, 16, 70, 0.18);
    }

    .chat-list-page #intake .modal-dialog {
        max-width: 940px;
        padding: 0.75rem;
    }

    .chat-list-page #intake .modal-content {
        border: 0;
        border-radius: 24px;
        overflow: hidden;
        background:#fff;
        box-shadow: 0 28px 60px rgba(40, 14, 61, 0.24);
    }

    .chat-list-page #intake .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.15rem 1.5rem;
        border-bottom: 0;
        background: linear-gradient(135deg, var(--theme-purple-dark) 0%, #6f43a2 100%);
        color: #fff;
    }

    .chat-list-page #intake .modal-title {
        margin: 0;
        color: #fff;
        font-weight: 700;
        letter-spacing: -0.01em;
    }

    .chat-list-page #intake .modal-header .btn-primary {
        border: 1px solid rgba(255, 255, 255, 0.25);
        background: rgba(255, 255, 255, 0.14);
        color: #fff;
        border-radius: 999px;
        min-height: 40px;
        min-width: 92px;
        font-weight: 700;
        box-shadow: none;
    }

    .chat-list-page #intake .modal-body {
        padding: 0 0 1.25rem;
        background: transparent;
    }

    .chat-list-page #intake .body {
        background: transparent !important;
    }

    .chat-list-page #intake form#intakeForm {
        padding: 1.35rem 1.4rem 0 !important;
    }

    .chat-list-page #intake .form-group label,
    .chat-list-page #intake label {
        display: inline-block;
        margin-bottom: 0.45rem;
        color: #2f2440;
        font-weight: 700;
        font-size: 0.94rem;
    }

    .chat-list-page #intake .form-control,
    .chat-list-page #intake .select2-container--default .select2-selection--single,
    .chat-list-page #intake .country-dropdown-container {
        border-radius: 14px !important;
        border: 1px solid rgba(91, 43, 134, 0.14) !important;
        box-shadow: 0 8px 18px rgba(62, 30, 95, 0.05);
        min-height: 50px;
        background: #fff;
    }

    .chat-list-page #intake input.form-control,
    .chat-list-page #intake select.form-control {
        padding: 0.78rem 0.95rem;
    }

    .chat-list-page #intake .form-control:focus,
    .chat-list-page #intake .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: rgba(91, 43, 134, 0.42) !important;
        box-shadow: 0 0 0 4px rgba(91, 43, 134, 0.12) !important;
    }

    .chat-list-page #intake .country-dropdown-container {
        display: flex;
        align-items: stretch;
        padding: 0;
        overflow: hidden;
    }

    .chat-list-page #intake .country-dropdown-container .form-control,
    .chat-list-page #intake .country-dropdown-container .select2-container--default .select2-selection--single {
        min-height: 48px;
        height: 100%;
        border: 0 !important;
        box-shadow: none !important;
        border-radius: 0 !important;
    }

    .chat-list-page #intake .country-dropdown-container select {
        flex: 0 0 92px;
        max-width: 92px;
        width: 92px !important;
        border-right: 1px solid rgba(91, 43, 134, 0.12) !important;
        background: rgba(91, 43, 134, 0.04);
        font-size: 14px !important;
        font-weight: 700;
        text-align: center;
        text-align-last: center;
    }

    .chat-list-page #intake .country-dropdown-container .select2-container {
        flex: 0 0 92px !important;
        max-width: 92px !important;
        width: 92px !important;
    }

    .chat-list-page #intake .country-dropdown-container .select2-container--default .select2-selection--single {
        padding-left: 0.15rem;
        padding-right: 1.35rem;
        text-align:center;
        font-size: 16px !important;
        font-weight: 700;
        text-align: center;
    }

    .chat-list-page #intake .country-dropdown-container .select2-container--default .select2-selection__rendered {
        padding-left: 0.2rem !important;
        padding-right: 0.2rem !important;
        text-align: center;
    }

    .chat-list-page #intake .country-dropdown-container input {
        flex: 1 1 auto;
        width: 100% !important;
        min-width: 0;
        padding-left: 0.95rem !important;
        padding-right: 0.95rem !important;
    }

    .chat-list-page #intake .btn-group-toggle {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
        margin-top: 0.25rem;
    }

    .chat-list-page #intake .btn-group-toggle .btn-info {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 94px;
        min-height: 44px;
        margin: 0 !important;
        padding: 0.7rem 1rem;
        border: 1px solid rgba(91, 43, 134, 0.16);
        border-radius: 999px !important;
        background: rgba(91, 43, 134, 0.05) !important;
        color: var(--theme-purple-dark) !important;
        font-weight: 700;
        box-shadow: none !important;
    }

    .chat-list-page #intake .btn-group-toggle .btn-info.active,
    .chat-list-page #intake .btn-group-toggle .btn-info:hover,
    .chat-list-page #intake .btn-group-toggle .btn-info:focus {
        border-color: var(--theme-purple-dark);
        background: var(--theme-purple-dark) !important;
        color: #fff !important;
        box-shadow: 0 12px 20px rgba(91, 43, 134, 0.18) !important;
    }

    .chat-list-page #intake .btn-group-toggle .btn-info input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .chat-list-page #intake .row > .col-12.col-md-12.py-3 {
        padding-top: 0.5rem !important;
    }

    .chat-list-page #intake #loaderintakeBtn,
    .chat-list-page #intake #intakeBtn {
        min-height: 52px;
        border: 0;
        border-radius: 16px;
        font-weight: 700;
        letter-spacing: 0.01em;
        box-shadow: 0 16px 28px rgba(46, 16, 70, 0.18);
    }

    .chat-list-page #intake #loaderintakeBtn,
    .chat-list-page #intake #intakeBtn,
    .chat-list-page #intake #loaderintakeBtn:hover,
    .chat-list-page #intake #intakeBtn:hover {
        background: linear-gradient(135deg, var(--theme-purple-dark) 0%, #6f43a2 100%);
        color: #fff;
    }

    .chat-list-page #intake .spinner-border {
        width: 1rem;
        height: 1rem;
    }

    @media (max-width: 767.98px) {
        .chat-list-page .expert-search-section {
            padding-top: 0.75rem;
        }

        .chat-list-page .expert-search-form {
            border-radius: 18px;
            padding: 0.85rem;
        }

        .chat-list-page .expert-search-form .round {
            gap: 0.65rem;
        }

        .chat-list-page .expert-search-form .row > [class*="col-"] {
            padding-left: 0.35rem;
            padding-right: 0.35rem;
        }

        .chat-list-page .expert-search-form .bg-white,
        .chat-list-page .expert-search-form .form-control,
        .chat-list-page .expert-search-form select {
            min-height: 44px;
            font-size: 13px;
        }

        .chat-list-page .expert-search-form h1 {
            font-size: 18px !important;
            line-height: 1.25;
            margin-bottom: 0;
        }

        .chat-list-page .searchIcon1 {
            flex-shrink: 0;
            margin-left: 0.75rem;
        }

        .chat-list-page .search-box .search-btn {
            min-width: 36px;
            min-height: 36px;
        }

        .chat-list-page #expert-list .chat-astrologer-card {
            border-radius: 20px;
            padding: 1.1rem;
            min-height: 220px;
        }

        .chat-list-page #expert-list .chat-card-shell {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 0.85rem;
        }

        .chat-list-page #expert-list .chat-card-header {
            align-items: flex-start;
            gap: 0.85rem;
            width: 100%;
        }

        .chat-list-page #expert-list .chat-card-avatar,
        .chat-list-page #expert-list .psychic-presence {
            width: 74px;
            min-width: 74px;
        }

        .chat-list-page #expert-list .chat-card-avatar img,
        .chat-list-page #expert-list .psyich-img img {
            width: 70px;
            height: 70px;
        }

        .chat-list-page #expert-list .chat-card-status {
            margin-top: 0.45rem;
        }

        .chat-list-page #expert-list .chat-card-link,
        .chat-list-page #expert-list .w-100.color-sblack,
        .chat-list-page #expert-list .w-100.colorblack {
            display: block;
            width: 100%;
            min-width: 0;
            min-height: 0;
        }

        .chat-list-page #expert-list .chat-card-title {
            font-size: 1.02rem !important;
            line-height: 1.3;
        }

        .chat-list-page #expert-list .font-13.d-block,
        .chat-list-page #expert-list .font-weight-semi-bold.d-flex {
            font-size: 0.83rem !important;
            line-height: 1.4;
        }

        .chat-list-page #expert-list .psy-review-section {
            flex-wrap: wrap;
            align-items: flex-start;
            gap: 0.35rem 0.75rem;
        }

        .chat-list-page #expert-list .chat-card-action,
        .chat-list-page #expert-list .responsiveChatBtn {
            display: block;
            width: 100%;
            min-width: 100%;
            margin-top: 0.75rem !important;
            margin-left: 0 !important;
            padding: 0;
            align-self: stretch;
            position: static !important;
            left: auto !important;
            right: auto !important;
            transform: none !important;
            clear: both;
        }

        .chat-list-page #expert-list .btn-call {
            display: flex !important;
            height: 42px !important;
            font-size: 13px !important;
            width: 100% !important;
            margin: 0 !important;
            align-items: center !important;
            justify-content: center !important;
            max-width: 100% !important;
        }

        .chat-list-page .btn-load-more {
            width: 100%;
            max-width: 280px;
            padding: 0.8rem 1.2rem;
        }

        .chat-list-page #intake .modal-dialog {
            max-width: 100%;
            padding: 0.35rem;
            margin: 0.75rem auto;
        }

        .chat-list-page #intake .modal-content {
            border-radius: 20px;
        }

        .chat-list-page #intake .modal-header {
            padding: 1rem 1rem 0.95rem;
            align-items: flex-start;
        }

        .chat-list-page #intake .modal-title {
            font-size: 1rem;
        }

        .chat-list-page #intake form#intakeForm {
            padding: 0.9rem 0.9rem 0 !important;
        }

        .chat-list-page #intake .country-dropdown-container {
            flex-direction: row;
        }

        .chat-list-page #intake .country-dropdown-container select {
            flex: 0 0 88px;
            max-width: 88px;
            width: 88px !important;
        }

        .chat-list-page #intake .country-dropdown-container .select2-container {
            flex: 0 0 88px !important;
            max-width: 88px !important;
            width: 88px !important;
        }

        .chat-list-page #intake .btn-group-toggle .btn-info {
            min-width: calc(50% - 0.35rem);
            flex: 1 1 calc(50% - 0.35rem);
        }

        .chat-list-page #intake .form-group label,
        .chat-list-page #intake label {
            font-size: 0.84rem;
            margin-bottom: 0.3rem;
        }

        .chat-list-page #intake .form-control,
        .chat-list-page #intake .select2-container--default .select2-selection--single,
        .chat-list-page #intake .country-dropdown-container {
            min-height: 42px;
        }

        .chat-list-page #intake input.form-control,
        .chat-list-page #intake select.form-control,
        .chat-list-page #intake .select2-container--default .select2-selection--single {
            font-size: 13px !important;
        }

        .chat-list-page #intake input.form-control,
        .chat-list-page #intake select.form-control {
            padding: 0.62rem 0.8rem;
        }

        .chat-list-page #intake .country-dropdown-container .select2-container--default .select2-selection__rendered {
            font-size: 13px !important;
            line-height: 42px !important;
        }

        .chat-list-page #intake .btn-group-toggle {
            gap: 0.5rem;
        }

        .chat-list-page #intake .btn-group-toggle .btn-info {
            min-height: 38px;
            padding: 0.55rem 0.7rem;
            font-size: 12px !important;
        }

        .chat-list-page #intake #loaderintakeBtn,
        .chat-list-page #intake #intakeBtn {
            min-height: 46px;
            font-size: 14px;
        }
    }

    @media (max-width: 575px) {
        .chat-list-page .expert-search-form {
            padding: 0.75rem;
            border-radius: 16px;
        }

        .chat-list-page .expert-search-form .row {
            margin-left: -0.2rem;
            margin-right: -0.2rem;
        }

        .chat-list-page .expert-search-form .row > [class*="col-"] {
            padding-left: 0.2rem;
            padding-right: 0.2rem;
        }

        .chat-list-page .expert-search-form h1 {
            font-size: 16px !important;
        }

        .chat-list-page .expert-search-form .bg-white,
        .chat-list-page .expert-search-form .form-control,
        .chat-list-page .expert-search-form select {
            min-height: 40px;
            font-size: 12px;
            border-radius: 12px !important;
        }

        .chat-list-page #experts {
            overflow: visible !important;
        }

        .chat-list-page #expert-list {
            padding-top: 1rem !important;
        }

        .chat-list-page #expert-list .chat-astrologer-card {
            padding: 0.85rem;
            border-radius: 18px;
            min-height: 235px;
        }

        .chat-list-page #expert-list .chat-card-header {
            gap: 0.7rem;
            align-items: flex-start;
        }

        .chat-list-page #expert-list .chat-card-avatar,
        .chat-list-page #expert-list .psychic-presence {
            width: 64px;
            min-width: 64px;
        }

        .chat-list-page #expert-list .chat-card-avatar img,
        .chat-list-page #expert-list .psyich-img img {
            width: 60px;
            height: 60px;
        }

        .chat-list-page #expert-list .chat-card-title {
            font-size: 0.92rem !important;
        }

        .chat-list-page #expert-list .chat-card-link {
            margin-bottom: 0;
        }

        .chat-list-page #expert-list .chat-card-footer {
            margin-top: 0.45rem;
        }

        .chat-list-page #expert-list .font-13.d-block,
        .chat-list-page #expert-list .font-weight-semi-bold.d-flex {
            font-size: 0.79rem !important;
            margin-bottom: 0.15rem;
        }

        .chat-list-page #expert-list .status-badge-txt {
            font-size: 11px;
        }

        .chat-list-page #expert-list .status-badge.specific-Clr-Online,
        .chat-list-page #expert-list .status-badge.specific-Clr-Busy,
        .chat-list-page #expert-list .status-badge.specific-Clr-Offline {
            position: static;
            display: block;
            margin: 0 auto;
        }

        .chat-list-page #expert-list .status-badge-txt.text-center {
            padding: 3px 8px;
            min-height: auto;
        }

        .chat-list-page #expert-list .must-try-badge {
            top: 10px;
            left: 10px;
            padding: 0.22rem 0.55rem;
            font-size: 10px !important;
        }

        .chat-list-page #expert-list .btn-call {
            width: 100% !important;
            height: 40px !important;
            border-radius: 10px !important;
            font-size: 12px !important;
            padding: 0 12px !important;
            justify-content: center !important;
            white-space: nowrap;
            margin-left: 0 !important;
            position: static !important;
            left: auto !important;
            transform: none !important;
        }

        .chat-list-page #expert-list .chat-card-action,
        .chat-list-page #expert-list .responsiveChatBtn {
            margin-top: 1rem !important;
            width: 100% !important;
            max-width: 100% !important;
            flex: 0 0 100%;
            padding-top: 0.15rem;
            position: static !important;
            left: auto !important;
            transform: none !important;
        }

        .chat-list-page #intake .modal-header {
            flex-direction: column;
        }

        .chat-list-page #intake .modal-header .btn-primary {
            width: 100%;
        }

        .chat-list-page #intake .country-dropdown-container {
            display: flex;
            flex-direction: row;
            flex-wrap: nowrap;
            align-items: stretch;
        }

        .chat-list-page #intake .country-dropdown-container select {
            flex: 0 0 74px;
            max-width: 74px;
            width: 74px !important;
            border-right: 1px solid rgba(91, 43, 134, 0.12) !important;
            border-bottom: 0 !important;
        }

        .chat-list-page #intake .country-dropdown-container .select2-container {
            flex: 0 0 74px !important;
            max-width: 74px !important;
            width: 74px !important;
        }

        .chat-list-page #intake .country-dropdown-container input {
            flex: 1 1 auto;
            width: 1% !important;
            min-width: 0;
        }

        .chat-list-page #intake .btn-group-toggle .btn-info {
            min-width: 100%;
            flex: 1 1 100%;
        }

        .chat-list-page #intake .modal-dialog {
            margin: 0.45rem auto;
            padding: 0.2rem;
        }

        .chat-list-page #intake .modal-content {
            border-radius: 16px;
        }

        .chat-list-page #intake .modal-header {
            padding: 0.85rem 0.85rem 0.75rem;
        }

        .chat-list-page #intake .modal-title {
            font-size: 0.95rem;
        }

        .chat-list-page #intake form#intakeForm {
            padding: 0.8rem 0.8rem 0 !important;
        }

        .chat-list-page #intake .row > [class*="col-"] {
            padding-top: 0.35rem !important;
            padding-bottom: 0.35rem !important;
        }

        .chat-list-page #intake .form-group label,
        .chat-list-page #intake label {
            font-size: 0.8rem;
        }

        .chat-list-page #intake .form-control,
        .chat-list-page #intake .select2-container--default .select2-selection--single,
        .chat-list-page #intake .country-dropdown-container {
            min-height: 40px;
        }

        .chat-list-page #intake input.form-control,
        .chat-list-page #intake select.form-control,
        .chat-list-page #intake .select2-container--default .select2-selection--single,
        .chat-list-page #intake .country-dropdown-container .select2-container--default .select2-selection__rendered {
            font-size: 12px !important;
        }

        .chat-list-page #intake #loaderintakeBtn,
        .chat-list-page #intake #intakeBtn {
            min-height: 42px;
            font-size: 13px;
            border-radius: 14px;
        }
    }
</style>
<div class="chat-list-page">
<!-- <div class="pt-1 pb-1 bg-red d-none d-md-block astroway-breadcrumb">
    <div class="container">
        <div class="row afterLoginDisplay">
            <div class="col-md-12 d-flex align-items-center">

                <span style="text-transform: capitalize; ">
                    <span class="text-white breadcrumbs">
                        <a href="<?php echo e(route('front.home')); ?>" style="color:white;text-decoration:none">
                            <i class="fa fa-home font-18"></i>
                        </a>
                        <i class="fa fa-chevron-right"></i> <span class="breadcrumbtext">Chat With <?php echo e($professionTitle); ?></span>
                    </span>
                </span>

            </div>
        </div>
    </div>
</div> -->


<div class="py-md-3 expert-search-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12" id="experts" style="overflow:hidden;">
                <div id="expert-search" class="my-3 my-md-0">
                    <!--For Serach Component-->
                    <div class="expert-search-form">
                        <div class="row mx-auto px-2 px-md-0 flex-md-nowrap align-items-center round">
                            <div
                                class="col-12 col-md-3 col-sm-auto text-left d-flex justify-content-between align-items-center w-100 px-0">
                                <div class="toolbar-title-box w-100">
                                    <span class="toolbar-title-icon"><i class="fa-regular fa-file-lines"></i></span>
                                    <h1 class="font-22 font-weight-bold">Chat With <?php echo e($professionTitle); ?></h1>
                                </div>
                                
                                <div class="searchIcon1 d-none">
                                    <i id="searchIcon" class="fa-solid fa-filter" onClick="toggleSearchBox()"></i>
                                    <i id="closeIcon" class="fa-solid fa-xmark close-icon d-none" onClick="toggleSearchBox()"></i>

                                </div>

                            </div>
                            <div class="col-ms-12 col-md-3 d-none d-md-block" id="searchExpert">
                                <form action="<?php echo e(route('front.chatList')); ?>" method="GET">
                                    <div class="search-box">
                                        <input value="<?php echo e(isset($searchTerm) ? $searchTerm : ''); ?>"
                                            class="form-control rounded" name="s" placeholder="Search <?php echo e(ucfirst($professionTitle)); ?>s"
                                            type="search" autocomplete="off">
                                        <button type="submit" class="btn search-btn" id="search-button">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <div class="col-ms-12 col-md-2 d-none d-md-flex nowrap align-items-center pl-md-0 pt-2 pb-2 "
                                id="sortExpert">
                                <select class="form-control font13 rounded" name="sortBy" onchange="onSortExpertList()"
                                    id="psychicOrderBy">
                                    <option value="1" <?php echo e($sortBy == '1' ? 'selected' : ''); ?>>Sort Filter</option>
                                    <option value="experienceLowToHigh"
                                        <?php echo e($sortBy == 'experienceLowToHigh' ? 'selected' : ''); ?>>Low Experience</option>
                                    <option value="experienceHighToLow"
                                        <?php echo e($sortBy == 'experienceHighToLow' ? 'selected' : ''); ?>>High Experience
                                    </option>
                                    <option value="priceLowToHigh" <?php echo e($sortBy == 'priceLowToHigh' ? 'selected' : ''); ?>>
                                        Lowest Price</option>
                                    <option value="priceHighToLow" <?php echo e($sortBy == 'priceHighToLow' ? 'selected' : ''); ?>>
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
                                <button type="button" id="clearButton" class="btn btn-secondary">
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



<div class="containers">
    <div class="row">
        <div class="col-lg-12 expert-search-section-height">
            <div id="expert-list" class="py-4 ">

                <?php $__currentLoopData = $getAstrologer; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $astrologer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div id="ATAAIOfferTile" class="overflow-hidden expertOnline ask-guruji chat-astrologer-card"
                    data-astrologer-id="<?php echo e($astrologer['id']); ?>" data-astrologer-name="<?php echo e($astrologer['name']); ?>">
                    <?php if($astrologer['is_boosted'] == 1): ?>
                    <span class="must-try-badge font-10 position-absolute font-weight-semi text-center align-items-center justify-content-center text-white">Sponsored</span>
                    <?php endif; ?>

                    <div class="chat-card-shell">
                        <a href="<?php echo e(route('front.astrologerDetails', ['slug' => $astrologer['slug']])); ?>" class="chat-card-link">
                            <div class="chat-card-header">
                                <div class="chat-card-avatar position-relative psychic-presence status-online" data-status="online">
                                    <div class="psyich-img position-relative">
                                        <?php
                                            $profileImage = $astrologer['profileImage'];
                                            $s3Url = env('AWS_URL', 'https://yuvaastrodevbucket.s3.ap-south-1.amazonaws.com');
                                            $defaultImage = asset('build/assets/images/person.png');
                                            
                                            if (Str::startsWith($profileImage, ['http://', 'https://'])) {
                                                $primarySrc = $profileImage;
                                            } else {
                                                $primarySrc = $s3Url . '/' . ltrim($profileImage, '/');
                                            }
                                        ?>

                                        <?php if($profileImage): ?>
                                            <img width="85" height="85" style="border-radius:50%;" loading="lazy" 
                                                src="<?php echo e($primarySrc); ?>" 
                                                onerror="this.onerror=null;this.src='<?php echo e(asset($profileImage)); ?>';this.onerror=function(){this.src='<?php echo e($defaultImage); ?>';};" 
                                                alt="<?php echo e($astrologer['name']); ?>" 
                                                onclick="openImage('<?php echo e($profileImage); ?>')" />
                                        <?php else: ?>
                                            <img src="<?php echo e($defaultImage); ?>" width="85" height="85" style="border-radius:50%;" alt="<?php echo e($astrologer['name']); ?>">
                                        <?php endif; ?>
                                    </div>
                                    <div class="chat-card-status">
                                        <?php if($astrologer['chatStatus'] == 'Busy'): ?>
                                        <div class="status-badge specific-Clr-Busy" title="Busy"></div>
                                        <div class="status-badge-txt text-center specific-Clr-Busy"><span class="status-badge-txt specific-Clr-Busy tooltipex"><?php echo e($astrologer['chatStatus']); ?></span></div>
                                        <?php elseif($astrologer['chatStatus'] == 'Offline' || empty($astrologer['chatStatus'])): ?>
                                        <?php if($astrologer['emergencyChatStatus'] && $astrologer['chatStatus'] == 'Offline'): ?>
                                        <div class="status-badge specific-Clr-Busy" title="Emergency"></div>
                                        <div class="status-badge-txt text-center specific-Clr-Busy"><span class="status-badge-txt specific-Clr-Busy tooltipex">Emergency</span></div>
                                        <?php else: ?>
                                        <div class="status-badge specific-Clr-Offline" title="Offline"></div>
                                        <div class="status-badge-txt text-center specific-Clr-Offline">
                                            <!-- <span class="status-badge-txt specific-Clr-Offline tooltipex"><?php echo e($astrologer['chatStatus'] ?? 'Offline'); ?></span> -->
                                        </div>
                                        <?php endif; ?>
                                        <?php else: ?>
                                        <div class="status-badge specific-Clr-Online" title="Online"></div>
                                        <div class="status-badge-txt text-center specific-Clr-Online">
                                            <!-- <span class="status-badge-txt specific-Clr-Online tooltipex"><?php echo e($astrologer['chatStatus']); ?></span> -->
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="w-100 color-sblack">
                                    <span class="chat-card-title color-sblack font-weight-bold font16 mt-0 ml-0 mr-0 mb-0 p-0 text-capitalize d-block" data-toggle="tooltip" title="" style="font-weight: bold;"><?php echo e($astrologer['name']); ?>

                                        <svg id="Layer_1" height="16" width="16" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 106.11 122.88">
                                            <defs>
                                                <style>
                                                    .cls-1 {
                                                        fill-rule: evenodd;
                                                    }
                                                </style>
                                            </defs>
                                            <title>secure</title>
                                            <path class="cls-1" d="M56.36,2.44A104.34,104.34,0,0,0,79.77,13.9a48.25,48.25,0,0,0,19.08,2.57l6.71-.61.33,6.74c1.23,24.79-2.77,46.33-11.16,63.32C86,103.6,72.58,116.37,55.35,122.85l-4.48,0c-16.84-6.15-30.16-18.57-39-36.47C3.62,69.58-.61,47.88.07,22l.18-6.65,6.61.34A64.65,64.65,0,0,0,28.23,13.5,60.59,60.59,0,0,0,48.92,2.79L52.51,0l3.85,2.44ZM52.93,19.3C66.46,27.88,78.68,31.94,89.17,31,91,68,77.32,96.28,53.07,105.41c-23.43-8.55-37.28-35.85-36.25-75,12.31.65,24.4-2,36.11-11.11ZM45.51,61.61a28.89,28.89,0,0,1,2.64,2.56,104.48,104.48,0,0,1,8.27-11.51c8.24-9.95,5.78-9.3,17.21-9.3L72,45.12a135.91,135.91,0,0,0-11.8,15.3,163.85,163.85,0,0,0-10.76,17.9l-1,1.91-.91-1.94a47.17,47.17,0,0,0-6.09-9.87,33.4,33.4,0,0,0-7.75-7.12c1.49-4.89,8.59-2.38,11.77.31Zm7.38-53.7c17.38,11,33.07,16.22,46.55,15,2.35,47.59-15.23,82.17-46.37,93.9C23,105.82,5.21,72.45,6.53,22.18,22.34,23,37.86,19.59,52.89,7.91Z" />
                                        </svg></span>
                                    <span class="font-13 d-block color-red">
                                        <img src="<?php echo e(asset('frontend/homeimage/horoscope2.svg')); ?>" height="16" width="16" alt="">&nbsp;
                                        <?php echo e(implode(' | ', array_slice(explode(',', $astrologer['primarySkill']), 0, 3) )); ?>

                                    </span>
                                    <span class="font-13 d-block exp-language">
                                        <img src="<?php echo e(asset('frontend/homeimage/language-icon.svg')); ?>" height="16" width="16" alt="">&nbsp;
                                        <?php echo e(implode(' | ',  array_slice(explode(',', $astrologer['languageKnown']), 0, 3) )); ?></span>
                                    <span class="font-13 d-block"><img src="<?php echo e(asset('frontend/homeimage/experience-expert-icon.svg')); ?>" height="16" width="16" alt="">&nbsp; Experience :<?php echo e($astrologer['experienceInYears']); ?> Years</span>
                                    <?php if($astrologer['emergencyChatStatus']): ?>
                                    <span class="font-13 font-weight-semi-bold d-flex">
                                        <?php if(systemflag('walletType') == 'Coin'): ?>
                                        <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                        <?php else: ?>
                                        <?php echo e($currency['value']); ?>

                                        <?php endif; ?>
                                        <?php echo e($astrologer['emergency_chat_charge']); ?>/Min</span>
                                    </span>
                                    <?php elseif($astrologer['isFreeAvailable'] == true): ?>
                                    <span class="font-13 font-weight-semi-bold d-flex">
                                        <span class="exprt-price">&nbsp; <del>
                                                <?php if(systemflag('walletType') == 'Coin'): ?>
                                                <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                                <?php else: ?>
                                                <?php echo e($currency['value']); ?>

                                                <?php endif; ?>
                                                <?php echo e($astrologer['charge']); ?></del>/Min</span>
                                        <span class="free-badge text-uppercase color-red ml-2">Free</span>
                                    </span>
                                    <?php else: ?>
                                    <span class="font-13 font-weight-semi-bold d-flex">
                                        <span class="exprt-price">&nbsp;
                                            <?php if(systemflag('walletType') == 'Coin'): ?>
                                            <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                            <?php else: ?>
                                            <?php echo e($currency['value']); ?>

                                            <?php endif; ?>
                                            <?php echo e($astrologer['charge']); ?>/Min</span>
                                    </span>
                                    <?php endif; ?>
                                    <div class="chat-card-footer">
                                        <div class="psy-review-section">
                                            <div>
                                                <span class="colorblack font-12 m-0 p-0 d-block">
                                                    <span class="rating-value" style="font-size: 14px;font-weight: bold;"><?php echo e($astrologer['rating']); ?></span>
                                                    <span>
                                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                                            <?php if($i <=$astrologer['rating']): ?>
                                                            <i class="fas fa-star filled-star" style="font-size:10px"></i>
                                                            <?php else: ?>
                                                            <i class="far fa-star empty-star" style="font-size:10px"></i>
                                                            <?php endif; ?>
                                                        <?php endfor; ?>
                                                    </span>
                                                </span>
                                            </div>
                                            <div><span style="color: gray;font-size: 12px"><?php echo e($astrologer['totalOrder'] ?? 0); ?> Sessions</span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>

                        <div class="chat-card-action responsiveChatBtn">
                            <?php if($astrologer['chatStatus'] == 'Busy' || $astrologer['chatStatus'] == 'Offline' || empty($astrologer['chatStatus'])): ?>
                            <?php if($astrologer['emergencyChatStatus'] && $astrologer['chatStatus'] == 'Offline'): ?>
                            <a class="btn-block btn btn-call align-items-center" href="javascript:void(0)" role="button" data-toggle="modal" data-bs-toggle="modal" <?php if(!authcheck()): ?> data-target="#loginSignUp" data-bs-target="#loginSignUp" <?php else: ?> data-target="#intake" data-bs-target="#intake" <?php endif; ?>>
                                <svg id="Layer_1" height="18" width="18" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 122.88 113.94"><defs><style>.cls-1 { fill-rule: evenodd; }</style></defs><title>messenger-chat-bubble</title><path class="cls-1" d="M3.77,0H119.11a3.79,3.79,0,0,1,3.77,3.77V80.94a3.79,3.79,0,0,1-3.77,3.78H61.44l-29.1,21.62c-9.61,9.13-16.08,11.45-15.15-1V84.72H3.77A3.79,3.79,0,0,1,0,80.94V3.77A3.79,3.79,0,0,1,3.77,0ZM62.92,34.34a7.12,7.12,0,1,1-7.12,7.11,7.11,7.11,0,0,1,7.12-7.11Zm27.19,0A7.12,7.12,0,1,1,83,41.45a7.11,7.11,0,0,1,7.11-7.11Zm-54.39,0a7.12,7.12,0,1,1-7.11,7.11,7.11,7.11,0,0,1,7.11-7.11Z" /></svg> <span>Chat</span>
                            </a>
                            <?php else: ?>
                            <a class="btn-block btn btn-call align-items-center" style="font-size: 14px !important;"><svg id="Layer_1" height="18" width="18" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 122.88 113.94"><defs><style>.cls-1 { fill-rule: evenodd; }</style></defs><title>messenger-chat-bubble</title><path class="cls-1" d="M3.77,0H119.11a3.79,3.79,0,0,1,3.77,3.77V80.94a3.79,3.79,0,0,1-3.77,3.78H61.44l-29.1,21.62c-9.61,9.13-16.08,11.45-15.15-1V84.72H3.77A3.79,3.79,0,0,1,0,80.94V3.77A3.79,3.79,0,0,1,3.77,0ZM62.92,34.34a7.12,7.12,0,1,1-7.12,7.11,7.11,7.11,0,0,1,7.12-7.11Zm27.19,0A7.12,7.12,0,1,1,83,41.45a7.11,7.11,0,0,1,7.11-7.11Zm-54.39,0a7.12,7.12,0,1,1-7.11,7.11,7.11,7.11,0,0,1,7.11-7.11Z" /></svg> <span>Chat</span></a>
                            <?php endif; ?>
                            <?php elseif($astrologer['chat_sections'] == 0 || $Chatsection['value'] == 0): ?>
                            <a class="btn-block btn btn-call align-items-center disabled"><svg id="Layer_1" height="18" width="18" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 122.88 113.94"><defs><style>.cls-1 { fill-rule: evenodd; }</style></defs><title>messenger-chat-bubble</title><path class="cls-1" d="M3.77,0H119.11a3.79,3.79,0,0,1,3.77,3.77V80.94a3.79,3.79,0,0,1-3.77,3.78H61.44l-29.1,21.62c-9.61,9.13-16.08,11.45-15.15-1V84.72H3.77A3.79,3.79,0,0,1,0,80.94V3.77A3.79,3.79,0,0,1,3.77,0ZM62.92,34.34a7.12,7.12,0,1,1-7.12,7.11,7.11,7.11,0,0,1,7.12-7.11Zm27.19,0A7.12,7.12,0,1,1,83,41.45a7.11,7.11,0,0,1,7.11-7.11Zm-54.39,0a7.12,7.12,0,1,1-7.11,7.11,7.11,7.11,0,0,1,7.11-7.11Z" /></svg> <span>Chat</span></a>
                            <?php else: ?>
                            <a class="btn-block btn btn-call align-items-center" role="button" data-toggle="modal" <?php if(!authcheck()): ?> data-target="#loginSignUp" <?php else: ?> data-target="#intake" <?php endif; ?>><svg id="Layer_1" height="18" width="18" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 122.88 113.94"><defs><style>.cls-1 { fill-rule: evenodd; }</style></defs><title>messenger-chat-bubble</title><path class="cls-1" d="M3.77,0H119.11a3.79,3.79,0,0,1,3.77,3.77V80.94a3.79,3.79,0,0,1-3.77,3.78H61.44l-29.1,21.62c-9.61,9.13-16.08,11.45-15.15-1V84.72H3.77A3.79,3.79,0,0,1,0,80.94V3.77A3.79,3.79,0,0,1,3.77,0ZM62.92,34.34a7.12,7.12,0,1,1-7.12,7.11,7.11,7.11,0,0,1,7.12-7.11Zm27.19,0A7.12,7.12,0,1,1,83,41.45a7.11,7.11,0,0,1,7.11-7.11Zm-54.39,0a7.12,7.12,0,1,1-7.11,7.11,7.11,7.11,0,0,1,7.11-7.11Z" /></svg> <span>Chat</span></a>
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



@endphp

<style>
    /* Modern Purple Mockup Redesign for Intake Modal */
    #intake.modal .modal-content {
        border-radius: 24px;
        border: none;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        overflow: hidden;
        background: #fff;
    }

    #intake.modal .modal-header {
        background: #613994; /* Primary Purple from Mockup */
        border: none;
        padding: 1.2rem 2.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    #intake.modal .modal-title {
        font-size: 1.5rem;
        color: #ffffff;
        font-weight: 700;
        margin-bottom: 0;
    }

    #intake.modal .btn-close-modal {
        background: rgba(255, 255, 255, 0.2);
        border: 1.5px solid rgba(255, 255, 255, 0.4);
        color: #ffffff;
        padding: 6px 20px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 0.9rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    #intake.modal .btn-close-modal:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.05);
    }

    #intake.modal .modal-body {
        padding: 2.5rem;
    }

    #intake.modal .form-group label {
        font-weight: 700;
        color: #333;
        font-size: 1rem;
        margin-bottom: 10px;
        display: block;
    }

    #intake.modal .form-control {
        height: 52px;
        border-radius: 16px;
        border: 1.5px solid #eaeaea;
        font-size: 1rem;
        color: #444;
        padding: 0 20px;
        transition: all 0.3s;
        background-color: #fff;
    }

    #intake.modal .form-control:focus {
        border-color: #613994;
        box-shadow: 0 0 0 4px rgba(97, 57, 148, 0.1);
    }

    #intake.modal .country-code-container {
        display: flex;
        border: 1.5px solid #eaeaea;
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
        height: 52px;
    }

    #intake.modal .country-code-container select {
        border: none !important;
        border-right: 1px solid #eee !important;
        border-radius: 0 !important;
        width: 90px !important;
        background: #fcfcfc !important;
        font-weight: 600;
    }

    #intake.modal .country-code-container input {
        border: none !important;
        flex: 1;
        font-weight: 500;
    }

    /* Duration Chips Styling */
    #intake.modal .duration-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 15px;
    }

    #intake.modal .duration-chips label.btn {
        border: 2px solid #ffcc29; /* Yellow Border from Mockup */
        background: #fff;
        color: #333;
        border-radius: 30px;
        padding: 10px 24px;
        font-size: 0.9rem;
        font-weight: 700;
        margin: 0;
        cursor: pointer;
        transition: all 0.3s ease;
        flex: 0 0 auto;
        text-align: center;
    }

    #intake.modal .duration-chips label.btn:hover {
        background: #ffcc29;
        color: #000;
    }

    #intake.modal .duration-chips label.btn.active {
        background: #ffcc29 !important;
        border-color: #ffcc29 !important;
        color: #000 !important;
        box-shadow: 0 4px 15px rgba(255, 204, 41, 0.3);
    }

    #intake.modal .duration-chips label.btn input {
        display: none;
    }

    /* Action Buttons */
    #intake.modal #intakeBtn {
        background: #613994; /* Theme Purple */
        border: none;
        color: #ffffff;
        font-weight: 700;
        font-size: 1.1rem;
        padding: 16px;
        border-radius: 20px;
        transition: all 0.3s;
        width: 100%;
        margin-top: 2rem;
        box-shadow: 0 8px 25px rgba(97, 57, 148, 0.3);
    }

    #intake.modal #intakeBtn:hover {
        background: #4e2e77;
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(97, 57, 148, 0.4);
    }
</style>

<?php if(Auth::check()): ?>
<div class="modal fade rounded mt-2 mt-md-5 " id="intake" tabindex="-1" role="dialog"
    aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-md modal-dialog-centered">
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
                                                    class="btn btn-block btn-chat px-4 px-md-5 mb-2"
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

<?php $__env->stopSection(); ?>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (!localStorage.getItem("hidemyModal")) {
            var modalElement = document.getElementById('intake');
            if (modalElement) {
                var myModal = new bootstrap.Modal(modalElement);
                myModal.show();

                var closeBtn = document.getElementById('closeModalBtn');
                if (closeBtn) {
                    closeBtn.addEventListener('click', function() {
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
            authcheck = "<?php echo e(authcheck()); ?>";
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
                    // console.log(response);
                    if (response.getAstrologer && response.getAstrologer.data.length > 0) {
                        var html = '';
                        response.getAstrologer.data.forEach(function(astrologer) {
                            html += `
                                  <div id="ATAAIOfferTile" class="overflow-hidden expertOnline ask-guruji chat-astrologer-card" data-astrologer-id="${astrologer.id}" data-astrologer-name="${astrologer.name}">
                                    ${astrologer.is_boosted == 1 ? `
                                        <span class="must-try-badge font-10 position-absolute font-weight-semi text-center align-items-center justify-content-center text-white">Sponsored</span>
                                    ` : ''}
                                    <div class="chat-card-shell">
                                        <a href="${astrologer.slug ? '/astrologer-details/' + astrologer.slug : '#'}" class="chat-card-link">
                                            <div class="chat-card-header">
                                                <div class="chat-card-avatar position-relative psychic-presence status-online" data-status="online">
                                                    <div class="psyich-img position-relative">
                                                        ${astrologer.profileImage ? `
                                                            <img src="/${astrologer.profileImage}" width="85" height="85" style="border-radius:50%;" loading="lazy">
                                                        ` : `
                                                            <img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/images/user-img-new.png')); ?>" width="85" height="85" style="border-radius:50%;">
                                                        `}
                                                    </div>
                                                    <div class="chat-card-status">
                                                        ${astrologer.chatStatus === 'Busy' ? `
                                                            <div class="status-badge specific-Clr-Busy" title="Busy"></div>
                                                            <div class="status-badge-txt text-center specific-Clr-Busy">
                                                                <span class="status-badge-txt specific-Clr-Busy tooltipex">${astrologer.chatStatus}</span>
                                                            </div>
                                                        ` : (astrologer.chatStatus === 'Offline' && astrologer.emergencyChatStatus) ? `
                                                            <div class="status-badge specific-Clr-Busy" title="Emergency"></div>
                                                            <div class="status-badge-txt text-center specific-Clr-Busy">
                                                                <span class="status-badge-txt specific-Clr-Busy tooltipex">Emergency</span>
                                                            </div>
                                                        ` : (astrologer.chatStatus === 'Offline' || !astrologer.chatStatus) ? `
                                                            <div class="status-badge specific-Clr-Offline" title="Offline"></div>
                                                            <div class="status-badge-txt text-center specific-Clr-Offline">
                                                                <span class="status-badge-txt specific-Clr-Offline tooltipex">${astrologer.chatStatus || 'Offline'}</span>
                                                            </div>
                                                        ` : `
                                                            <div class="status-badge specific-Clr-Online" title="Online"></div>
                                                            <div class="status-badge-txt text-center specific-Clr-Online">
                                                                <span class="status-badge-txt specific-Clr-Online tooltipex">${astrologer.chatStatus}</span>
                                                            </div>
                                                        `}
                                                    </div>
                                                </div>

                                                <div class="w-100 colorblack">
                                                    <span class="chat-card-title colorblack font-weight-bold font16 mt-0 ml-0 mr-0 mb-0 p-0 text-capitalize d-block" data-toggle="tooltip" title="" style="font-weight: bold;color: #495057 !important;">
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
                                                    ${astrologer.isFreeAvailable ? `
                                                        <span class="font-13 font-weight-semi-bold d-flex">
                                                            <span class="exprt-price">&nbsp; <del>${astrologer.charge}</del>/Min</span>
                                                            <span class="free-badge text-uppercase color-red ml-2">Free</span>
                                                        </span>
                                                    ` : `
                                                        <span class="font-13 font-weight-semi-bold d-flex">
                                                            <span class="exprt-price">&nbsp; ${astrologer.charge}/Min</span>
                                                        </span>
                                                    `}
                                                    <div class="chat-card-footer">
                                                        <div class="psy-review-section">
                                                            <div>
                                                                <span class="colorblack font-12 m-0 p-0 d-block">
                                                                    <span class="rating-value" style="font-size: 14px;font-weight: bold;">${astrologer.rating}</span>
                                                                    <span>
                                                                        ${Array.from({ length: 5 }, (_, i) => `
                                                                            ${i < astrologer.rating ? `<i class="fas fa-star filled-star" style="font-size:10px"></i>` : `<i class="far fa-star empty-star" style="font-size:10px"></i>`}
                                                                        `).join('')}
                                                                    </span>
                                                                </span>
                                                            </div>
                                                            <div><span style="color: gray;font-size: 12px">${astrologer.totalOrder || 0} Sessions</span></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                        <div class="chat-card-action responsiveChatBtn">
                                            ${astrologer.chatStatus === 'Busy' || astrologer.chatStatus === 'Offline' || !astrologer.chatStatus ? `
                                                ${astrologer.emergencyChatStatus && astrologer.chatStatus === 'Offline' ? `
                                                    <a class="btn-block btn btn-call align-items-center" href="javascript:void(0)" role="button" data-toggle="modal" data-bs-toggle="modal" ${!authcheck ? 'data-target="#loginSignUp" data-bs-target="#loginSignUp"' : 'data-target="#intake" data-bs-target="#intake"'}>
                                                        <svg id="Layer_1" height="18" width="18" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 122.88 113.94"><path class="cls-1" d="M3.77,0H119.11a3.79,3.79,0,0,1,3.77,3.77V80.94a3.79,3.79,0,0,1-3.77,3.78H61.44l-29.1,21.62c-9.61,9.13-16.08,11.45-15.15-1V84.72H3.77A3.79,3.79,0,0,1,0,80.94V3.77A3.79,3.79,0,0,1,3.77,0ZM62.92,34.34a7.12,7.12,0,1,1-7.12,7.11,7.11,7.11,0,0,1,7.12-7.11Zm27.19,0A7.12,7.12,0,1,1,83,41.45a7.11,7.11,0,0,1,7.11-7.11Zm-54.39,0a7.12,7.12,0,1,1-7.11,7.11,7.11,7.11,0,0,1,7.11-7.11Z"/></svg> <span>Chat</span>
                                                    </a>
                                                ` : `
                                                    <a class="btn-block btn btn-call align-items-center" style="font-size: 14px !important;"><svg id="Layer_1" height="18" width="18" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 122.88 113.94"><path class="cls-1" d="M3.77,0H119.11a3.79,3.79,0,0,1,3.77,3.77V80.94a3.79,3.79,0,0,1-3.77,3.78H61.44l-29.1,21.62c-9.61,9.13-16.08,11.45-15.15-1V84.72H3.77A3.79,3.79,0,0,1,0,80.94V3.77A3.79,3.79,0,0,1,3.77,0ZM62.92,34.34a7.12,7.12,0,1,1-7.12,7.11,7.11,7.11,0,0,1,7.12-7.11Zm27.19,0A7.12,7.12,0,1,1,83,41.45a7.11,7.11,0,0,1,7.11-7.11Zm-54.39,0a7.12,7.12,0,1,1-7.11,7.11,7.11,7.11,0,0,1,7.11-7.11Z"/></svg> <span>${astrologer.chatStatus || 'Offline'}</span></a>
                                                `}
                                            ` : `
                                                <a class="btn-block btn btn-call align-items-center" href="javascript:void(0)" role="button" data-toggle="modal" data-bs-toggle="modal" ${!authcheck ? 'data-target="#loginSignUp" data-bs-target="#loginSignUp"' : 'data-target="#intake" data-bs-target="#intake"'}>
                                                    <svg id="Layer_1" height="18" width="18" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 122.88 113.94"><path class="cls-1" d="M3.77,0H119.11a3.79,3.79,0,0,1,3.77,3.77V80.94a3.79,3.79,0,0,1-3.77,3.78H61.44l-29.1,21.62c-9.61,9.13-16.08,11.45-15.15-1V84.72H3.77A3.79,3.79,0,0,1,0,80.94V3.77A3.79,3.79,0,0,1,3.77,0ZM62.92,34.34a7.12,7.12,0,1,1-7.12,7.11,7.11,7.11,0,0,1,7.12-7.11Zm27.19,0A7.12,7.12,0,1,1,83,41.45a7.11,7.11,0,0,1,7.11-7.11Zm-54.39,0a7.12,7.12,0,1,1-7.11,7.11,7.11,7.11,0,0,1,7.11-7.11Z"/></svg> <span>Chat</span>
                                                </a>
                                            `}
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                        $('#expert-list').append(html);

                        // Update the nextPageUrl for the next request
                        nextPageUrl = response.getAstrologer.next_page_url;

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
                    console.log(xhr.responseText);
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
                latitude.value = place.geometry.location.lat();
                longitude.value = place.geometry.location.lng();
            } else {
                var service = new google.maps.places.PlacesService(document.createElement('div'));
                service.textSearch({
                    query: place.name
                }, function(results, status) {
                    if (status == google.maps.places.PlacesServiceStatus.OK) {
                        latitude.value = results[0].geometry.location.lat();
                        longitude.value = results[0].geometry.location.lng();
                    }
                });
            }
        });
    }
    // Initialize when the page loads
    initializeAutocomplete('BirthPlace');
</script>
<script>
    <?php if(authcheck()): ?>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%' // Ensure Select2 dropdown takes full width of the parent
        });
    });
    <?php endif; ?>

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
    $(document).on('click', '.btn-call', function(e) {
        e.preventDefault();
        e.stopPropagation();

        var astrologerCard = $(this).closest('.chat-astrologer-card');
        var astrologerId = astrologerCard.data('astrologer-id');
        var astrologerName = astrologerCard.data('astrologer-name');
        console.log(astrologerName);

        var astroChargeText = astrologerCard.find('.exprt-price').text().trim();

        // Extract numerical value from the charge text
        var astroCharge = parseFloat(astroChargeText.match(/[\d.]+/));

        // Set values to hidden fields
        $('#astroId').val(astrologerId);
        $('#astroName').val(astrologerName);
        $('#astroCharge').val(astroCharge);

        var targetModal = $(this).attr('data-bs-target') || $(this).attr('data-target');
        if (targetModal && $(this).attr('role') === 'button' && !$(this).hasClass('disabled')) {
            if (window.bootstrap && bootstrap.Modal) {
                var modalElement = document.querySelector(targetModal);
                if (modalElement) {
                    if (typeof bootstrap.Modal.getOrCreateInstance === 'function') {
                        bootstrap.Modal.getOrCreateInstance(modalElement).show();
                    } else {
                        new bootstrap.Modal(modalElement).show();
                    }
                }
            } else if ($(targetModal).length && typeof $(targetModal).modal === 'function') {
                $(targetModal).modal('show');
            }
        }

    });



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
    const firestore = firebase.firestore();
    // Function to send a message
    function sendMessage(senderId, receiverId, message, isEndMessage, attachementPath) {
        const chatRef = firestore.collection('chats').doc(`${receiverId}_${senderId}`).collection('userschat').doc(
            receiverId).collection('messages');
        const timestamp = new Date();
        // Generate a unique ID for the message
        const messageId = chatRef.doc().id;

        chatRef.doc(messageId).set({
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
                attachementPath: attachementPath, // Pass attachementPath to the message object
            })
            .then(() => {
                // console.log("Message sent with ID: ", messageId);
            })
            .catch((error) => {
                console.error("Error sending message: ", error);
            });
    }


    $(document).ready(function() {
        $('#intakeBtn').click(function(e) {

            e.preventDefault();

            var form = document.getElementById('intakeForm');
            if (form.checkValidity() === false) {
                form.reportValidity();
                return;
            }



            $('#intakeBtn').hide();
            $('#loaderintakeBtn').show();
            setTimeout(function() {
                $('#intakeBtn').show();
                $('#loaderintakeBtn').hide();
            }, 3000);


            var astrocharge = $("#astroCharge").val();


            <?php
            $wallet_amount = '';
            if (authcheck()) {
                $wallet_amount = $walletAmount;
            }
            ?>

            var formData = $('#intakeForm').serialize();

            // Parse form data as URL parameters
            var urlParams = new URLSearchParams(formData);
            var chat_duration = parseInt(urlParams.get('chat_duration'));

            var chat_duration_minutes = Math.ceil(chat_duration / 60);

            var total_charge = astrocharge * chat_duration_minutes;

            var isFreeAvailable = "<?php echo e($isFreeAvailable); ?>";

            var wallet_amount = "<?php echo e($wallet_amount); ?>";

            // for message send
            var astrologerId = $('#astroId').val();
            <?php if(authcheck()): ?>
            var userId = "<?php echo e(authcheck()['id']); ?>";
            <?php endif; ?>
            var formDatas = $('#intakeForm').serializeArray();
            var name = formDatas.find(item => item.name === 'name').value;
            var gender = formDatas.find(item => item.name === 'gender').value;
            var birthDate = formDatas.find(item => item.name === 'birthDate').value;
            var birthTime = formDatas.find(item => item.name === 'birthTime').value;
            var birthPlace = formDatas.find(item => item.name === 'birthPlace').value;
            var maritalStatus = formDatas.find(item => item.name === 'maritalStatus').value;
            var topicOfConcern = formDatas.find(item => item.name === 'topicOfConcern').value;

            <?php if($getAstrologer): ?>
            var astrologerName = $('#astroName').val();
            var message = `Hi ${astrologerName},
                Below are my details:

                Name: ${name},
                Gender: ${gender},
                DOB: ${birthDate},
                TOB: ${birthTime},
                POB: ${birthPlace},
                Marital status: ${maritalStatus},
                TOPIC: ${topicOfConcern}

                This is an automated message to confirm that chat has started.`;
            <?php endif; ?>

            $.ajax({
                url: "<?php echo e(route('api.checkChatSessionTaken', ['token' => $token])); ?>",
                type: 'POST',
                headers: {
                    Authorization: 'Bearer <?php echo e($token); ?>'
                },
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
                // Check if free chat is available and wallet has sufficient balance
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
                    headers: {
                        Authorization: 'Bearer <?php echo e($token); ?>'
                    },
                    data: formData,
                    success: function(response) {
                        $.ajax({
                            url: "<?php echo e(route('api.intakeForm', ['token' => $token])); ?>",
                            type: 'POST',
                            headers: {
                                Authorization: 'Bearer <?php echo e($token); ?>'
                            },
                            data: formData,
                            success: function(intakeResponse) {
                                toastr.success('Chat request sent successfully.');
                                $('#intake').modal('hide');
                                window.location.href = "<?php echo e(route('front.chat')); ?>" + "?astrologerId=" +
                                    astrologerId + "&chatId=" + response.chatId;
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
            window.location.href = "<?php echo e(route('front.chatList')); ?>";
        });
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/pages/astrologer-chat-list.blade.php ENDPATH**/ ?>