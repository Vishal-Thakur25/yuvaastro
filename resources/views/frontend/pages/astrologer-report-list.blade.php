@extends('frontend.layout.master')

<style>
    /* ── Report List Redesign ── */
    :root {
        --theme-purple: #6f42c1;
        --theme-purple-dark: #5a32a3;
        --theme-purple-light: #f3f0ff;
        --accent-yellow: #ffbc00;
        --text-dark: #2c3e50;
        --text-muted: #6c757d;
        --border-color: #eaeaea;
    }

    .error { color: #dc3545; font-size: 12px; display: none; margin-top: 5px; }

    /* Breadcrumbs */
    .ib-km-breadcrumb { background: var(--theme-purple-dark); padding: 12px 0; }
    .ib-km-breadcrumb .breadcrumbtext, .ib-km-breadcrumb .fa-home, .ib-km-breadcrumb a { color: rgba(255,255,255,0.8); text-decoration: none; font-size: 13px; }
    .ib-km-breadcrumb a:hover { color: #fff; }

    /* Filter Header */
    .ib-filter-header {
        background: #fff; border-radius: 16px; padding: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-bottom: 30px; border: 1px solid var(--border-color);
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 15px;
    }
    .ib-filter-title { font-size: 24px; font-weight: 800; color: var(--text-dark); margin: 0; display: flex; align-items: center; gap: 10px; }
    
    .ib-search-box { position: relative; flex: 1; min-width: 250px; }
    .ib-search-box input {
        width: 100%; border: 1px solid var(--border-color); border-radius: 50px;
        padding: 12px 20px 12px 45px; font-size: 14px; transition: all 0.3s;
    }
    .ib-search-box input:focus { border-color: var(--theme-purple); box-shadow: 0 0 0 3px rgba(111,66,193,0.1); outline: none; }
    .ib-search-box i.fa-search { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: var(--text-muted); }
    .ib-search-box .search-btn { display: none; }

    .ib-filter-select {
        border: 1px solid var(--border-color); border-radius: 50px; padding: 12px 20px;
        font-size: 14px; color: var(--text-dark); background: #fff; min-width: 180px; cursor: pointer; outline: none; transition: border-color 0.3s;
    }
    .ib-filter-select:focus { border-color: var(--theme-purple); }

    .ib-btn-clear {
        background: var(--theme-purple-light); color: var(--theme-purple); border: none; padding: 12px 25px;
        border-radius: 50px; font-weight: 600; font-size: 14px; transition: all 0.3s; cursor: pointer; display: flex; align-items: center; gap: 8px;
    }
    .ib-btn-clear:hover { background: var(--theme-purple); color: #fff; }

    /* Astrologer Card */
    .ib-report-card {
        background: #fff; border-radius: 20px; padding: 25px; margin-bottom: 25px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.04); border: 1px solid var(--border-color);
        transition: all 0.3s ease; display: flex; flex-direction: column; height: calc(100% - 25px);
    }
    .ib-report-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(111,66,193,0.1); border-color: var(--theme-purple-light); }
    
    .ib-rc-top { display: flex; gap: 20px; align-items: flex-start; margin-bottom: 20px; }
    .ib-rc-img-wrapper { position: relative; width: 90px; height: 90px; flex-shrink: 0; }
    .ib-rc-img { width: 100px; height: 100%; object-fit: cover; border-radius: 50%; border: 3px solid #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    .ib-status-badge {
        position: absolute; bottom: 5px; right: 5px; width: 14px; height: 14px;
        border-radius: 50%; border: 2px solid #fff;
    }
    .status-online { background: #28a745; }
    .status-offline { background: #dc3545; }
    .status-busy { background: #ffc107; }

    .ib-rc-info { flex: 1; min-width: 0; }
    .ib-rc-name { font-size: 18px; font-weight: 700; color: var(--text-dark); margin-bottom: 5px; display: flex; align-items: center; gap: 6px; }
    .ib-rc-meta { font-size: 13px; color: var(--text-muted); margin-bottom: 4px; display: flex; align-items: center; gap: 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .ib-svg-icon { width: 14px; height: 14px; fill: var(--theme-purple); flex-shrink: 0; }
    
    .ib-rc-bottom {
        display: flex; justify-content: space-between; align-items: center;
        margin-top: auto; padding-top: 20px; border-top: 1px dashed var(--border-color);
    }
    .ib-rc-stats { display: flex; flex-direction: column; }
    .ib-rc-rating { display: flex; align-items: center; gap: 4px; color: var(--accent-yellow); font-size: 14px; font-weight: 700; }
    .ib-rc-orders { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
    .ib-rc-price { font-size: 16px; font-weight: 800; color: var(--theme-purple); }

    .ib-btn-get-report {
        background: var(--theme-purple); color: #fff !important; border: none; padding: 10px 20px;
        border-radius: 50px; font-weight: 600; font-size: 14px; transition: all 0.3s;
        text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 15px rgba(111,66,193,0.2); cursor: pointer;
    }
    .ib-btn-get-report:hover { background: var(--theme-purple-dark); transform: translateY(-2px); box-shadow: 0 6px 20px rgba(111,66,193,0.3); }

    /* Modal Form Styling */
    .modal-content { border-radius: 20px; border: none; overflow: hidden; }
    .modal-header { background: var(--theme-purple-light); border-bottom: none; padding: 20px 25px; }
    .modal-title { color: var(--theme-purple-dark); font-weight: 800; font-size: 20px; }
    .modal-body { padding: 30px 25px; }
    .form-group label { font-weight: 600; color: var(--text-dark); font-size: 14px; margin-bottom: 8px; }
    .form-control { border-radius: 10px; border: 1px solid var(--border-color); padding: 10px 15px; font-size: 14px; height: auto; }
    .form-control:focus { border-color: var(--theme-purple); box-shadow: 0 0 0 0.2rem rgba(111,66,193,0.1); }
</style>
<style>
    .ib-report-page {
        background:
            radial-gradient(circle at top left, rgba(111, 66, 193, 0.12), transparent 24%),
            linear-gradient(180deg, #f7f3ff 0%, #ffffff 42%);
        min-height: 100vh;
        padding-bottom: 42px;
    }

    .ib-filter-wrap {
        padding-top: 22px;
    }

    .ib-report-page .ib-km-breadcrumb {
        box-shadow: 0 10px 24px rgba(90, 50, 163, 0.18);
    }

    .ib-report-page .ib-filter-header {
        background: linear-gradient(135deg, var(--theme-purple-dark) 0%, #7445b6 100%);
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 18px 40px rgba(90, 50, 163, 0.2);
        border: 1px solid rgba(255,255,255,0.18);
        gap: 16px;
    }

    .ib-report-page .ib-filter-title {
        font-size: 28px;
        color: #fff;
        letter-spacing: -0.02em;
    }

    .ib-report-page .ib-filter-title i {
        color: #fff !important;
    }

    .ib-report-page .ib-search-box {
        min-width: 260px;
        max-width: 420px;
    }

    .ib-report-page .ib-search-box input {
        border: 1px solid rgba(255,255,255,0.2);
        background: rgba(255,255,255,0.14);
        color: #fff;
        min-height: 48px;
    }

    .ib-report-page .ib-search-box input::placeholder {
        color: rgba(255,255,255,0.72);
    }

    .ib-report-page .ib-search-box input:focus {
        border-color: rgba(255,255,255,0.55);
        box-shadow: 0 0 0 4px rgba(255,255,255,0.12);
        background: rgba(255,255,255,0.2);
    }

    .ib-report-page .ib-search-box i.fa-search {
        color: rgba(255,255,255,0.8);
    }

    .ib-filter-controls {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        align-items: center;
        justify-content: flex-end;
    }

    .ib-report-page .ib-filter-select {
        border: 1px solid rgba(255,255,255,0.18);
        background: rgba(255,255,255,0.14);
        color: #fff;
        min-height: 48px;
    }

    .ib-report-page .ib-filter-select option {
        color: #2c3e50;
    }

    .ib-report-page .ib-filter-select:focus {
        border-color: rgba(255,255,255,0.5);
        box-shadow: 0 0 0 4px rgba(255,255,255,0.1);
    }

    .ib-report-page .ib-btn-clear {
        background: #fff;
        color: var(--theme-purple-dark);
        min-height: 48px;
        font-weight: 700;
        box-shadow: 0 10px 20px rgba(30, 12, 56, 0.12);
    }

    .ib-report-page .ib-btn-clear:hover {
        background: #f4edff;
        transform: translateY(-1px);
    }

    .ib-report-grid {
        margin-left: -12px;
        margin-right: -12px;
    }

    .ib-report-grid > [class*="col-"] {
        padding-left: 12px;
        padding-right: 12px;
    }

    .ib-report-page .psychic-card {
        background: #fff;
        border: 1px solid rgba(90, 50, 163, 0.1);
        box-shadow: 0 14px 32px rgba(30, 12, 56, 0.08);
    }

    .ib-report-page .color-red {
        color: var(--theme-purple-dark) !important;
    }

    .ib-report-page .exprt-price {
        color: var(--theme-purple-dark) !important;
        font-weight: 800;
    }

    .ib-report-page .ib-report-card {
        border-radius: 28px;
        padding: 26px 24px 22px;
        margin-bottom: 24px;
        box-shadow: 0 14px 32px rgba(30, 12, 56, 0.08);
        border: 1px solid rgba(90, 50, 163, 0.1);
        height: calc(100% - 24px);
        overflow: hidden;
        position: relative;
    }

    .ib-report-page .ib-report-card:hover {
        box-shadow: 0 18px 40px rgba(90, 50, 163, 0.14);
        border-color: rgba(90, 50, 163, 0.2);
    }

    .ib-report-page .ib-rc-top {
        gap: 20px;
        margin-bottom: 20px;
        align-items: flex-start;
    }

    .ib-report-page .ib-rc-img-wrapper {
        width: 82px;
        height: 82px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .ib-report-page .ib-rc-img {
        box-shadow: 0 10px 24px rgba(90, 50, 163, 0.16);
        border: 4px solid rgba(255,255,255,0.96);
    }

    .ib-report-page .ib-status-badge {
        right: 3px;
        bottom: 4px;
        box-shadow: 0 0 0 3px rgba(255,255,255,0.55);
    }

    .ib-report-page .ib-rc-name {
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 10px;
        line-height: 1.25;
        justify-content: flex-start;
        flex-wrap: wrap;
    }

    .ib-report-page .ib-rc-meta {
        margin-bottom: 7px;
        gap: 9px;
        align-items: center;
        white-space: normal;
        overflow: visible;
        text-overflow: unset;
        line-height: 1.35;
        font-size: 14px;
        color: #4e5564;
    }

    .ib-report-page .ib-rc-meta i {
        width: 14px;
        color: var(--theme-purple-dark);
        flex-shrink: 0;
        margin-top: 0;
    }

    .ib-report-page .ib-rc-meta[title] {
        min-height: 20px;
    }

    .ib-report-page .ib-rc-info {
        display: flex;
        flex-direction: column;
        min-width: 0;
        width: 100%;
    }

    .ib-report-page .ib-rc-bottom {
        align-items: flex-end;
        gap: 16px;
        border-top: 1px dashed rgba(90, 50, 163, 0.18);
        padding-top: 20px;
    }

    .ib-report-page .ib-rc-rating {
        font-weight: 800;
        line-height: 1;
        font-size: 15px;
    }

    .ib-report-page .ib-rc-orders {
        margin-top: 8px;
        font-size: 13px;
    }

    .ib-report-page .ib-rc-price {
        font-size: 17px;
        color: var(--theme-purple-dark);
        display: inline-flex;
        align-items: center;
        gap: 5px;
        justify-content: flex-end;
    }

    .ib-rc-action {
        text-align: right;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 12px;
        min-width: 150px;
    }

    .ib-report-page .ib-btn-get-report,
    .ib-report-page .btn-load-more {
        background: linear-gradient(135deg, var(--theme-purple-dark) 0%, #7445b6 100%);
        box-shadow: 0 10px 20px rgba(90, 50, 163, 0.2);
        font-weight: 700;
    }

    .ib-report-page .ib-btn-get-report {
        min-width: 138px;
        min-height: 42px;
        justify-content: center;
        border-radius: 10px;
        padding: 10px 18px;
    }

    .ib-report-page .ib-btn-get-report:hover {
        background: linear-gradient(135deg, var(--theme-purple-dark) 0%, #7445b6 100%);
        box-shadow: 0 14px 28px rgba(90, 50, 163, 0.26);
    }

    .ib-report-page .ib-btn-get-report {
        min-height: 42px;
        justify-content: center;
        white-space: nowrap;
    }

    .ib-report-page .btn-load-more {
        min-height: 48px;
        border: 0;
    }

    .ib-report-page .modal-content {
        border-radius: 24px;
        box-shadow: 0 28px 60px rgba(40, 14, 61, 0.2);
    }

    .ib-report-page .modal-header {
        background: linear-gradient(135deg, var(--theme-purple-dark) 0%, #7445b6 100%);
        color: #fff;
    }

    .ib-report-page .modal-title,
    .ib-report-page .modal-header .close {
        color: #fff;
        opacity: 1;
        text-shadow: none;
    }

    .ib-report-page .modal-body {
        background: linear-gradient(180deg, #fbf8ff 0%, #ffffff 100%);
    }

    .ib-report-page .form-group label {
        font-weight: 700;
    }

    .ib-report-page .form-control {
        border-radius: 12px;
        border-color: var(--border-color);
        box-shadow: none;
    }

    @media (max-width: 991.98px) {
        .ib-report-page .ib-filter-header {
            padding: 20px;
            border-radius: 20px;
        }

        .ib-report-page .ib-filter-title,
        .ib-report-page .ib-search-box,
        .ib-filter-controls {
            width: 100%;
            max-width: 100%;
        }

        .ib-report-page .ib-filter-title {
            font-size: 24px;
        }

        .ib-report-page .ib-filter-select,
        .ib-report-page .ib-btn-clear {
            flex: 1 1 calc(50% - 7px);
            min-width: 0;
        }
    }

    @media (max-width: 767.98px) {
        .ib-report-page {
            padding-bottom: 24px;
        }

        .ib-filter-wrap {
            padding-top: 14px;
        }

        .ib-report-page .ib-filter-header {
            padding: 18px;
            margin-bottom: 20px;
        }

        .ib-report-page .ib-filter-title {
            font-size: 22px;
        }

        .ib-report-page .ib-search-box input,
        .ib-report-page .ib-filter-select,
        .ib-report-page .ib-btn-clear {
            min-height: 44px;
            font-size: 13px;
        }

        .ib-report-page .ib-report-card {
            padding: 18px;
            border-radius: 20px;
        }

        .ib-report-page .ib-rc-top {
            gap: 14px;
            align-items: flex-start;
        }

        .ib-report-page .ib-rc-img-wrapper {
            width: 74px;
            height: 74px;
        }

        .ib-report-page .ib-rc-name {
            font-size: 17px;
        }

        .ib-report-page .ib-rc-bottom {
            flex-direction: column;
            align-items: stretch;
        }

        .ib-rc-action {
            text-align: left;
            align-items: stretch;
        }

        .ib-report-page .ib-btn-get-report {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 575.98px) {
        .ib-report-page .ib-filter-header {
            border-radius: 18px;
            padding: 16px;
        }

        .ib-report-page .ib-filter-title {
            font-size: 20px;
        }

        .ib-report-page .ib-filter-select,
        .ib-report-page .ib-btn-clear {
            flex: 1 1 100%;
            width: 100%;
        }

        .ib-report-grid {
            margin-left: -8px;
            margin-right: -8px;
        }

        .ib-report-grid > [class*="col-"] {
            padding-left: 8px;
            padding-right: 8px;
        }

        .ib-report-page .ib-report-card {
            padding: 16px;
            border-radius: 18px;
            margin-bottom: 16px;
            height: auto;
        }

        .ib-report-page .ib-rc-top {
            gap: 12px;
            margin-bottom: 14px;
        }

        .ib-report-page .ib-rc-img-wrapper {
            width: 66px;
            height: 66px;
        }

        .ib-report-page .ib-rc-name {
            font-size: 16px;
        }

        .ib-report-page .ib-rc-meta {
            font-size: 12px;
            margin-bottom: 5px;
        }

        .ib-report-page .ib-rc-price {
            font-size: 16px;
        }

        .ib-report-page .modal-header {
            padding: 16px 18px;
        }

        .ib-report-page .modal-body {
            padding: 18px 16px;
        }
    }
</style>

@php
    use Symfony\Component\HttpFoundation\Session\Session;
    $session = new Session();
    $token = $session->get('token');
    $countries = DB::table('countries')
    ->orderByRaw("CASE WHEN phonecode = 91 THEN 0 ELSE 1 END")
    ->get();
@endphp

@section('content')
    <div class="ib-report-page">
    <!-- <div class="ib-km-breadcrumb d-none d-md-block">
        <div class="container">
            <div class="row afterLoginDisplay">
                <div class="col-md-12 d-flex align-items-center">
                    <span style="text-transform: capitalize;">
                        <span class="breadcrumbs">
                            <a href="{{ route('front.home') }}"><i class="fa fa-home"></i> Home</a>
                            <i class="fa fa-chevron-right text-white opacity-50 mx-2" style="font-size: 10px;"></i>
                            <span class="breadcrumbtext text-white">Get Detailed Report</span>
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div> -->

    <div class="expert-search-section ib-filter-wrap">
        <div class="container">
            <div class="ib-filter-header">
                <h1 class="ib-filter-title"><i class="fa-solid fa-file-lines" style="color: var(--theme-purple);"></i> Get Detailed Report</h1>
                
                <form action="{{ route('front.reportList') }}" method="GET" class="ib-search-box m-0" style="display: flex; flex: 1; max-width: 400px;">
                    <i class="fa fa-search"></i>
                    <input value="{{ isset($searchTerm) ? $searchTerm : '' }}" name="s" placeholder="Search {{ucfirst($professionTitle)}} by name..." type="search" autocomplete="off" onchange="this.form.submit()">
                </form>

                <div class="ib-filter-controls">
                    <select class="ib-filter-select" name="sortBy" id="psychicOrderBy" onchange="onSortExpertList()">
                        <option value="1" {{ $sortBy == '1' ? 'selected' : '' }}>Sort By</option>
                        <option value="experienceLowToHigh" {{ $sortBy == 'experienceLowToHigh' ? 'selected' : '' }}>Experience: Low to High</option>
                        <option value="experienceHighToLow" {{ $sortBy == 'experienceHighToLow' ? 'selected' : '' }}>Experience: High to Low</option>
                        <option value="priceLowToHigh" {{ $sortBy == 'priceLowToHigh' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="priceHighToLow" {{ $sortBy == 'priceHighToLow' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>

                    <select name="astrologerCategoryId" id="psychicCategories" class="ib-filter-select" onchange="onFilterExpertCategoryList()">
                        <option value="0" {{ $astrologerCategoryId == '0' ? 'selected' : '' }}>All Categories</option>
                        @foreach ($getAstrologerCategory as $category)
                            <option value="{{ $category['id'] }}" {{ $astrologerCategoryId == $category['id'] ? 'selected' : '' }}>{{ $category['name'] }}</option>
                        @endforeach
                    </select>

                    <button type="button" id="clearButton" class="ib-btn-clear">
                        <i class="fa-solid fa-rotate-left"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>



    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div id="expert-list" class="row ib-report-grid">
                    @foreach ($getAstrologer as $astrologer)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="ib-report-card" data-astrologer-id="{{ $astrologer['id'] }}">
                                <div class="ib-rc-top">
                                    <div class="ib-rc-img-wrapper">
                                        <a href="{{ route('front.astrologerDetails', ['slug' => $astrologer['slug']]) }}">
                                            @php
                                                $profileImage = $astrologer['profileImage'];
                                                $s3Url = env('AWS_URL', 'https://yuvaastrodevbucket.s3.ap-south-1.amazonaws.com');
                                                $defaultImage = asset('build/assets/images/person.png');
                                                
                                                if (Str::startsWith($profileImage, ['http://', 'https://'])) {
                                                    $primarySrc = $profileImage;
                                                } else {
                                                    $primarySrc = $s3Url . '/' . ltrim($profileImage, '/');
                                                }
                                            @endphp

                                            @if ($profileImage)
                                                <img class="ib-rc-img" loading="lazy" 
                                                    src="{{ $primarySrc }}" 
                                                    onerror="this.onerror=null;this.src='{{ asset($profileImage) }}';this.onerror=function(){this.src='{{ $defaultImage }}';};" 
                                                    alt="{{ $astrologer['name'] }}" />
                                            @else
                                                <img class="ib-rc-img" src="{{ $defaultImage }}" alt="{{ $astrologer['name'] }}">
                                            @endif
                                        </a>
                                        @php
                                            $statusClass = 'status-offline';
                                            if ($astrologer['chatStatus'] == 'Busy') $statusClass = 'status-busy';
                                            elseif ($astrologer['chatStatus'] == 'Online') $statusClass = 'status-online';
                                        @endphp
                                        <div class="ib-status-badge {{ $statusClass }}" title="{{ $astrologer['chatStatus'] ?? 'Offline' }}"></div>
                                    </div>
                                    
                                    <div class="ib-rc-info">
                                        <h3 class="ib-rc-name">
                                            {{ $astrologer['name'] }}
                                            <svg class="ib-svg-icon" viewBox="0 0 106.11 122.88" title="Verified"><path d="M56.36,2.44A104.34,104.34,0,0,0,79.77,13.9a48.25,48.25,0,0,0,19.08,2.57l6.71-.61.33,6.74c1.23,24.79-2.77,46.33-11.16,63.32C86,103.6,72.58,116.37,55.35,122.85l-4.48,0c-16.84-6.15-30.16-18.57-39-36.47C3.62,69.58-.61,47.88.07,22l.18-6.65,6.61.34A64.65,64.65,0,0,0,28.23,13.5,60.59,60.59,0,0,0,48.92,2.79L52.51,0l3.85,2.44ZM52.93,19.3C66.46,27.88,78.68,31.94,89.17,31,91,68,77.32,96.28,53.07,105.41c-23.43-8.55-37.28-35.85-36.25-75,12.31.65,24.4-2,36.11-11.11ZM45.51,61.61a28.89,28.89,0,0,1,2.64,2.56,104.48,104.48,0,0,1,8.27-11.51c8.24-9.95,5.78-9.3,17.21-9.3L72,45.12a135.91,135.91,0,0,0-11.8,15.3,163.85,163.85,0,0,0-10.76,17.9l-1,1.91-.91-1.94a47.17,47.17,0,0,0-6.09-9.87,33.4,33.4,0,0,0-7.75-7.12c1.49-4.89,8.59-2.38,11.77.31Zm7.38-53.7c17.38,11,33.07,16.22,46.55,15,2.35,47.59-15.23,82.17-46.37,93.9C23,105.82,5.21,72.45,6.53,22.18,22.34,23,37.86,19.59,52.89,7.91Z" fill-rule="evenodd"/></svg>
                                        </h3>
                                        <div class="ib-rc-meta" title="{{ $astrologer['primarySkill'] }}">
                                            <i class="fa-solid fa-book-open"></i> {{ implode(', ', array_slice(explode(',', $astrologer['primarySkill']), 0, 2)) }}
                                        </div>
                                        <div class="ib-rc-meta" title="{{ $astrologer['languageKnown'] }}">
                                            <i class="fa-solid fa-language"></i> {{ implode(', ', array_slice(explode(',', $astrologer['languageKnown']), 0, 2)) }}
                                        </div>
                                        <div class="ib-rc-meta">
                                            <i class="fa-solid fa-briefcase"></i> Exp: {{ $astrologer['experienceInYears'] }} Years
                                        </div>
                                    </div>
                                </div>

                                <div class="ib-rc-bottom">
                                    <div class="ib-rc-stats">
                                        <div class="ib-rc-rating">
                                            <i class="fa fa-star"></i> {{ number_format($astrologer['rating'], 1) }}
                                        </div>
                                        <div class="ib-rc-orders">{{ $astrologer['totalOrder'] ?? 0 }} Orders</div>
                                    </div>
                                    
                                    <div class="ib-rc-action">
                                        <div class="ib-rc-price exprt-price mb-2">
                                            @if($walletType == 'coin')
                                                <img src="{{ asset($coinIcon) }}" alt="Coin" width="14" style="margin-top:-2px;">
                                            @else
                                                {{ $currency['value'] }}
                                            @endif
                                            {{ $astrologer['reportRate'] }}<span style="font-size:11px; font-weight:500; color:var(--text-muted);">/Report</span>
                                        </div>
                                        <a class="ib-btn-get-report btn-report" role="button" data-toggle="modal" @if (!authcheck()) data-target="#loginSignUp" @else data-target="#intake" @endif>
                                            Get Report <i class="fa-solid fa-chevron-right" style="font-size:10px;"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @if ($getAstrologer->hasMorePages())
                <div class="text-center mb-5">
                    <button id="load-more" class="btn-load-more" data-next-page="{{ $getAstrologer->currentPage() + 1 }}">Load More</button>
                </div>
                @endif
            </div>
        </div>
    </div>


    {{-- Intake Form --}}
    <div class="modal fade rounded mt-2 mt-md-5 " id="intake" tabindex="-1" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">

                    <h4 class="modal-title font-weight-bold">
                        Report Intake Form
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body pt-0 pb-0">
                    <div class="bg-white body">
                        <div class="row ">

                            <div class="col-lg-12 col-12 ">
                                <div class="mb-3 ">

                                    <form class="px-3 font-14" method="post" id="intakeForm">

                                        @if (authcheck())
                                            <input type="hidden" name="userId" value="{{ authcheck()['id'] }}">
                                            <input type="hidden" name="countryCode"
                                                value="{{ authcheck()['countryCode'] }}">
                                        @endif
                                        <input type="hidden" name="astrologerId" id="astroId" value="">
                                        <input type="hidden" name="charge" id="astroCharge" value="">
                                        <input type="hidden" name="reportRate" id="reportRate"
                                            value="">
                                        <div class="row">
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group">
                                                    <label for="reportType">Report Type <span class="text-danger">*</span></label>
                                                    <select class="form-control" id="reportType" name="reportType" required>
                                                        @foreach ($getReportType['recordList'] as $getReportType)
                                                            <option value="{{ $getReportType['id'] }}">{{ $getReportType['title'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            
                                            <div class="col-12 col-md-6 py-2">
                                                <label for="profileImage">Contact No <span class="text-danger">*</span></label>
                                                <div class="d-flex inputform country-dropdown-container form-control p-0" style="overflow: hidden; align-items: center;">
                                                    <!-- Country Code Dropdown -->
                                                    <select class="select2" id="countryCode1" name="countryCode" style="border: none; border-right: 1px solid var(--border-color); border-radius: 0; background: transparent; padding: 0 10px; height: 100%; outline: none;">
                                                        @foreach ($countries as $country)
                                                            <option data-country="in" value="+{{ $country->phonecode }}" data-ucname="India">
                                                                +{{ $country->phonecode }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <!-- Mobile Number Input -->
                                                    <input class="mobilenumber text-box single-line flex-grow-1" id="contact" maxlength="12" name="contactNo" type="number" value="{{ old('contactNo') }}" style="border: none; border-radius: 0; padding: 0 15px; height: 100%; outline: none;" placeholder="Phone Number" required>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="firstName">First Name <span class="text-danger">*</span></label>
                                                    <input class="form-control shadow-none"
                                                        id="firstName" name="firstName" placeholder="Enter First Name"
                                                        type="text" value="" pattern="^[a-zA-Z\s]{2,50}$"
                                                        title="Name should contain only letters and be between 2 and 50 characters long."
                                                        required
                                                        oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="lastName">Last Name</label>
                                                    <input class="form-control shadow-none"
                                                        id="lastName" name="lastName" placeholder="Enter Last Name"
                                                        type="text" value="">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group">
                                                    <label for="Gender">Gender <span class="text-danger">*</span></label>
                                                    <select class="form-control" id="Gender" name="gender" required>
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                        <option value="Other">Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="BirthDate">Birthdate <span class="text-danger">*</span></label>
                                                    <input class="form-control shadow-none"
                                                        id="BirthDate" name="birthDate" placeholder="Enter Birthdate"
                                                        type="date" value="" required>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="BirthTime">Birthtime <span class="text-danger">*</span></label>
                                                    <input class="form-control shadow-none"
                                                        id="BirthTime" name="birthTime" placeholder="Enter Birthtime"
                                                        type="time" value="">
                                                </div>
                                                <div id="birthTimeErrorBoy" class="error">Please provide a birth time or select 'Don't know birth time'.</div>
                                                <div class="mt-2">
                                                    <input type="checkbox" id="dontKnowTimeBoy"> <label for="dontKnowTimeBoy" class="mb-0 d-inline-block" style="font-weight: 500; font-size: 13px;">Don't know birth time</label>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="BirthPlace">Birthplace <span class="text-danger">*</span></label>
                                                    <input class="form-control shadow-none"
                                                        id="BirthPlace" name="birthPlace" placeholder="Enter Birthplace"
                                                        type="text" value="" required>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="MaritalStatus">Marital Status</label>
                                                    <select class="form-control" id="MaritalStatus" name="maritalStatus">
                                                        <option value="Single">Single</option>
                                                        <option value="Married">Married</option>
                                                        <option value="Divorced">Divorced</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="Occupation">Occupation</label>
                                                    <input class="form-control shadow-none"
                                                        id="Occupation" name="occupation" placeholder="Enter Occupation"
                                                        type="text" value="">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-12 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="answerLanguage">I want Answer in</label>
                                                    <select class="form-control" id="answerLanguage" name="answerLanguage">
                                                        <option value="English">English</option>
                                                        <option value="Hindi">Hindi</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-12 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="comments">Any Comments <span class="text-danger">*</span></label>
                                                    <textarea class="form-control" id="comments" name="comments" rows="3" placeholder="Please describe your queries here..." required></textarea>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="col-12 py-3 mt-3">
                                            <div class="text-center">
                                                <button class="ib-btn-get-report w-100 justify-content-center"
                                                    id="loaderintakeBtn" type="button" style="display:none;"
                                                    disabled>
                                                    <span class="spinner-border spinner-border-sm" role="status"
                                                        aria-hidden="true"></span> Processing...
                                                </button>
                                                <button type="submit"
                                                    class="ib-btn-get-report w-100 justify-content-center"
                                                    id="intakeBtn">Submit Report Request</button>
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



    {{-- End Intake form --}}
    </div>
@endsection



@section('scripts')
@php
$apikey = DB::table('systemflag')->where('name', 'googleMapApiKey')->first();
@endphp
<script src="https://maps.googleapis.com/maps/api/js?key={{ $apikey->value }}&libraries=places">
</script>
<script>
    $(document).ready(function() {
        let nextPageUrl = "{{ $getAstrologer->nextPageUrl() }}";
    $('#load-more').click(function() {
        let $btn = $(this);
            if (!nextPageUrl) {
                console.log("No more pages to load!");
                return;
            }
            $btn.prop('disabled', true).html('<span class="loader"></span> Loading...');
            authcheck="{{ authcheck() }}";
             // Get current filters
             let sortBy = $('select[name="sortBy"]').val(); // Sorting dropdown
            let astrologerCategoryId = $('input[name="astrologerCategoryId"]').val(); // Hidden input or category filter
            let searchTerm = $('input[name="s"]').val(); // Search box

            // Add filters to the nextPageUrl if not already there
            let url = new URL(nextPageUrl, window.location.origin);
            if (sortBy) url.searchParams.set('sortBy', sortBy);
            if (astrologerCategoryId) url.searchParams.set('astrologerCategoryId', astrologerCategoryId);
            if (searchTerm) url.searchParams.set('s', searchTerm);
        // AJAX request to fetch more records
        $.ajax({
            url: url.toString(),
            type: "GET",
            success: function(response) {
                console.log("API Response:", response);

                if (response.getAstrologer && response.getAstrologer.data.length > 0) {
                    var html = '';
                    // Loop through the new records and generate HTML
                    response.getAstrologer.data.forEach(function(astrologer) {
                        let statusClass = 'status-offline';
                        if (astrologer.chatStatus === 'Busy') statusClass = 'status-busy';
                        else if (astrologer.chatStatus === 'Online') statusClass = 'status-online';
                        
                        html += `
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="ib-report-card" data-astrologer-id="${astrologer.id}">
                                    <div class="ib-rc-top">
                                        <div class="ib-rc-img-wrapper">
                                            <a href="${astrologer.slug ? '/astrologer-details/' + astrologer.slug : '#'}">
                                                ${astrologer.profileImage ? `
                                                    <img class="ib-rc-img" src="/${astrologer.profileImage}" loading="lazy" onerror="this.onerror=null;this.src='/build/assets/images/person.png';">
                                                ` : `
                                                    <img class="ib-rc-img" src="{{ asset('frontend/astrowaycdn/dashaspeaks/web/content/images/user-img-new.png') }}">
                                                `}
                                            </a>
                                            <div class="ib-status-badge ${statusClass}" title="${astrologer.chatStatus || 'Offline'}"></div>
                                        </div>
                                        
                                        <div class="ib-rc-info">
                                            <h3 class="ib-rc-name">
                                                ${astrologer.name}
                                                <svg class="ib-svg-icon" viewBox="0 0 106.11 122.88"><path d="M56.36,2.44A104.34,104.34,0,0,0,79.77,13.9a48.25,48.25,0,0,0,19.08,2.57l6.71-.61.33,6.74c1.23,24.79-2.77,46.33-11.16,63.32C86,103.6,72.58,116.37,55.35,122.85l-4.48,0c-16.84-6.15-30.16-18.57-39-36.47C3.62,69.58-.61,47.88.07,22l.18-6.65,6.61.34A64.65,64.65,0,0,0,28.23,13.5,60.59,60.59,0,0,0,48.92,2.79L52.51,0l3.85,2.44ZM52.93,19.3C66.46,27.88,78.68,31.94,89.17,31,91,68,77.32,96.28,53.07,105.41c-23.43-8.55-37.28-35.85-36.25-75,12.31.65,24.4-2,36.11-11.11ZM45.51,61.61a28.89,28.89,0,0,1,2.64,2.56,104.48,104.48,0,0,1,8.27-11.51c8.24-9.95,5.78-9.3,17.21-9.3L72,45.12a135.91,135.91,0,0,0-11.8,15.3,163.85,163.85,0,0,0-10.76,17.9l-1,1.91-.91-1.94a47.17,47.17,0,0,0-6.09-9.87,33.4,33.4,0,0,0-7.75-7.12c1.49-4.89,8.59-2.38,11.77.31Zm7.38-53.7c17.38,11,33.07,16.22,46.55,15,2.35,47.59-15.23,82.17-46.37,93.9C23,105.82,5.21,72.45,6.53,22.18,22.34,23,37.86,19.59,52.89,7.91Z" fill-rule="evenodd"/></svg>
                                            </h3>
                                            <div class="ib-rc-meta" title="${astrologer.primarySkill || ''}">
                                                <i class="fa-solid fa-book-open"></i> ${astrologer.primarySkill ? astrologer.primarySkill.split(',').slice(0, 2).join(', ') : ''}
                                            </div>
                                            <div class="ib-rc-meta" title="${astrologer.languageKnown || ''}">
                                                <i class="fa-solid fa-language"></i> ${astrologer.languageKnown ? astrologer.languageKnown.split(',').slice(0, 2).join(', ') : ''}
                                            </div>
                                            <div class="ib-rc-meta">
                                                <i class="fa-solid fa-briefcase"></i> Exp: ${astrologer.experienceInYears} Years
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ib-rc-bottom">
                                        <div class="ib-rc-stats">
                                            <div class="ib-rc-rating">
                                                <i class="fa fa-star"></i> ${parseFloat(astrologer.rating || 0).toFixed(1)}
                                            </div>
                                            <div class="ib-rc-orders">${astrologer.totalOrder || 0} Orders</div>
                                        </div>
                                        
                                        <div class="ib-rc-action">
                                            <div class="ib-rc-price exprt-price mb-2">
                                                @if($walletType == 'coin')
                                                    <img src="{{ asset($coinIcon) }}" alt="Coin" width="14" style="margin-top:-2px;">
                                                @else
                                                    {{ $currency['value'] }}
                                                @endif
                                                ${astrologer.reportRate}<span style="font-size:11px; font-weight:500; color:var(--text-muted);">/Report</span>
                                            </div>
                                            <a class="ib-btn-get-report btn-report" role="button" data-toggle="modal" ${!authcheck ? 'data-target="#loginSignUp"' : 'data-target="#intake"'}>
                                                Get Report <i class="fa-solid fa-chevron-right" style="font-size:10px;"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    });

                    // Append the new records to the list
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
         @if (authcheck())
         $(document).ready(function() {
            $('.select2').select2({
                width: '100%' // Ensure Select2 dropdown takes full width of the parent
            });
        });
        @endif
        $(document).on('click', '.btn-report', function() {
            var astrologerCard = $(this).closest('.psychic-card');
            var astrologerId = astrologerCard.data('astrologer-id');
            var astroChargeText = astrologerCard.find('.exprt-price').text().trim();

            // Extract numerical value from the charge text
            var astroCharge = parseFloat(astroChargeText.match(/[\d.]+/));

            // Set values to hidden fields
            $('#astroId').val(astrologerId);
            $('#astroCharge').val(astroCharge);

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
        $(document).ready(function() {
            $('#intakeBtn').click(function(e) {

                var birthTimeInputBoy = document.getElementById("BirthTime");
                var dontKnowTimeRadioBoy = document.getElementById("dontKnowTimeBoy");
                const birthTimeErrorBoy = document.getElementById('birthTimeErrorBoy');

                if (!birthTimeInputBoy.value && !dontKnowTimeRadioBoy.checked) {
                    birthTimeErrorBoy.style.display = 'block';
                    birthTimeInputBoy.style.borderColor = 'red';
                    e.preventDefault(); // Prevent form submission

                    return;
                } else {
                    birthTimeErrorBoy.style.display = 'none';
                    birthTimeInputBoy.style.borderColor = '';
                }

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

                var formData = $('#intakeForm').serialize();

                // Parse form data as URL parameters
                var urlParams = new URLSearchParams(formData);

                // var total_charge = parseInt(astrocharge);
                var total_charge = parseInt(astrocharge.trim()); // Use trim() to remove any leading or trailing whitespace

                var wallet_amount = "{{ $walletAmount }}";
                wallet_amount = parseInt(wallet_amount);


                if (total_charge <= wallet_amount) {
                    $.ajax({
                        url: "{{ route('api.addReport', ['token' => $token]) }}",
                        type: 'POST',
                        data: formData,
                        success: function(response) {

                            setTimeout(function() {
                                toastr.success(
                                    'Report Request Sent Successfully.'
                                );
                                $('#intake').modal('hide');

                            }, 2000);
                        },
                        error: function(xhr, status, error) {
                            toastr.error(xhr.responseText);
                        }
                    });
                } else {
                    toastr.error('Insufficient balance. Please recharge your wallet.');
                    window.location.href="{{ route('front.walletRecharge') }}"
                }

            });
        });

        const clearButton = document.getElementById('clearButton');
        if (clearButton) {
            clearButton.addEventListener('click', function () {
                window.location.href = "{{ route('front.reportList') }}"; 
            });
        }
    </script>
@endsection
