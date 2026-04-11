@extends('frontend.layout.master')

@php
    use Carbon\Carbon;

    $matchStatus = data_get($KundaliMatching, 'recordList.status');
    $match = data_get($KundaliMatching, 'recordList.response', []);
    $boy = $kundalimale ?? null;
    $girl = $kundalifemale ?? null;
    $hasMatch = !in_array($matchStatus, [400, 402], true);

    $fmtDate = function ($value) {
        try {
            return filled($value) ? Carbon::parse($value)->format('d M Y') : '-';
        } catch (\Throwable $e) {
            return '-';
        }
    };

    $rasiValue = function ($side) use ($match) {
        if (isset($match['bhakoot'])) {
            return $side === 'boy' ? data_get($match, 'bhakoot.boy_rasi_name', '-') : data_get($match, 'bhakoot.girl_rasi_name', '-');
        }
        return $side === 'boy' ? data_get($match, 'vasya.boy_rasi', '-') : data_get($match, 'vasya.girl_rasi', '-');
    };

    $scoreCards = [
        [
            'title' => 'Boy Manglik Report',
            'icon' => 'frontend/kundaliimages/mars.svg',
            'score' => data_get($KundaliMatching, 'boyManaglikRpt.response.score'),
        ],
        [
            'title' => 'Kundali Match Points',
            'icon' => 'frontend/kundaliimages/mars.svg',
            'score' => data_get($match, 'score'),
            'isMatch' => true,
        ],
        [
            'title' => 'Girl Manglik Report',
            'icon' => 'frontend/kundaliimages/mars.svg',
            'score' => data_get($KundaliMatching, 'girlMangalikRpt.response.score'),
        ],
    ];
@endphp

<style>
    .match-report-page {
        --km-dark: var(--theme-purple-dark);
        --km-mid: #74449f;
        --km-soft: #f5effc;
        --km-line: rgba(116, 68, 159, 0.14);
        background:
            radial-gradient(circle at top left, rgba(116, 68, 159, 0.14), transparent 26%),
            radial-gradient(circle at top right, rgba(149, 94, 203, 0.11), transparent 24%),
            linear-gradient(180deg, #fcf9ff 0%, #f6f0fd 100%);
        padding: 1.25rem 0 2.5rem;
    }
    .match-hero {
        text-align: center;
        padding: 1rem 0 1.25rem;
    }
    .match-hero h1 {
        color: var(--km-dark);
        font-size: clamp(1.7rem, 3vw, 2.35rem);
        font-weight: 800;
        margin-bottom: .45rem;
    }
    .match-hero .subtitle {
        color: #6f647f;
        max-width: 58rem;
        margin: 0 auto;
    }
    .pair-row {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: .85rem;
        flex-wrap: wrap;
        margin-top: .9rem;
    }
    .name-pill {
        border: 1px solid rgba(116, 68, 159, .25);
        color: var(--km-dark);
        background: #fff;
        border-radius: 8px;
        padding: .45rem .85rem;
        font-weight: 700;
        box-shadow: 0 6px 18px rgba(73, 42, 112, .07);
    }
    .match-heart {
        position: relative;
        width: 68px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--km-dark);
    }
    .match-heart i {
        color: #ff7ca8;
        position: absolute;
        top: -2px;
        font-size: 1.25rem;
    }
    .match-heart span {
        font-size: 1.9rem;
        line-height: 1;
    }
    .km-card {
        background: #fff;
        border: 1px solid var(--km-line);
        border-radius: 18px;
        box-shadow: 0 12px 30px rgba(73, 42, 112, .08);
        overflow: hidden;
        /* height: 100%; */
    }
    .km-card-head {
        background: linear-gradient(135deg, var(--km-dark), var(--km-mid));
        color: #fff;
        padding: .65rem .9rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: .45rem;
    }
    .km-card-head small {
        background: rgba(255,255,255,.16);
        border-radius: 999px;
        padding: .18rem .5rem;
        font-weight: 700;
        font-size: 11px;
    }
    .km-card-body {
        padding: 0;
    }
    .km-table {
        margin-bottom: 0;
    }
    .km-table th,
    .km-table td {
        border-color: rgba(116, 68, 159, 0.10) !important;
        vertical-align: top;
    }
    .km-table td:first-child,
    .km-table th:first-child {
        width: 34%;
        font-weight: 700;
        color: #4b3e63;
        background: rgba(116, 68, 159, .03);
    }
    .km-section-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--km-dark);
        margin: 1.2rem 0 .7rem;
    }
    .km-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
    }
    .km-metric {
        text-align: center;
        padding: 1rem;
    }
    .km-metric img {
        width: 58px;
        height: 58px;
        object-fit: contain;
    }
    .km-metric .label {
        margin-top: .55rem;
        font-weight: 700;
        color: #4b3e63;
    }
    .km-metric .score {
        color: var(--km-dark);
        font-weight: 800;
        margin-bottom: 0;
    }
    .km-note {
        background: var(--theme-purple-dark);
        border: 1px solid rgba(116, 68, 159, .22);
        border-radius: 12px;
        margin-top:5px;
        font-size:20px;
        text-align:center;
        padding: .85rem 1rem;
        color: #fff;
        box-shadow: 0 8px 20px rgba(73, 42, 112, .06);
    }
    .km-dosha {
        background: #fff;
        border: 1px solid var(--km-line);
        border-radius: 18px;
        padding: 1rem;
        box-shadow: 0 12px 30px rgba(73, 42, 112, .08);
        height: 100%;
    }
    .km-dosha h3 {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--km-dark);
        margin-bottom: .7rem;
    }
    .km-badge {
        display: inline-flex;
        padding: .38rem .7rem;
        border-radius: 999px;
        background: rgba(116, 68, 159, .08);
        color: var(--km-dark);
        font-weight: 700;
        font-size: 13px;
        margin: 0 .35rem .35rem 0;
    }
    .km-soft-box {
        background: rgba(116, 68, 159, .04);
        border: 1px solid rgba(116, 68, 159, .12);
        border-radius: 14px;
        padding: .85rem 1rem;
    }
    @media (max-width: 767px) {
        .match-report-page { padding-top: .75rem; }
        .km-grid { grid-template-columns: 1fr; }
        .pair-row { gap: .55rem; }
    }
</style>

@section('content')
<div class="match-report-page">
    <div class="container">
        <div class="match-hero">
            <h1>Kundli Matching Report</h1>
            <p class="subtitle mb-0">A clear, side-by-side compatibility report with aligned scoring, matching points, and dosha insights.</p>

            @if($hasMatch)
                <div class="pair-row">
                    <span class="name-pill">{{ data_get($boy, 'name', '-') }}</span>
                    <div class="match-heart"><i class="fa-solid fa-heart"></i><span>∞</span></div>
                    <span class="name-pill">{{ data_get($girl, 'name', '-') }}</span>
                </div>
            @endif
        </div>

        @if(!$hasMatch)
            <div class="km-note text-center mt-3">
                <h3 class="mb-2">No Kundali Match Found</h3>
                <p class="mb-0">Please try again with valid Kundali records.</p>
            </div>
        @else
            <div class="row">
                <div class="col-12 col-lg-6 mb-3">
                    <div class="km-card">
                        <div class="km-card-head"><i class="fa-solid fa-person"></i>Basic Details <small>Male</small></div>
                        <div class="km-card-body">
                            <table class="table table-bordered km-table mb-0">
                                <tbody>
                                    <tr><td>Name</td><td>{{ data_get($boy, 'name', '-') }}</td></tr>
                                    <tr><td>Birth Date &amp; Time</td><td>{{ $fmtDate(data_get($boy, 'birthDate')) }} | {{ data_get($boy, 'birthTime', '-') }}</td></tr>
                                    <tr><td>Birth Place</td><td>{{ data_get($boy, 'birthPlace', '-') }}</td></tr>
                                    <tr><td>Janam Rashi</td><td>{{ $rasiValue('boy') }}</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6 mb-3">
                    <div class="km-card">
                        <div class="km-card-head"><i class="fa-solid fa-person-dress"></i>Basic Details <small>Female</small></div>
                        <div class="km-card-body">
                            <table class="table table-bordered km-table mb-0">
                                <tbody>
                                    <tr><td>Name</td><td>{{ data_get($girl, 'name', '-') }}</td></tr>
                                    <tr><td>Birth Date &amp; Time</td><td>{{ $fmtDate(data_get($girl, 'birthDate')) }} | {{ data_get($girl, 'birthTime', '-') }}</td></tr>
                                    <tr><td>Birth Place</td><td>{{ data_get($girl, 'birthPlace', '-') }}</td></tr>
                                    <tr><td>Janam Rashi</td><td>{{ $rasiValue('girl') }}</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <h2 class="km-section-title">Match Ashtakoot Points</h2>
            <div class="km-card mb-3">
                <div class="table-responsive">
                    <table class="table table-bordered km-table mb-0">
                        <thead>
                            <tr>
                                <th>Attribute</th>
                                <th>Male</th>
                                <th>Female</th>
                                <th>Received</th>
                                <th>Out of</th>
                                <th>Area Of Life</th>
                                <th>Description</th>
                                <th>Meaning</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($match['varna']))
                            <tr>
                                <td>Varna</td>
                                <td>{{ data_get($match, 'varna.boy_varna', '-') }}</td>
                                <td>{{ data_get($match, 'varna.girl_varna', '-') }}</td>
                                <td>{{ data_get($match, 'varna.varna', '-') }}</td>
                                <td>{{ data_get($match, 'varna.full_score', '-') }}</td>
                                <td>Natural Refinement / Work</td>
                                <td>{{ data_get($match, 'varna.description', '-') }}</td>
                                <td>Varna refers to the mental compatibility of the two persons involved.</td>
                            </tr>
                            @endif

                            <tr>
                                <td>Vasya</td>
                                <td>{{ data_get($match, 'vasya.boy_vasya', data_get($match, 'vasya.boy_rasi', '-')) }}</td>
                                <td>{{ data_get($match, 'vasya.girl_vasya', data_get($match, 'vasya.girl_rasi', '-')) }}</td>
                                <td>{{ data_get($match, 'vasya.vasya', '-') }}</td>
                                <td>{{ data_get($match, 'vasya.full_score', '-') }}</td>
                                <td>Inate Givng / Attraction</td>
                                <td>{{ data_get($match, 'vasya.description', '-') }}</td>
                                <td>Vasya indicates the bride and groom's tendency to dominate or influence each other in a marriage.</td>
                            </tr>

                            @if(isset($match['tara']))
                            <tr>
                                <td>Tara</td>
                                <td>{{ data_get($match, 'tara.boy_tara', '-') }}</td>
                                <td>{{ data_get($match, 'tara.girl_tara', '-') }}</td>
                                <td>{{ data_get($match, 'tara.tara', '-') }}</td>
                                <td>{{ data_get($match, 'tara.full_score', '-') }}</td>
                                <td>Comfort - Prosperity - Health</td>
                                <td>{{ data_get($match, 'tara.description', '-') }}</td>
                                <td>Tara is the indicator of the birth star compatibility.</td>
                            </tr>
                            @endif

                            <tr>
                                <td>Yoni</td>
                                <td>{{ data_get($match, 'yoni.boy_yoni', '-') }}</td>
                                <td>{{ data_get($match, 'yoni.girl_yoni', '-') }}</td>
                                <td>{{ data_get($match, 'yoni.yoni', '-') }}</td>
                                <td>{{ data_get($match, 'yoni.full_score', '-') }}</td>
                                <td>Physical Intimacy</td>
                                <td>{{ data_get($match, 'yoni.description', '-') }}</td>
                                <td>Yoni is the indicator of the sexual or physical compatibility between the bride and the groom.</td>
                            </tr>

                            @if(isset($match['grahamaitri']))
                            <tr>
                                <td>Maitri</td>
                                <td>{{ data_get($match, 'grahamaitri.boy_lord', '-') }}</td>
                                <td>{{ data_get($match, 'grahamaitri.girl_lord', '-') }}</td>
                                <td>{{ data_get($match, 'grahamaitri.grahamaitri', '-') }}</td>
                                <td>{{ data_get($match, 'grahamaitri.full_score', '-') }}</td>
                                <td>Friendliness of Sign Lords</td>
                                <td>{{ data_get($match, 'grahamaitri.description', '-') }}</td>
                                <td>The couple will be extremely communicative and friendly.</td>
                            </tr>
                            @endif

                            <tr>
                                <td>Gana</td>
                                <td>{{ data_get($match, 'gana.boy_gana', '-') }}</td>
                                <td>{{ data_get($match, 'gana.girl_gana', '-') }}</td>
                                <td>{{ data_get($match, 'gana.gana', '-') }}</td>
                                <td>{{ data_get($match, 'gana.full_score', '-') }}</td>
                                <td>Temperament</td>
                                <td>{{ data_get($match, 'gana.description', '-') }}</td>
                                <td>Gana indicates the temperament of the bride and groom.</td>
                            </tr>

                            @if(isset($match['bhakoot']))
                            <tr>
                                <td>Bhakuta</td>
                                <td>{{ data_get($match, 'bhakoot.boy_rasi_name', '-') }}</td>
                                <td>{{ data_get($match, 'bhakoot.girl_rasi_name', '-') }}</td>
                                <td>{{ data_get($match, 'bhakoot.bhakoot', '-') }}</td>
                                <td>{{ data_get($match, 'bhakoot.full_score', '-') }}</td>
                                <td>Health and wealth</td>
                                <td>{{ data_get($match, 'bhakoot.description', '-') }}</td>
                                <td>This is related to family prosperity, health and overall harmony.</td>
                            </tr>
                            @endif

                            @if(isset($match['nadi']))
                            <tr>
                                <td>Nadi</td>
                                <td>{{ data_get($match, 'nadi.boy_nadi', '-') }}</td>
                                <td>{{ data_get($match, 'nadi.girl_nadi', '-') }}</td>
                                <td>{{ data_get($match, 'nadi.nadi', '-') }}</td>
                                <td>{{ data_get($match, 'nadi.full_score', '-') }}</td>
                                <td>Progeny</td>
                                <td>{{ data_get($match, 'nadi.description', '-') }}</td>
                                <td>This contributes to the health compatibility of the couple.</td>
                            </tr>
                            @endif

                            @if(isset($match['dina']))
                            <tr>
                                <td>Dina</td>
                                <td>{{ data_get($match, 'dina.boy_star', '-') }}</td>
                                <td>{{ data_get($match, 'dina.girl_star', '-') }}</td>
                                <td>{{ data_get($match, 'dina.dina', '-') }}</td>
                                <td>{{ data_get($match, 'dina.full_score', '-') }}</td>
                                <td>Day Star</td>
                                <td>{{ data_get($match, 'dina.description', '-') }}</td>
                                <td>This gun is related to the birth star compatibility.</td>
                            </tr>
                            @endif

                            @if(isset($match['mahendra']))
                            <tr>
                                <td>Mahendra</td>
                                <td>{{ data_get($match, 'mahendra.boy_star', '-') }}</td>
                                <td>{{ data_get($match, 'mahendra.girl_star', '-') }}</td>
                                <td>{{ data_get($match, 'mahendra.mahendra', '-') }}</td>
                                <td>{{ data_get($match, 'mahendra.full_score', '-') }}</td>
                                <td>Childbirth</td>
                                <td>{{ data_get($match, 'mahendra.description', '-') }}</td>
                                <td>It reflects the health and progeny compatibility.</td>
                            </tr>
                            @endif

                            @if(isset($match['sthree']))
                            <tr>
                                <td>Sthree</td>
                                <td>{{ data_get($match, 'sthree.boy_star', '-') }}</td>
                                <td>{{ data_get($match, 'sthree.girl_star', '-') }}</td>
                                <td>{{ data_get($match, 'sthree.sthree', '-') }}</td>
                                <td>{{ data_get($match, 'sthree.full_score', '-') }}</td>
                                <td>Gender Harmony</td>
                                <td>{{ data_get($match, 'sthree.description', '-') }}</td>
                                <td>It evaluates compatibility around feminine energy and harmony.</td>
                            </tr>
                            @endif

                            @if(isset($match['rasi']))
                            <tr>
                                <td>Rasi</td>
                                <td>{{ data_get($match, 'rasi.boy_rasi', '-') }}</td>
                                <td>{{ data_get($match, 'rasi.girl_rasi', '-') }}</td>
                                <td>{{ data_get($match, 'rasi.rasi', '-') }}</td>
                                <td>{{ data_get($match, 'rasi.full_score', '-') }}</td>
                                <td>Zodiac Match</td>
                                <td>{{ data_get($match, 'rasi.description', '-') }}</td>
                                <td>This checks overall compatibility between the rashi of both partners.</td>
                            </tr>
                            @endif

                            @if(isset($match['rasiathi']))
                            <tr>
                                <td>Rasiathi</td>
                                <td>{{ data_get($match, 'rasiathi.boy_lord', '-') }}</td>
                                <td>{{ data_get($match, 'rasiathi.girl_lord', '-') }}</td>
                                <td>{{ data_get($match, 'rasiathi.rasiathi', '-') }}</td>
                                <td>{{ data_get($match, 'rasiathi.full_score', '-') }}</td>
                                <td>Lord Match</td>
                                <td>{{ data_get($match, 'rasiathi.description', '-') }}</td>
                                <td>This measures the relation between the lords of both charts.</td>
                            </tr>
                            @endif

                            @if(isset($match['rajju']))
                            <tr>
                                <td>Rajju</td>
                                <td>{{ data_get($match, 'rajju.boy_rajju', '-') }}</td>
                                <td>{{ data_get($match, 'rajju.girl_rajju', '-') }}</td>
                                <td>{{ data_get($match, 'rajju.rajju', '-') }}</td>
                                <td>{{ data_get($match, 'rajju.full_score', '-') }}</td>
                                <td>Longevity</td>
                                <td>{{ data_get($match, 'rajju.description', '-') }}</td>
                                <td>This compares long-term family and relationship stability.</td>
                            </tr>
                            @endif

                            @if(isset($match['vedha']))
                            <tr>
                                <td>Vedha</td>
                                <td>{{ data_get($match, 'vedha.boy_star', '-') }}</td>
                                <td>{{ data_get($match, 'vedha.girl_star', '-') }}</td>
                                <td>{{ data_get($match, 'vedha.vedha', '-') }}</td>
                                <td>{{ data_get($match, 'vedha.full_score', '-') }}</td>
                                <td>Obstacle Check</td>
                                <td>{{ data_get($match, 'vedha.long_description', data_get($match, 'vedha.description', '-')) }}</td>
                                <td>This indicates the possibility of obstacles in marriage.</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                  <div class="km-note mb-3">
                Ashtakoot matching between male and female is {{ data_get($match, 'score', '-') }} out of 36 points.
                @if((int) data_get($match, 'score', 0) < 18)
                    This is a weak score, so the match is considered unfavourable.
                @else
                    This is a decent score and indicates compatibility.
                @endif
            </div>
            </div>

          

            <h2 class="km-section-title">Dosha</h2>
            <div class="km-grid mb-3">
                @foreach($scoreCards as $card)
                    <div class="km-card">
                        <div class="km-metric">
                            <img src="{{ asset($card['icon']) }}" alt="{{ $card['title'] }}">
                            <div class="label">{{ $card['title'] }}</div>
                            <p class="score">
                                @if(!empty($card['isMatch']))
                                    {{ $card['score'] }} out of 36
                                @else
                                    {{ $card['score'] }} out of 100
                                @endif
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="row">
                <div class="col-12 col-lg-6 mb-3">
                    <div class="km-dosha">
                        <h3>Boy Manglik Report</h3>
                        <div class="km-soft-box">
                            <p class="mb-2"><strong>Factors:</strong> {{ implode(', ', data_get($KundaliMatching, 'boyManaglikRpt.response.factors', [])) }}</p>
                            <p class="mb-2"><strong>Aspects:</strong> {{ implode(', ', data_get($KundaliMatching, 'boyManaglikRpt.response.aspects', [])) }}</p>
                            <p class="mb-0"><strong>Response:</strong> {{ data_get($KundaliMatching, 'boyManaglikRpt.response.bot_response', '-') }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6 mb-3">
                    <div class="km-dosha">
                        <h3>Girl Manglik Report</h3>
                        <div class="km-soft-box">
                            <p class="mb-2"><strong>Factors:</strong> {{ implode(', ', data_get($KundaliMatching, 'girlMangalikRpt.response.factors', [])) }}</p>
                            <p class="mb-2"><strong>Aspects:</strong> {{ implode(', ', data_get($KundaliMatching, 'girlMangalikRpt.response.aspects', [])) }}</p>
                            <p class="mb-0"><strong>Response:</strong> {{ data_get($KundaliMatching, 'girlMangalikRpt.response.bot_response', '-') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
