@extends('frontend.astrologers.layout.master')
<style>
    :root {
        --theme-purple: #6f42c1;
        --theme-purple-dark:#2a1c40;
        --theme-purple-light: #f3f0ff;
        --text-dark: #2c3e50;
        --text-muted: #6c757d;
        --border-color: #eaeaea;
    }
    .ib-km-breadcrumb { background: var(--theme-purple-dark); padding: 12px 0; }
    .ib-km-breadcrumb .breadcrumbs, .ib-km-breadcrumb a { color: rgba(255,255,255,0.85); text-decoration: none; font-size: 13px; }
    .ib-km-breadcrumb a:hover { color: #fff; }
    .ib-page-container { padding: 40px 0; }
    .ib-heading-box { margin-bottom: 25px; }
    .ib-heading-box h1 { font-weight: 800; color: var(--text-dark); font-size: 28px; margin-bottom: 5px; }
    .ib-heading-box p { color: var(--text-muted); font-size: 15px; margin: 0; }
    /* Follower Cards */
    .follower-card {
        display: flex;
        align-items: center;
        gap: 14px;
        background: #fff;
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 14px 18px;
        margin-bottom: 16px;
        box-shadow: 0 2px 12px rgba(111,66,193,0.06);
        transition: all 0.3s;
    }
    .follower-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(111,66,193,0.14);
        border-color: var(--theme-purple);
    }
    .follower-avatar {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--theme-purple-light);
        outline: 2px solid var(--theme-purple);
    }
    .follower-name { font-size: 15px; font-weight: 700; color: var(--text-dark); }
    .ib-empty-state { text-align: center; padding: 60px 0; color: var(--text-muted); }
    .ib-empty-state i { font-size: 48px; color: var(--theme-purple-light); margin-bottom: 16px; display:block; }
</style>
@section('content')

<div class="ib-km-breadcrumb d-none d-md-block">
    <div class="container">
        <div class="row afterLoginDisplay">
            <div class="col-md-12 d-flex align-items-center">
                <span class="breadcrumbs">
                    <a href="{{route('front.astrologerindex') }}"><i class="fa fa-home"></i> Home</a>
                    <i class="fa fa-chevron-right mx-2" style="font-size:10px;opacity:.6"></i>
                    <a href="{{route('front.followerslist') }}">Followers</a>
                </span>
            </div>
        </div>
    </div>
</div>

<div class="ib-page-container">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="ib-heading-box">
                    <h1>My Followers</h1>
                    <p>Check your complete followers list here.</p>
                </div>
                @if (isset($getastrologerfollower) && $getastrologerfollower['totalCount'] > 0)
                    <div class="row">
                    @foreach ($getastrologerfollower['recordList'] as $astrologerFollowers)
                        <div class="col-md-4 col-sm-6">
                            <div class="follower-card">
                                @php
                                    $profileImage = !empty($astrologerFollowers['profile']) ? $astrologerFollowers['profile'] : asset('frontend/astrowaycdn/dashaspeaks/web/content/images/blank-profile.png');
                                @endphp
                                <img class="follower-avatar" src="{{ full_asset_path($profileImage)}}" />
                                <div>
                                    <div class="follower-name">{{ $astrologerFollowers['name'] }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    </div>
                @else
                    <div class="ib-empty-state">
                        <i class="fa-solid fa-user-group"></i>
                        <h4>No Followers Yet</h4>
                        <p>Your followers will appear here once users start following you.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>


@endsection
