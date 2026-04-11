@extends('frontend.layout.master')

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
                            <i class="fa fa-chevron-right"></i> <a href="{{ route('front.myDonations') }}"
                                style="color:white;text-decoration:none">Donated Transactions</a>
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-sm-12">
                <div class="inpage">
                    <div class="text-left pb-md-4 pb-2 flex justify-between items-center">
                        <div>
                            <h1 class="h2 font-weight-bold colorblack" >Donated Transactions</h1>
                            <p>History of all your generous contributions.</p>
                        </div>
                        <button class="btn btn-chat px-4" style="background:var(--theme-purple-dark); color:white !important" data-toggle="modal" data-target="#donationModal">
                            Donate Again
                        </button>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover">
                            <thead class="bg-light">
                                <tr>
                                    <th>#</th>
                                    <th>Transaction ID</th>
                                    <th>Amount</th>
                                    <th>GST ({{ systemflag('donation_gst_percentage') }}%)</th>
                                    <th>Total Amount</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($donations as $donation)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><code class="text-purple-700 font-bold">{{ $donation->transaction_id }}</code></td>
                                        <td>₹{{ number_format($donation->amount, 2) }}</td>
                                        <td>₹{{ number_format($donation->gst_amount, 2) }}</td>
                                        <td class="font-bold">₹{{ number_format($donation->total_amount, 2) }}</td>
                                        <td>{{ $donation->created_at->format('d M Y, h:i A') }}</td>
                                        <td>
                                            <span class="badge badge-success px-3 py-2 rounded-pill">Success</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <div class="flex flex-col items-center">
                                                <i class="fas fa-hand-holding-heart text-5xl text-gray-200 mb-3"></i>
                                                <p class="text-gray-500">No donation transactions found.</p>
                                                <button class="btn btn-outline-primary btn-sm mt-2" data-toggle="modal" data-target="#donationModal">Donate Now</button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
