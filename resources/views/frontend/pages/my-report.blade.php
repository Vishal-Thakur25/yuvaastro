@extends('frontend.layout.master')
<style>
    /* ── My Reports Redesign ── */
    :root {
        --theme-purple: #6f42c1;
        --theme-purple-dark: #5a32a3;
        --theme-purple-light: #f3f0ff;
        --text-dark: #2c3e50;
        --text-muted: #6c757d;
        --border-color: #eaeaea;
    }

    /* Breadcrumbs */
    .ib-km-breadcrumb { background: var(--theme-purple-dark); padding: 12px 0; }
    .ib-km-breadcrumb .breadcrumbtext, .ib-km-breadcrumb .fa-home, .ib-km-breadcrumb a { color: rgba(255,255,255,0.8); text-decoration: none; font-size: 13px; }
    .ib-km-breadcrumb a:hover { color: #fff; }

    /* Page Area */
    .ib-page-container { padding: 40px 0; }
    .ib-heading-box { text-align: left; margin-bottom: 25px; }
    .ib-heading-box h1 { font-weight: 800; color: var(--text-dark); font-size: 28px; margin-bottom: 5px; }
    .ib-heading-box p { color: var(--text-muted); font-size: 15px; margin: 0; }

    /* Report Card / Table Wrapper */
    .ib-table-wrapper { background: #fff; border-radius: 16px; padding: 25px; box-shadow: 0 4px 25px rgba(0,0,0,0.04); border: 1px solid var(--border-color); }
    .ib-table-title { font-size: 20px; font-weight: 800; color: var(--theme-purple-dark); margin-bottom: 20px; border-bottom: 2px dashed var(--border-color); padding-bottom: 15px; }

    /* The Table */
    .ib-report-table { width: 100%; border-collapse: separate; border-spacing: 0 12px; }
    .ib-report-table th { background: var(--theme-purple-light); color: var(--theme-purple-dark); font-weight: 700; font-size: 13px; padding: 12px 20px; text-transform: uppercase; letter-spacing: 0.5px; border: none; }
    .ib-report-table th:first-child { border-radius: 10px 0 0 10px; }
    .ib-report-table th:last-child { border-radius: 0 10px 10px 0; }
    
    .ib-report-table td { padding: 18px 20px; background: #fff; border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color); vertical-align: middle; transition: all 0.3s; }
    .ib-report-table td:first-child { border-left: 1px solid var(--border-color); border-radius: 10px 0 0 10px; }
    .ib-report-table td:last-child { border-right: 1px solid var(--border-color); border-radius: 0 10px 10px 0; }
    
    .ib-report-table tr { box-shadow: 0 2px 10px rgba(0,0,0,0); transition: all 0.3s; }
    .ib-report-table tr:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.05); transform: translateY(-2px); }
    .ib-report-table tr:hover td { background: var(--theme-purple-light); border-color: transparent; }

    /* Table Contents */
    .ib-report-name { font-size: 16px; font-weight: 700; color: var(--text-dark); margin-bottom: 5px; display: flex; align-items: center; gap: 8px; }
    .ib-report-name i { color: var(--theme-purple); font-size: 14px; }
    .ib-report-meta { font-size: 13px; color: var(--text-muted); display: flex; align-items: center; gap: 15px; margin-top: 5px; }
    .ib-status-badge { display: inline-block; padding: 4px 12px; background: rgba(40, 167, 69, 0.1); color: #28a745; border-radius: 50px; font-size: 11px; font-weight: 700; text-transform: uppercase; margin-top: 5px; }
    
    .ib-rate-deduct { color: #dc3545; font-weight: 700; font-size: 16px; display: flex; align-items: center; gap: 5px; }
    
    .ib-btn-view { background: var(--theme-purple); color: #fff !important; padding: 8px 20px; border-radius: 50px; font-size: 13px; font-weight: 600; text-decoration: none; transition: all 0.3s; display: inline-flex; align-items: center; justify-content: center; gap: 6px; border: none; }
    .ib-btn-view:hover { background: var(--theme-purple-dark); transform: translateY(-2px); box-shadow: 0 4px 12px rgba(111,66,193,0.3); text-decoration: none; }

    .ib-empty-state { text-align: center; padding: 40px 0; color: var(--text-muted); }
</style>
@section('content')
    <div class="ib-km-breadcrumb d-none d-md-block">
        <div class="container">
            <div class="row afterLoginDisplay">
                <div class="col-md-12 d-flex align-items-center">
                    <span style="text-transform: capitalize;">
                        <span class="breadcrumbs">
                            <a href="{{ route('front.home') }}"><i class="fa fa-home"></i> Home</a>
                            <i class="fa fa-chevron-right text-white opacity-50 mx-2" style="font-size: 10px;"></i>
                            <a href="{{ route('front.getMyWallet') }}">My Reports</a>
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="ib-page-container">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="ib-heading-box">
                        <h1>My Reports</h1>
                        <p>Check your complete report history here.</p>
                    </div>
                    
                    <div class="ib-table-wrapper">
                        <h3 class="ib-table-title"><i class="fa-solid fa-file-contract"></i> Report History</h3>
                        
                        <div class="table-responsive">
                            <table class="ib-report-table">
                                <thead>
                                    <tr>
                                        <th>Transaction Details</th>
                                        <th>Deduction</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $hasData = false; @endphp
                                    @if(isset($getUserById['recordList'][0]['reportRequest']['reportHistory']) && is_array($getUserById['recordList'][0]['reportRequest']['reportHistory']))
                                        @foreach ($getUserById['recordList'][0]['reportRequest']['reportHistory'] as $reportdata)
                                            @if (!empty($reportdata))
                                                @php $hasData = true; @endphp
                                                <tr>
                                                    <td>
                                                        <div class="ib-report-name">
                                                            <i class="fa-solid fa-file-invoice"></i> Asked For Report to {{ $reportdata['astrologerName'] }}
                                                        </div>
                                                        <div class="ib-report-meta">
                                                            <span><i class="fa-regular fa-clock"></i> {{ date('d-m-Y h:i A', strtotime($reportdata['created_at'])) }}</span>
                                                        </div>
                                                        <div class="ib-status-badge">Completed</div>
                                                    </td>

                                                    <td>
                                                        <div class="ib-rate-deduct">
                                                            (-) 
                                                            @if(isset($currency) && $currency['value'] == 'Coin')
                                                                <img src="{{ asset($coinIcon ?? '') }}" alt="Coin Icon" width="16">
                                                            @elseif(isset($currency) && $currency['value'] == 'Wallet')
                                                                <img src="{{ asset($walletIcon ?? '') }}" alt="Wallet Icon" width="16">
                                                            @else
                                                                <span></span>
                                                            @endif 
                                                            {{ number_format($reportdata['reportRate'], 2) }}
                                                        </div>
                                                    </td>

                                                    <td class="text-center">
                                                        @if(!empty($reportdata['reportFile']))
                                                        <a href="/{{$reportdata['reportFile']}}" target="_blank" class="ib-btn-view">
                                                            <i class="fa-solid fa-eye"></i> View
                                                        </a>
                                                        @else
                                                        <span class="text-muted" style="font-size:12px;">N/A</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    @endif
                                    
                                    @if(!$hasData)
                                    <tr>
                                        <td colspan="3" class="ib-empty-state">
                                            No report records found in your history.
                                        </td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
@endsection