@extends('../layout/' . $layout)

@section('subhead')
    <title>Donation Transactions</title>
@endsection

@section('subcontent')
    <div class="intro-y flex items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">Donation Transactions</h2>
    </div>
    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 overflow-auto lg:overflow-visible">
            <table class="table table-report -mt-2">
                <thead>
                    <tr>
                        <th class="whitespace-nowrap">USER</th>
                        <th class="whitespace-nowrap">AMOUNT</th>
                        <th class="whitespace-nowrap">GST</th>
                        <th class="whitespace-nowrap">TOTAL</th>
                        <th class="whitespace-nowrap">TRANSACTION ID</th>
                        <th class="whitespace-nowrap">STATUS</th>
                        <th class="whitespace-nowrap text-center">DATE</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($donations as $donation)
                        <tr class="intro-x">
                            <td>
                                <a href="" class="font-medium whitespace-nowrap">{{ $donation->user->name ?? 'N/A' }}</a>
                                <div class="text-slate-500 text-xs whitespace-nowrap mt-0.5">{{ $donation->user->contactNo ?? '' }}</div>
                            </td>
                            <td>₹{{ number_format($donation->amount, 2) }}</td>
                            <td>₹{{ number_format($donation->gst_amount, 2) }} ({{ $donation->gst_percentage }}%)</td>
                            <td>₹{{ number_format($donation->total_amount, 2) }}</td>
                            <td>{{ $donation->transaction_id ?? '-' }}</td>
                            <td>
                                @if($donation->status == 'success')
                                    <span class="text-success">Success</span>
                                @elseif($donation->status == 'pending')
                                    <span class="text-warning">Pending</span>
                                @else
                                    <span class="text-danger">Failed</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $donation->created_at->format('d M Y, h:i A') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-row sm:flex-nowrap items-center">
            {{ $donations->links() }}
        </div>
    </div>
@endsection
