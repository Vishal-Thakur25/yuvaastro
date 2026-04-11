@extends('frontend.layout.master')

@php
    use Illuminate\Support\Str;

    $today = data_get($horoscope, 'vedicList.todayHoroscope.0', []);
    $weekly = data_get($horoscope, 'vedicList.weeklyHoroScope.0', []);
    $yearly = data_get($horoscope, 'vedicList.yearlyHoroScope.0', []);
    $signItems = data_get($gethoroscopesign, 'recordList', []);

    $resolveImage = function ($path) {
        if (blank($path)) {
            return asset('build/assets/images/person.png');
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return asset(str_replace('public/', '', $path));
    };

    $activeZodiac = data_get($today, 'zodiac') ?: data_get($weekly, 'zodiac') ?: data_get($yearly, 'zodiac');
    $activeSignItem = collect($signItems)->firstWhere('name', $activeZodiac);
    $activeImage = data_get($activeSignItem, 'image') ?: data_get($signItems, '0.image');
@endphp

<style>
    .horoscope-page {
        --hp-dark: var(--theme-purple-dark);
        --hp-mid: #74449f;
        --hp-soft: #f5effc;
        --hp-line: rgba(116, 68, 159, 0.14);
        background:
            radial-gradient(circle at top left, rgba(116, 68, 159, 0.16), transparent 28%),
            radial-gradient(circle at top right, rgba(149, 94, 203, 0.12), transparent 24%),
            linear-gradient(180deg, #fcf9ff 0%, #f5effc 100%);
        padding-bottom: 2.5rem;
    }
    .hp-hero {
        background: linear-gradient(135deg, var(--hp-dark), #6a3fa0 60%, #8d5ac4);
        color: #fff;
        border-radius: 28px;
        padding: 1.5rem;
        box-shadow: 0 18px 50px rgba(73, 42, 112, 0.18);
        margin-top: 1rem;
    }
    .hp-eyebrow {
        text-transform: uppercase;
        letter-spacing: .14em;
        font-weight: 800;
        font-size: 11px;
        opacity: .86;
    }
    .hp-title {
        font-size: clamp(1.7rem, 3vw, 2.5rem);
        font-weight: 800;
        color:#fff;
        line-height: 1.1;
        margin: .35rem 0 .55rem;
    }
    .hp-subtitle {
        color: rgba(255,255,255,.88);
        max-width: 60rem;
        margin-bottom: 0;
    }
    .hp-active {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        margin-top: .9rem;
        padding: .45rem .8rem;
        border-radius: 999px;
        background: rgba(255,255,255,.14);
        border: 1px solid rgba(255,255,255,.18);
        font-weight: 700;
    }
    .hp-tabs-wrap {
        margin-top: 1rem;
        overflow-x: auto;
    }
    .hp-tabs-wrap .nav-tabs {
        display: inline-flex;
        flex-wrap: nowrap;
        gap: .45rem;
        padding: .35rem;
        border: 0;
        margin: 0;
        background: rgba(255,255,255,.7);
        border: 1px solid var(--hp-line);
        border-radius: 18px;
        box-shadow: 0 10px 28px rgba(73, 42, 112, 0.08);
    }
    .hp-tabs-wrap .nav-link {
        white-space: nowrap;
        border: 0 !important;
        border-radius: 14px !important;
        padding: .72rem 1rem !important;
        color: #6f647f !important;
        font-weight: 800;
        font-size: 13px;
    }
    .hp-tabs-wrap .nav-link.active {
        background: linear-gradient(135deg, var(--hp-dark), var(--hp-mid));
        color: #fff !important;
    }
    .hp-panel {
        margin-top: 1rem;
        background: #fff;
        border: 1px solid var(--hp-line);
        border-radius: 24px;
        box-shadow: 0 18px 45px rgba(73, 42, 112, .10);
        overflow: hidden;
    }
    /*.hp-section {*/
    /*    padding: 1rem;*/
    /*}*/
    .hp-card {
        background: #fff;
        border: 1px solid rgba(116, 68, 159, 0.10);
        border-radius: 20px;
        box-shadow: 0 10px 24px rgba(73, 42, 112, 0.06);
        overflow: hidden;
        height: auto;
    }
    .hp-card-h {
        padding: .9rem 1rem;
        color: #fff;
        font-weight: 800;
        background: linear-gradient(135deg, var(--hp-dark), var(--hp-mid));
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .5rem;
    }
    .hp-card-b { padding: 1rem; }
    .hp-media {
        display: grid;
        grid-template-columns: 150px minmax(0, 1fr);
        gap: 1rem;
        align-items: start;
    }
    .hp-sign-img {
        width: 150px;
        height: 150px;
        border-radius: 22px;
        object-fit: cover;
        background: var(--hp-soft);
        border: 1px solid rgba(116, 68, 159, .14);
    }
    .hp-badges {
        display: flex;
        flex-wrap: wrap;
        gap: .45rem;
        margin-top: .85rem;
    }
    .hp-badge {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        padding: .38rem .7rem;
        border-radius: 999px;
        background: rgba(116, 68, 159, .08);
        color: var(--hp-dark);
        font-weight: 700;
        font-size: 13px;
    }
    .hp-lk {
        margin-top: .9rem;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .8rem;
    }
    .hp-mini {
        background: rgba(116, 68, 159, .04);
        border: 1px solid rgba(116, 68, 159, .10);
        border-radius: 16px;
        padding: .85rem 1rem;
    }
    .hp-mini .label {
        color: #6f647f;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .08em;
        margin-bottom: .2rem;
    }
    .hp-mini .value {
        color: var(--hp-dark);
        font-weight: 800;
        margin-bottom: 0;
    }
    .hp-empty {
        background: #fff;
        border: 1px solid var(--hp-line);
        border-radius: 20px;
        padding: 1rem 1.1rem;
        color: #6f647f;
    }
    .hp-sign-nav {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: .85rem;
    }
    .hp-sign-card {
        background: #fff;
        border: 1px solid rgba(116, 68, 159, 0.10);
        border-radius: 20px;
        padding: .85rem;
        text-align: center;
        text-decoration: none !important;
        box-shadow: 0 10px 24px rgba(73, 42, 112, 0.05);
        transition: transform .2s ease, box-shadow .2s ease;
    }
    .hp-sign-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 34px rgba(73, 42, 112, 0.10);
    }
    .hp-sign-card.active {
        border-color: rgba(116, 68, 159, .35);
        box-shadow: 0 0 0 2px rgba(116, 68, 159, .08);
    }
    .hp-sign-card img {
        width: 72px;
        height: 72px;
        object-fit: contain;
        margin-bottom: .5rem;
    }
    .hp-sign-card span {
        display: block;
        color: #4b3e63;
        font-weight: 800;
        font-size: 14px;
    }
    .hp-content {
        color: #4b3e63;
        /*line-height: 1.8;*/
    }
    .hp-note {
        background: var(--hp-dark);
        color: #fff;
        border-radius: 16px;
        padding: .95rem 1rem;
        box-shadow: 0 8px 20px rgba(73, 42, 112, .10);
    }
    @media (max-width: 991px) {
        .hp-sign-nav { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .hp-media { grid-template-columns: 1fr; }
        .hp-sign-img { width: 100%; height: 220px; }
    }
    @media (max-width: 767px) {
        .horoscope-page { padding-top: .75rem; }
        .hp-hero { border-radius: 22px; padding: 1.1rem; }
        .hp-sign-nav { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .hp-sign-card {
            border-radius: 16px;
            padding: .65rem;
        }
        .hp-lk { grid-template-columns: 1fr; }
        .hp-sign-img {
            width: 100px;
            height: 100px;
            margin: 0 auto;
        }
    }
</style>

@section('content')
<div class="horoscope-page">
    <div class="container">
        <div class="hp-hero">
            <div class="hp-eyebrow">Daily Horoscope</div>
            <h1 class="hp-title">{{ $activeZodiac ? $activeZodiac . ' Horoscope' : 'Daily Horoscope' }}</h1>
            <p class="hp-subtitle">Check your day, week, and year in one place with a clean purple layout and a focused zodiac experience.</p>
            @if($activeZodiac)
                <div class="hp-active">
                    <i class="fa-solid fa-star"></i>
                    Active sign: {{ $activeZodiac }}
                </div>
            @endif
        </div>

        <div class="mt-4">
            <div class="hp-sign-nav">
                @foreach ($signItems as $horoscopesign)
                    <a href="{{ route('front.dailyHoroscope', ['slug' => $horoscopesign['slug']]) }}"
                       class="hp-sign-card {{ $activeZodiac === $horoscopesign['name'] ? 'active' : '' }}">
                        <img src="{{ $resolveImage(data_get($horoscopesign, 'image')) }}" alt="{{ data_get($horoscopesign, 'name', 'Sign') }}">
                        <span>{{ data_get($horoscopesign, 'name', '-') }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="hp-tabs-wrap mt-4">
            <ul class="nav nav-tabs" id="horoscopeTab" role="tablist">
                <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#dailyData">Daily</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#weeklyData">Weekly</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#yearlyData">Yearly</a></li>
            </ul>
        </div>

        <div class="hp-panel">
            <div class="tab-content" id="horoscopeTabContent">
                <div class="tab-pane fade show active" id="dailyData" role="tabpanel">
                    <div class="hp-section">
                        @if (!empty($today))
                            <div class="hp-card">
                                <div class="hp-card-h">
                                    <span>Daily Horoscope</span>
                                    <small>{{ data_get($today, 'date') ? date('d M Y', strtotime(data_get($today, 'date'))) : date('d M Y') }}</small>
                                </div>
                                <div class="hp-card-b">
                                    <div class="hp-media">
                                        <img class="hp-sign-img" src="{{ $resolveImage($activeImage) }}" alt="{{ data_get($today, 'zodiac', 'Zodiac') }}">
                                        <div>
                                            <h2 class="mb-2" style="color: var(--hp-dark); font-weight: 800;">{{ data_get($today, 'zodiac', 'Horoscope') }}</h2>
                                            <p class="hp-content mb-3">{{ data_get($today, 'bot_response', '-') }}</p>

                                            <div class="hp-lk">
                                                <div class="hp-mini">
                                                    <div class="label">Lucky Color</div>
                                                    <p class="value mb-0">{{ data_get($today, 'lucky_color', '-') }}</p>
                                                </div>
                                                <div class="hp-mini">
                                                    <div class="label">Lucky Number</div>
                                                    <p class="value mb-0">{{ data_get($today, 'lucky_number', '-') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="hp-empty text-center">No Daily Horoscope Found.</div>
                        @endif
                    </div>
                </div>

                <div class="tab-pane fade" id="weeklyData" role="tabpanel">
                    <div class="hp-section">
                        @if (!empty($weekly))
                            <div class="hp-card">
                                <div class="hp-card-h">
                                    <span>Weekly Horoscope</span>
                                    <small>{{ data_get($weekly, 'start_date') ? date('d M', strtotime(data_get($weekly, 'start_date'))) . ' - ' . date('d M Y', strtotime(data_get($weekly, 'end_date'))) : date('d M Y') }}</small>
                                </div>
                                <div class="hp-card-b">
                                    <div class="hp-media">
                                        <img class="hp-sign-img" src="{{ $resolveImage($activeImage) }}" alt="{{ data_get($weekly, 'zodiac', 'Zodiac') }}">
                                        <div>
                                            <h2 class="mb-2" style="color: var(--hp-dark); font-weight: 800;">{{ data_get($weekly, 'zodiac', 'Horoscope') }}</h2>
                                            <p class="hp-content mb-3">{{ data_get($weekly, 'bot_response', '-') }}</p>
                                            <div class="hp-lk">
                                                <div class="hp-mini"><div class="label">Lucky Color</div><p class="value mb-0">{{ data_get($weekly, 'lucky_color', '-') }}</p></div>
                                                <div class="hp-mini"><div class="label">Lucky Number</div><p class="value mb-0">{{ data_get($weekly, 'lucky_number', '-') }}</p></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="hp-empty text-center">No Weekly Horoscope Found.</div>
                        @endif
                    </div>
                </div>

                <div class="tab-pane fade" id="yearlyData" role="tabpanel">
                    <div class="hp-section">
                        @if (!empty($yearly))
                            <div class="hp-card">
                                <div class="hp-card-h">
                                    <span>Yearly Horoscope</span>
                                    <small>{{ date('Y') }}</small>
                                </div>
                                <div class="hp-card-b">
                                    <div class="hp-media">
                                        <img class="hp-sign-img" src="{{ $resolveImage($activeImage) }}" alt="{{ data_get($yearly, 'zodiac', 'Zodiac') }}">
                                        <div>
                                            <h2 class="mb-2" style="color: var(--hp-dark); font-weight: 800;">{{ data_get($yearly, 'zodiac', 'Horoscope') }}</h2>
                                            <p class="hp-content mb-3">{{ data_get($yearly, 'bot_response', '-') }}</p>

                                            <div class="row">
                                                <div class="col-12 col-md-6 mb-3">
                                                    <div class="hp-mini h-100">
                                                        <div class="label">Health</div>
                                                        <p class="value mb-0">{{ data_get($yearly, 'health_remark', '-') }}</p>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6 mb-3">
                                                    <div class="hp-mini h-100">
                                                        <div class="label">Status</div>
                                                        <p class="value mb-0">{{ data_get($yearly, 'status_remark', '-') }}</p>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6 mb-3">
                                                    <div class="hp-mini h-100">
                                                        <div class="label">Relationship</div>
                                                        <p class="value mb-0">{{ data_get($yearly, 'relationship_remark', '-') }}</p>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6 mb-3">
                                                    <div class="hp-mini h-100">
                                                        <div class="label">Finances</div>
                                                        <p class="value mb-0">{{ data_get($yearly, 'finances_remark', '-') }}</p>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6 mb-3">
                                                    <div class="hp-mini h-100">
                                                        <div class="label">Travel</div>
                                                        <p class="value mb-0">{{ data_get($yearly, 'travel_remark', '-') }}</p>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6 mb-3">
                                                    <div class="hp-mini h-100">
                                                        <div class="label">Friends</div>
                                                        <p class="value mb-0">{{ data_get($yearly, 'friends_remark', '-') }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="hp-empty text-center">No Yearly Horoscope Found.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- <div class="mt-4 hp-note">
            <strong>Why the horoscope was not showing:</strong> the frontend page was only loading a daily lookup, while the view expected daily, weekly, and yearly data. I fixed the controller to fetch all three and changed the daily lookup to use a date-safe query with a fallback when today's row is missing.
        </div> -->
    </div>
</div>
@endsection
