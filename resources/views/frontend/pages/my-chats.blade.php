@extends('frontend.layout.master')
<style>
    .table-container {
        max-height: 400px;
        /* Adjust the maximum height as needed */
        overflow-y: auto;
    }
</style>
@section('content')
    <div class="pt-1 pb-1 bg-red d-none d-md-block astroway-breadcrumb">
        <div class="container">
            <div class="row afterLoginDisplay">
                <div class="col-md-12 d-flex align-items-center">
                    <span style="text-transform: capitalize; ">
                        <span class="text-white breadcrumbs">
                            <a href="{{ route('front.home') }}" style="color:white;text-decoration:none">
                                <i class="fa fa-home font-18"></i>
                            </a>
                            <i class="fa fa-chevron-right"></i> <a href="{{ route('front.getMyChat') }}"
                                style="color:white;text-decoration:none">My Chats</a>
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>





    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="inpage">
                    <div class="text-left pb-md-4 pb-2">
                        <h1 class="h2 font-weight-bold colorblack">My Chats</h1>
                        <p>Check your complete chat history here.</p>
                    </div>





                    <div class="table-responsive" id="walletTransactionTable">
                        <div class="row pt-1 pb-3" id="historydate">
                            <div class="col-md-12">
                                <h3 class="font16 font-weight-bold py-4">Chat History</h3>

                            </div>
                        </div>
                        <div class="table-container">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Transaction Details</th>
                                        <th>Deduction</th>
                                        <th class="text-center">View</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @if (!empty($getUserById['recordList'][0]['chatRequest']['chatHistory']))
                                        @foreach ($getUserById['recordList'][0]['chatRequest']['chatHistory'] as $chatdata)
                                            @if (!empty($chatdata))
                                                <tr>
                                                    <td>
                                                        <div class="colorblack font-weight-bold">
                                                            Chat with
                                                            {{ $chatdata['astrologerName'] }} for
                                                            {{ $chatdata['totalMin'] }} minutes
                                                        </div>
                                                        <div class="font-12 text-muted">
                                                            {{ date('d M Y, h:i A', strtotime($chatdata['created_at'])) }}
                                                        </div>
                                                    </td>
                                                    <td class="vertical-middle">
                                                        <div class="colorblack font-weight-bold">
                                                            @if ($walletType == 'coin')
                                                                <img src="{{ asset($coinIcon) }}" alt="Wallet Icon"
                                                                    width="15">
                                                            @else
                                                                {{ $currency['value'] }}
                                                            @endif
                                                            {{ number_format($chatdata['deduction'], 2) }}
                                                        </div>
                                                    </td>
                                                    <td class="vertical-middle">
                                                        <a href="{{ route('front.getChatHistory', ['astrologerId' => $chatdata['astrologerId']]) }}"
                                                            class="btn btn-chat">View</a>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="3" class="text-center py-4">
                                                <div class="text-muted">No chats found</div>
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
