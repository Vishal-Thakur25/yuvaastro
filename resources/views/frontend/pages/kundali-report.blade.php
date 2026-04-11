@extends('frontend.layout.master')

@php
    use Carbon\Carbon;

    $status = data_get($KundaliReport, 'status');
    $record = data_get($KundaliReport, 'recordList', []);
    $planet = data_get($KundaliReport, 'planet.response', []);
    $personal = data_get($KundaliReport, 'personal.response', []);
    $charts = data_get($KundaliReport, 'charts', []);
    $hasReport = !in_array($status, [400, 402], true) && !empty($record);

    $formatDate = function ($value) {
        try {
            return filled($value) ? Carbon::parse($value)->format('d M Y') : '-';
        } catch (\Throwable $e) {
            return '-';
        }
    };

    $summaryChips = $hasReport ? [
        ['icon' => 'fa-user', 'label' => data_get($record, 'name', '-')],
        ['icon' => 'fa-calendar-days', 'label' => $formatDate(data_get($record, 'birthDate'))],
        ['icon' => 'fa-clock', 'label' => data_get($record, 'birthTime', '-')],
        ['icon' => 'fa-location-dot', 'label' => data_get($record, 'birthPlace', '-')],
        ['icon' => 'fa-moon', 'label' => 'Rasi: ' . data_get($planet, 'rasi', '-')],
    ] : [];
@endphp

<style>
    .kundali-report-page {
        --kr-dark: var(--theme-purple-dark);
        --kr-mid: #74449f;
        --kr-light: #f4edfb;
        --kr-line: rgba(116, 68, 159, 0.14);
        background:
            radial-gradient(circle at top left, rgba(116, 68, 159, 0.16), transparent 26%),
            radial-gradient(circle at top right, rgba(149, 94, 203, 0.12), transparent 24%),
            linear-gradient(180deg, #fcf9ff 0%, #f5effc 100%);
        padding: 1.25rem 0 2.5rem;
    }
    .kr-hero {
        background: linear-gradient(135deg, var(--kr-dark), #6a3fa0 60%, #8d5ac4);
        color: #fff;
        border-radius: 28px;
        padding: 1.4rem 1.4rem 1.2rem;
        box-shadow: 0 18px 50px rgba(73, 42, 112, 0.18);
    }
    .kr-eyebrow {
        text-transform: uppercase;
        letter-spacing: .14em;
        font-weight: 800;
        font-size: 11px;
        opacity: .85;
    }
    .kr-title {
        font-size: clamp(1.55rem, 2.8vw, 2.35rem);
        font-weight: 800;
        color:#fff;
        line-height: 1.1;
        margin: .35rem 0 .6rem;
    }
    .kr-summary {
        color: rgba(255,255,255,.88);
        max-width: 60rem;
        margin-bottom: 0;
    }
    .kr-chip-row {
        display: flex;
        flex-wrap: wrap;
        gap: .6rem;
        margin-top: 1rem;
    }
    .kr-chip {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .48rem .82rem;
        border-radius: 999px;
        background: rgba(255,255,255,.14);
        border: 1px solid rgba(255,255,255,.16);
        font-size: 13px;
        font-weight: 700;
    }
    .kr-action {
        margin-top: 1rem;
        display: flex;
        gap: .75rem;
        flex-wrap: wrap;
    }
    .kr-action .btn {
        border-radius: 999px;
        padding: .7rem 1.15rem;
        font-weight: 700;
    }
    .kr-tabs-wrap {
        margin-top: 1rem;
        overflow-x: auto;
        scrollbar-width: thin;
    }
    .kr-tabs-wrap .nav-tabs {
        display: inline-flex;
        flex-wrap: nowrap;
        gap: .45rem;
        padding: .35rem;
        border: 0;
        margin: 0;
        background: rgba(255,255,255,.7);
        border: 1px solid var(--kr-line);
        border-radius: 18px;
        box-shadow: 0 10px 28px rgba(73, 42, 112, 0.08);
    }
    .kr-tabs-wrap .nav-link {
        white-space: nowrap;
        border: 0 !important;
        border-radius: 14px !important;
        padding: .72rem 1rem !important;
        color: #6f647f !important;
        font-weight: 800;
        font-size: 13px;
    }
    .kr-tabs-wrap .nav-link.active {
        background: linear-gradient(135deg, var(--kr-dark), var(--kr-mid));
        color: #fff !important;
    }
    .kr-panel {
        margin-top: 1rem;
        background: #fff;
        border: 1px solid var(--kr-line);
        border-radius: 24px;
        box-shadow: 0 18px 45px rgba(73, 42, 112, .10);
        overflow: hidden;
    }
    .kr-section {
        padding: 1rem;
    }
    .kr-section-title {
        color: var(--kr-dark);
        font-weight: 800;
        margin-bottom: .85rem;
    }
    .kr-card {
        background: #fff;
        border: 1px solid rgba(116, 68, 159, 0.10);
        border-radius: 20px;
        box-shadow: 0 10px 24px rgba(73, 42, 112, 0.06);
        overflow: hidden;
        height: 100%;
    }
    .kr-card-h {
        padding: .9rem 1rem;
        color: #fff;
        font-weight: 800;
        background: linear-gradient(135deg, var(--kr-dark), var(--kr-mid));
    }
    .kr-card-b { padding: 1rem; }
    .kr-card-b svg {
        display: block;
        max-width: 100%;
        height: auto;
        margin: 0 auto;
    }
    .kr-table-wrap {
        overflow: auto;
        border: 1px solid rgba(116, 68, 159, 0.10);
        border-radius: 16px;
    }
    .kr-table-wrap table { margin-bottom: 0; }
    .kr-table-wrap th {
        background: var(--kr-light);
        color: var(--kr-dark);
        font-weight: 800;
        white-space: nowrap;
    }
    .kr-table-wrap td,
    .kr-table-wrap th {
        border-color: rgba(116, 68, 159, 0.08) !important;
        white-space: nowrap;
    }
    .kr-empty {
        margin-top: 1rem;
        background: #fff;
        border: 1px solid var(--kr-line);
        border-radius: 24px;
        padding: 1.8rem 1.2rem;
        box-shadow: 0 18px 45px rgba(73, 42, 112, .10);
    }
    .kr-empty h3 {
        color: var(--kr-dark);
        font-weight: 800;
    }
    .kr-muted { color: #736886; }
    @media (max-width: 991.98px) {
        .kr-card-b {
            padding: .875rem;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .kr-card-b svg {
            width: 100% !important;
            min-width: 0;
        }
    }
    @media (max-width: 767px) {
        .kundali-report-page { padding-top: .75rem; }
        .kr-hero { border-radius: 22px; padding: 1.1rem; }
    }
</style>

@section('content')
<div class="kundali-report-page">
    <div class="container">
        <div class="kr-hero">
            <div class="kr-eyebrow">Janam Kundali Report</div>
            <h1 class="kr-title">{{ $hasReport ? data_get($record, 'name', 'Kundali Report') : 'No Kundali Found' }}</h1>
            <p class="kr-summary">
                {{ $hasReport ? 'A polished summary of birth details, planetary positions, dasha cycles, doshas, and personalized insights.' : 'The report could not be generated for the selected Kundali.' }}
            </p>

            @if($hasReport)
                <div class="kr-chip-row">
                    @foreach($summaryChips as $chip)
                        <span class="kr-chip"><i class="fa-solid {{ $chip['icon'] }}"></i>{{ $chip['label'] }}</span>
                    @endforeach
                </div>
                <div class="kr-action">
                    <a href="{{ route('front.getkundali') }}" class="btn btn-light"><i class="fa-solid fa-arrow-left mr-1"></i>Back to Janam Kundali</a>
                    @if(filled(data_get($record, 'pdf_link')) && data_get($record, 'pdf_type') !== 'basic')
                        <a href="{{ data_get($record, 'pdf_link') }}" class="btn btn-outline-light" target="_blank" rel="noopener">
                            <i class="fa-solid fa-file-pdf mr-1"></i>Open PDF
                        </a>
                    @endif
                </div>
            @endif
        </div>

        @if(!$hasReport)
            <div class="kr-empty text-center">
                <h3 class="mb-2">No Kundali Found</h3>
                <p class="mb-0 kr-muted">Please submit the details again, or wait a moment if the report is still generating.</p>
            </div>
        @else
            <div class="kr-tabs-wrap">
                <ul class="nav nav-tabs" id="kundaliTab" role="tablist">
                    <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#basic">Basic Details</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#planetaryposition">Planetary Position</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#predictions">Predictions</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#shodashvarga">Shodashvarga</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#ashtakvarga">Ashtakvarga</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#mahadasha">Mahadasha</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#yogini">Yogini Dasha</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#dosha">Dosha</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#report">Report</a></li>
                </ul>
            </div>

            <div class="kr-panel">
                <div class="tab-content" id="kundaliTabContent">
                    <div class="tab-pane fade show active" id="basic" role="tabpanel">
                        <div class="kr-section">
                            <div class="row">
                                <div class="col-12 col-lg-6 mb-3">
                                    <div class="kr-card">
                                        <div class="kr-card-h">Birth Details</div>
                                        <div class="kr-card-b">
                                            <div class="kr-table-wrap">
                                                <table class="table table-bordered mb-0">
                                                    <tbody>
                                                        <tr><td>Name</td><td>{{ data_get($record, 'name', '-') }}</td></tr>
                                                        <tr><td>Birth Date</td><td>{{ $formatDate(data_get($record, 'birthDate')) }}</td></tr>
                                                        <tr><td>Birth Time</td><td>{{ data_get($record, 'birthTime', '-') }}</td></tr>
                                                        <tr><td>Birth Place</td><td>{{ data_get($record, 'birthPlace', '-') }}</td></tr>
                                                        <tr><td>Latitude</td><td>{{ data_get($record, 'latitude', '-') }}</td></tr>
                                                        <tr><td>Longitude</td><td>{{ data_get($record, 'longitude', '-') }}</td></tr>
                                                        <tr><td>Timezone</td><td>{{ data_get($record, 'timezone', '-') }}</td></tr>
                                                        <tr><td>Rasi</td><td>{{ data_get($planet, 'rasi', '-') }}</td></tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 mb-3">
                                    <div class="kr-card">
                                        <div class="kr-card-h">Panchang Details</div>
                                        <div class="kr-card-b">
                                            <div class="kr-table-wrap">
                                                <table class="table table-bordered mb-0">
                                                    <tbody>
                                                        <tr><td>Tithi</td><td>{{ data_get($planet, 'panchang.tithi', '-') }}</td></tr>
                                                        <tr><td>Yoga</td><td>{{ data_get($planet, 'panchang.yoga', '-') }}</td></tr>
                                                        <tr><td>Karana</td><td>{{ data_get($planet, 'panchang.karana', '-') }}</td></tr>
                                                        <tr><td>Sun Rise</td><td>{{ data_get($planet, 'panchang.sunrise_at_birth', '-') }}</td></tr>
                                                        <tr><td>Sun Set</td><td>{{ data_get($planet, 'panchang.sunset_at_birth', '-') }}</td></tr>
                                                        <tr><td>Ayanamsa</td><td>{{ data_get($planet, 'panchang.ayanamsa_name', '-') }}</td></tr>
                                                        <tr><td>Hora</td><td>{{ data_get($planet, 'panchang.hora_lord', '-') }}</td></tr>
                                                        <tr><td>Day Lord</td><td>{{ data_get($planet, 'panchang.day_lord', '-') }}</td></tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="planetaryposition" role="tabpanel">
                        <div class="kr-section">
                            <h2 class="kr-section-title">Planetary Position</h2>
                            <div class="kr-table-wrap">
                                <table class="table table-bordered mb-0">
                                    <thead>
                                        <tr>
                                            <th>Planet</th>
                                            <th>C</th>
                                            <th>R</th>
                                            <th>Rashi</th>
                                            <th>Local Degree</th>
                                            <th>Global Degree</th>
                                            <th>Nakshatra</th>
                                            <th>Pada</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $planetRows = collect($planet)->filter(fn ($value, $key) => is_int($key))->values(); @endphp
                                        @forelse($planetRows as $planetdata)
                                            <tr>
                                                <td>{{ data_get($planetdata, 'full_name', 'N/A') }}</td>
                                                <td>{{ data_get($planetdata, 'is_combust') ? 'C' : '' }}</td>
                                                <td>{{ data_get($planetdata, 'retro') ? 'R' : '' }}</td>
                                                <td>{{ data_get($planetdata, 'zodiac', 'N/A') }}</td>
                                                <td>{{ data_get($planetdata, 'local_degree', 'N/A') }}</td>
                                                <td>{{ data_get($planetdata, 'global_degree', 'N/A') }}</td>
                                                <td>{{ data_get($planetdata, 'nakshatra', 'N/A') }}</td>
                                                <td>{{ data_get($planetdata, 'nakshatra_pada', 'N/A') }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="8" class="text-center text-muted py-4">No planet data available.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="predictions" role="tabpanel">
                        <div class="kr-section">
                            <h2 class="kr-section-title">House Predictions</h2>
                            <div class="row">
                                @forelse($personal as $index => $prediction)
                                    <div class="col-12 col-md-6 mb-3">
                                        <div class="kr-card">
                                            <div class="kr-card-h">{{ ['First','Second','Third','Fourth','Fifth','Sixth','Seventh','Eighth','Ninth','Tenth','Eleventh','Twelfth'][$index] ?? ($index + 1) }} House</div>
                                            <div class="kr-card-b">
                                                <p class="mb-0">{{ data_get($prediction, 'personalised_prediction', '-') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-muted">No prediction data available.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="shodashvarga" role="tabpanel">
                        <div class="kr-section">
                            <h2 class="kr-section-title">Shodashvarga</h2>
                            <div class="row">
                                @forelse($charts as $key => $chart)
                                    <div class="col-12 col-sm-6 col-lg-4 mb-3">
                                        <div class="kr-card">
                                            <div class="kr-card-h">{{ ['D1' => 'Rasi', 'D2' => 'Hora', 'D3' => 'Drekkana', 'D4' => 'Chaturthamsa', 'D5' => 'Panchamamsa', 'D6' => 'Shastamsa', 'D7' => 'Saptamsa', 'D8' => 'Astamsa', 'D9' => 'Navamsa', 'D10' => 'Dasamsa', 'D11' => 'Rudramsa', 'D12' => 'Dwadasamsa', 'D16' => 'Shodasamsa', 'D20' => 'Vimsamsa', 'D24' => 'Siddhamsa', 'D27' => 'Nakshatramsa', 'D30' => 'Trimsamsa', 'D40' => 'Khavedamsa', 'D45' => 'Akshavedamsa', 'D60' => 'Shastyamsa', 'chalit' => 'Chalit', 'sun' => 'Sun', 'moon' => 'Moon', 'kp_chalit' => 'KP Chalit'][$key] ?? $key }}</div>
                                            <div class="kr-card-b">{!! $chart !!}</div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-muted">No chart data available.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="ashtakvarga" role="tabpanel">
                        <div class="kr-section">
                            <h2 class="kr-section-title">Ashtakvarga</h2>
                            <div class="kr-card mb-3">
                                <div class="kr-card-b">
                                    <div class="kr-table-wrap">
                                        <table class="table table-bordered mb-0">
                                            <thead>
                                                <tr>
                                                    <th>&nbsp;</th>
                                                    @foreach(data_get($KundaliReport, 'ashtakvarga.response.ashtakvarga_order', []) as $name)
                                                        @if($name !== 'Ascendant')
                                                            <th>{{ $name }}</th>
                                                        @endif
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse(data_get($KundaliReport, 'ashtakvarga.response.ashtakvarga_order', []) as $index => $name)
                                                    @if($name !== 'Ascendant')
                                                        <tr>
                                                            <td>{{ $name }}</td>
                                                            @foreach(data_get($KundaliReport, 'ashtakvarga.response.ashtakvarga_points.' . $index, []) as $points)
                                                                <td>{{ $points }}</td>
                                                            @endforeach
                                                        </tr>
                                                    @endif
                                                @empty
                                                    <tr><td colspan="13" class="text-center text-muted py-4">No Ashtakvarga data available.</td></tr>
                                                @endforelse
                                                @if(data_get($KundaliReport, 'ashtakvarga.response.ashtakvarga_total'))
                                                    <tr>
                                                        <td>Total</td>
                                                        @foreach(data_get($KundaliReport, 'ashtakvarga.response.ashtakvarga_total', []) as $total)
                                                            <td>{{ $total }}</td>
                                                        @endforeach
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <h2 class="kr-section-title">Binnashtakvarga</h2>
                            <div class="kr-card">
                                <div class="kr-card-b">
                                    <div class="kr-table-wrap">
                                        <table class="table table-bordered mb-0">
                                            <thead>
                                                <tr>
                                                    @foreach($binnashtakvarga ?? [] as $name => $points)
                                                        <th>{{ $name }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @for($i = 0; $i < 12; $i++)
                                                    <tr>
                                                        @foreach($binnashtakvarga ?? [] as $points)
                                                            <td>{{ data_get($points, $i, '-') }}</td>
                                                        @endforeach
                                                    </tr>
                                                @endfor
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="mahadasha" role="tabpanel">
                        <div class="kr-section">
                            <h2 class="kr-section-title">Mahadasha</h2>
                            <div class="kr-card mb-3">
                                <div class="kr-card-b">
                                    <div class="kr-table-wrap">
                                        <table class="table table-bordered mb-0">
                                            <thead>
                                                <tr><th>MahaDasha</th><th>MahaDasha Order</th></tr>
                                            </thead>
                                            <tbody>
                                                @forelse(data_get($KundaliReport, 'mahaDasha.response.mahadasha', []) as $index => $mahadasha)
                                                    <tr>
                                                        <td>{{ $mahadasha }}</td>
                                                        <td>{{ data_get($KundaliReport, 'mahaDasha.response.mahadasha_order.' . $index, '-') }}</td>
                                                    </tr>
                                                @empty
                                                    <tr><td colspan="2" class="text-center text-muted py-4">No Mahadasha data available.</td></tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <h2 class="kr-section-title">Mahadasha Predictions</h2>
                            <div class="row">
                                @forelse(data_get($KundaliReport, 'mahaDashaPrediction.response.dashas', []) as $prediction)
                                    <div class="col-12 col-md-6 mb-3">
                                        <div class="kr-card">
                                            <div class="kr-card-h">{{ data_get($prediction, 'name', 'Prediction') }}</div>
                                            <div class="kr-card-b">
                                                <p class="mb-1"><strong>Prediction:</strong> {{ data_get($prediction, 'prediction', '-') }}</p>
                                                <p class="mb-0"><strong>End Date:</strong> {{ data_get($prediction, 'end_date', '-') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-muted">No Mahadasha prediction data available.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="yogini" role="tabpanel">
                        <div class="kr-section">
                            <h2 class="kr-section-title">Yogini Dasha</h2>
                            <div class="kr-card">
                                <div class="kr-card-b">
                                    <div class="kr-table-wrap">
                                        <table class="table table-bordered mb-0">
                                            <thead>
                                                <tr><th>Dasha</th><th>Lord</th><th>End Date</th></tr>
                                            </thead>
                                            <tbody>
                                                @forelse(data_get($KundaliReport, 'yoginiDashaMain.response.dasha_list', []) as $index => $dasha)
                                                    <tr>
                                                        <td>{{ $dasha }}</td>
                                                        <td>{{ data_get($KundaliReport, 'yoginiDashaMain.response.dasha_lord_list.' . $index, '-') }}</td>
                                                        <td>{{ data_get($KundaliReport, 'yoginiDashaMain.response.dasha_end_dates.' . $index, '-') }}</td>
                                                    </tr>
                                                @empty
                                                    <tr><td colspan="3" class="text-center text-muted py-4">No Yogini Dasha data available.</td></tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="dosha" role="tabpanel">
                        <div class="kr-section">
                            <h2 class="kr-section-title">Dosha Summary</h2>
                            <div class="row">
                                <div class="col-12 col-md-6 mb-3">
                                    <div class="kr-card">
                                        <div class="kr-card-h">Mangal Dosh</div>
                                        <div class="kr-card-b">
                                            <p>{{ data_get($KundaliReport, 'mangalDosh.response.bot_response', 'No data available.') }}</p>
                                            @foreach(data_get($KundaliReport, 'mangalDosh.response.factors', []) as $factor)
                                                <span class="kr-chip" style="background: rgba(116, 68, 159, .08); color: var(--kr-dark); margin-bottom: .35rem;">{{ $factor }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 mb-3">
                                    <div class="kr-card">
                                        <div class="kr-card-h">Kaal Sarp Dosh</div>
                                        <div class="kr-card-b">
                                            <p>{{ data_get($KundaliReport, 'kaalsarpDosh.response.bot_response', 'No data available.') }}</p>
                                            @foreach(data_get($KundaliReport, 'kaalsarpDosh.response.remedies', []) as $remedy)
                                                <span class="kr-chip" style="background: rgba(116, 68, 159, .08); color: var(--kr-dark); margin-bottom: .35rem;">{{ $remedy }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 mb-3">
                                    <div class="kr-card">
                                        <div class="kr-card-h">Manglik Dosh</div>
                                        <div class="kr-card-b">
                                            <p>{{ data_get($KundaliReport, 'manglikDosh.response.bot_response', 'No data available.') }}</p>
                                            @foreach(data_get($KundaliReport, 'manglikDosh.response.aspects', []) as $aspect)
                                                <span class="kr-chip" style="background: rgba(116, 68, 159, .08); color: var(--kr-dark); margin-bottom: .35rem;">{{ $aspect }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 mb-3">
                                    <div class="kr-card">
                                        <div class="kr-card-h">Pitra Dosh</div>
                                        <div class="kr-card-b">
                                            <p class="mb-0">{{ data_get($KundaliReport, 'pitraDosh.response.bot_response', 'No data available.') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mb-3">
                                    <div class="kr-card">
                                        <div class="kr-card-h">Papasamaya Dosh</div>
                                        <div class="kr-card-b">
                                            <div class="kr-table-wrap">
                                                <table class="table table-bordered mb-0">
                                                    <tbody>
                                                        <tr><td>Rahu</td><td>{{ data_get($KundaliReport, 'papasamayaDosh.response.rahu_papa', '-') }}</td></tr>
                                                        <tr><td>Sun</td><td>{{ data_get($KundaliReport, 'papasamayaDosh.response.sun_papa', '-') }}</td></tr>
                                                        <tr><td>Saturn</td><td>{{ data_get($KundaliReport, 'papasamayaDosh.response.saturn_papa', '-') }}</td></tr>
                                                        <tr><td>Mars</td><td>{{ data_get($KundaliReport, 'papasamayaDosh.response.mars_papa', '-') }}</td></tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="report" role="tabpanel">
                        <div class="kr-section">
                            <h2 class="kr-section-title">Ascendant Report</h2>
                            <div class="kr-card mb-3">
                                <div class="kr-card-b">
                                    <div class="kr-table-wrap">
                                        <table class="table table-bordered mb-0">
                                            <thead>
                                                <tr><th>Aspect</th><th>Details</th></tr>
                                            </thead>
                                            <tbody>
                                                @forelse(data_get($KundaliReport, 'ascendantReport.response', []) as $ascendant)
                                                    <tr><td><strong>Ascendant</strong></td><td>{{ data_get($ascendant, 'ascendant', '-') }}</td></tr>
                                                    <tr><td><strong>Ascendant Lord</strong></td><td>{{ data_get($ascendant, 'ascendant_lord', '-') }}</td></tr>
                                                    <tr><td><strong>Ascendant Lord Location</strong></td><td>{{ data_get($ascendant, 'ascendant_lord_location', '-') }} ({{ data_get($ascendant, 'ascendant_lord_house_location', '-') }}th house)</td></tr>
                                                    <tr><td><strong>General Prediction</strong></td><td>{{ data_get($ascendant, 'general_prediction', '-') }}</td></tr>
                                                    <tr><td><strong>Personalized Prediction</strong></td><td>{{ data_get($ascendant, 'personalised_prediction', '-') }}</td></tr>
                                                    <tr><td><strong>Verbal Location</strong></td><td>{{ data_get($ascendant, 'verbal_location', '-') }}</td></tr>
                                                    <tr><td><strong>Planet Zodiac Prediction</strong></td><td>{{ data_get($ascendant, 'planet_zodiac_prediction', '-') }}</td></tr>
                                                    <tr><td><strong>Character Positive</strong></td><td>{{ data_get($ascendant, 'character_positive_keyword', '-') }}</td></tr>
                                                    <tr><td><strong>Character Negative</strong></td><td>{{ data_get($ascendant, 'character_negative_keyword', '-') }}</td></tr>
                                                @empty
                                                    <tr><td colspan="2" class="text-center text-muted py-4">No ascendant report available.</td></tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <h2 class="kr-section-title">Planet Report</h2>
                            @forelse(data_get($KundaliReport, 'planetReport', []) as $planetName => $data)
                                @if(data_get($data, 'status') === 200)
                                    @foreach(data_get($data, 'response', []) as $planetDetails)
                                        <div class="kr-card mb-3">
                                            <div class="kr-card-h">{{ $planetName }} Report</div>
                                            <div class="kr-card-b">
                                                <div class="kr-table-wrap">
                                                    <table class="table table-bordered mb-0">
                                                        <tbody>
                                                            <tr><td><strong>Planet Location</strong></td><td>{{ data_get($planetDetails, 'planet_location', '-') }} ({{ data_get($planetDetails, 'planet_native_location', '-') }}th house)</td></tr>
                                                            <tr><td><strong>Planet Zodiac</strong></td><td>{{ data_get($planetDetails, 'planet_zodiac', '-') }}</td></tr>
                                                            <tr><td><strong>Zodiac Lord</strong></td><td>{{ data_get($planetDetails, 'zodiac_lord', '-') }}</td></tr>
                                                            <tr><td><strong>Zodiac Lord Location</strong></td><td>{{ data_get($planetDetails, 'zodiac_lord_location', '-') }} ({{ data_get($planetDetails, 'zodiac_lord_house_location', '-') }}th house)</td></tr>
                                                            <tr><td><strong>General Prediction</strong></td><td>{{ data_get($planetDetails, 'general_prediction', '-') }}</td></tr>
                                                            <tr><td><strong>Definition</strong></td><td>{{ data_get($planetDetails, 'definitions', '-') }}</td></tr>
                                                            <tr><td><strong>Gayatri Mantra</strong></td><td>{{ data_get($planetDetails, 'gayatri_mantra', '-') }}</td></tr>
                                                            <tr><td><strong>Qualities (Long)</strong></td><td>{{ data_get($planetDetails, 'qualities_long', '-') }}</td></tr>
                                                            <tr><td><strong>Qualities (Short)</strong></td><td>{{ data_get($planetDetails, 'qualities_short', '-') }}</td></tr>
                                                            <tr><td><strong>Affliction</strong></td><td>{{ data_get($planetDetails, 'affliction', '-') }}</td></tr>
                                                            <tr><td><strong>Personalized Prediction</strong></td><td>{{ data_get($planetDetails, 'personalised_prediction', '-') }}</td></tr>
                                                            <tr><td><strong>Verbal Location</strong></td><td>{{ data_get($planetDetails, 'verbal_location', '-') }}</td></tr>
                                                            <tr><td><strong>Planet Zodiac Prediction</strong></td><td>{{ data_get($planetDetails, 'planet_zodiac_prediction', '-') }}</td></tr>
                                                            <tr><td><strong>Positive Keywords</strong></td><td>{{ data_get($planetDetails, 'character_positive_keyword', '-') }}</td></tr>
                                                            <tr><td><strong>Negative Keywords</strong></td><td>{{ data_get($planetDetails, 'character_negative_keyword', '-') }}</td></tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            @empty
                                <div class="text-muted">No planet report available.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tabHeadbox = document.querySelector('.kr-tabs-wrap');
        if (!tabHeadbox) return;

        let isDown = false;
        let startX = 0;
        let scrollLeft = 0;

        tabHeadbox.addEventListener('mousedown', function (e) {
            isDown = true;
            startX = e.pageX - tabHeadbox.offsetLeft;
            scrollLeft = tabHeadbox.scrollLeft;
        });

        tabHeadbox.addEventListener('mouseleave', function () {
            isDown = false;
        });

        tabHeadbox.addEventListener('mouseup', function () {
            isDown = false;
        });

        tabHeadbox.addEventListener('mousemove', function (e) {
            if (!isDown) return;
            e.preventDefault();
            tabHeadbox.scrollLeft = scrollLeft - (e.pageX - tabHeadbox.offsetLeft - startX) * 2;
        });

        tabHeadbox.addEventListener('wheel', function (e) {
            tabHeadbox.scrollLeft += e.deltaY;
        }, { passive: true });
    });
</script>
@endsection
