@extends('../layout/' . $layout)

@section('subhead')
    <title>All Transactions | Admin</title>
@endsection

@section('subcontent')
<div class="loader"></div>
<h2 class="intro-y text-lg font-medium mt-10">All Transactions</h2>

<div class="grid grid-cols-12 gap-6 mt-5">
    <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
        <!-- Download Buttons -->
        <div class="flex flex-wrap items-center">
            <form action="{{ route('exportTransactionsCSV') }}" method="GET" class="mr-2 mb-2">
                @foreach(request()->all() as $key => $val)
                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                @endforeach
                <button type="submit" class="btn btn-primary shadow-md">
                    <i data-lucide="file-text" class="w-4 h-4 mr-2"></i> Export CSV
                </button>
            </form>

            <form action="{{ route('exportTransactionsPDF') }}" method="GET" class="mr-2 mb-2">
                @foreach(request()->all() as $key => $val)
                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                @endforeach
                <button type="submit" class="btn btn-danger shadow-md text-white">
                    <i data-lucide="file" class="w-4 h-4 mr-2"></i> Export PDF
                </button>
            </form>
        </div>

        <!-- Search & Filters -->
        <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0 flex flex-wrap items-center gap-2">
            <form action="{{ route('all-transactions') }}" method="GET" class="flex flex-wrap items-center gap-2">
                <div class="w-56 relative text-slate-500">
                    <input value="{{ request('searchString') }}" type="text" class="form-control w-56 box pr-10"
                           placeholder="Search name or contact..." name="searchString">
                    <i class="w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0" data-lucide="search"></i>
                </div>

                <select name="transactionType" class="form-control w-48 box">
                    <option value="">All Types</option>
                    <option value="User Deposit" {{ request('transactionType') == 'User Deposit' ? 'selected' : '' }}>User Deposit</option>
                    <option value="Puja Booking" {{ request('transactionType') == 'Puja Booking' ? 'selected' : '' }}>Puja Booking</option>
                    <option value="Group Puja Booking" {{ request('transactionType') == 'Group Puja Booking' ? 'selected' : '' }}>Group Puja Booking</option>
                    <option value="Product Purchase" {{ request('transactionType') == 'Product Purchase' ? 'selected' : '' }}>Product Purchase</option>
                    <option value="Astrologer Withdrawal" {{ request('transactionType') == 'Astrologer Withdrawal' ? 'selected' : '' }}>Astrologer Withdrawal</option>
                </select>

                <div class="flex items-center gap-2">
                    <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control w-40 box">
                    <span>to</span>
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control w-40 box">
                </div>

                <button type="submit" class="btn btn-primary shadow-md">Filter</button>
                <a href="{{ route('all-transactions') }}" class="btn btn-secondary shadow-md">
                    <i data-lucide="rotate-ccw" class="w-4 h-4 mr-1"></i> Clear
                </a>
            </form>
        </div>
    </div>

    <!-- BEGIN: Data List -->
    <div class="intro-y col-span-12 overflow-auto lg:overflow-visible mt-5">
        @if($transactions->count() > 0)
        <table class="table table-report mt-2">
            <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">DATE</th>
                    <th class="whitespace-nowrap">TYPE</th>
                    <th class="whitespace-nowrap">PARTY NAME</th>
                    <th class="whitespace-nowrap">CONTACT</th>
                    <th class="whitespace-nowrap">AMOUNT</th>
                    <th class="whitespace-nowrap text-center">STATUS</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transactions as $index => $transaction)
                    <tr class="intro-x">
                        <td class="w-10">{{ $start + $index }}</td>
                        <td>
                            <div class="font-medium whitespace-nowrap">{{ date('d-m-Y', strtotime($transaction->created_at)) }}</div>
                            <div class="text-slate-500 text-xs whitespace-nowrap mt-0.5">{{ date('h:i A', strtotime($transaction->created_at)) }}</div>
                        </td>
                        <td>
                            <span class="px-2 py-1 rounded-full text-xs font-medium 
                                @if($transaction->type == 'User Deposit') bg-success/20 text-success 
                                @elseif($transaction->type == 'Astrologer Withdrawal') bg-danger/20 text-danger
                                @elseif($transaction->type == 'Group Puja Booking') bg-warning/20 text-warning
                                @else bg-primary/20 text-primary @endif">
                                {{ $transaction->type }}
                            </span>
                        </td>
                        <td>
                            <div class="font-medium whitespace-nowrap">{{ $transaction->party_name }}</div>
                        </td>
                        <td>
                            <div class="text-slate-500">{{ $transaction->contact }}</div>
                        </td>
                        <td>
                            <div class="font-medium">
                                @if($transaction->type == 'User Deposit') 
                                    <span class="text-success">+ {{ $currencySymbol }}{{ number_format($transaction->amount, 2) }}</span>
                                @else 
                                    <span class="text-danger">- {{ $currencySymbol }}{{ number_format($transaction->amount, 2) }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="font-bold @if($transaction->status == 'Released' || $transaction->status == 'Success') text-success @elseif($transaction->status == 'Pending') text-warning @else text-danger @endif">
                                {{ strtoupper($transaction->status) }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="text-center p-10 bg-white rounded-lg shadow-sm">
            <img src="{{ asset('build/assets/images/nodata.png') }}" class="w-48 mx-auto" alt="No Data">
            <h3 class="text-lg font-medium mt-5">No transactions found</h3>
        </div>
        @endif
    </div>

    <!-- BEGIN: Pagination -->
    @if($totalPages > 1)
    <div class="intro-y col-span-12 flex flex-wrap sm:flex-row sm:flex-nowrap items-center mt-5">
        <nav class="w-full sm:w-auto sm:mr-auto">
            <ul class="pagination">
                <li class="page-item {{ $page == 1 ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ route('all-transactions', array_merge(request()->all(), ['page' => $page - 1])) }}">
                        <i class="w-4 h-4" data-lucide="chevron-left"></i>
                    </a>
                </li>
                @for ($i = 1; $i <= $totalPages; $i++)
                    <li class="page-item {{ $page == $i ? 'active' : '' }}">
                        <a class="page-link" href="{{ route('all-transactions', array_merge(request()->all(), ['page' => $i])) }}">{{ $i }}</a>
                    </li>
                @endfor
                <li class="page-item {{ $page == $totalPages ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ route('all-transactions', array_merge(request()->all(), ['page' => $page + 1])) }}">
                        <i class="w-4 h-4" data-lucide="chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
        <div class="text-slate-500 ml-auto">Showing {{ $start }} to {{ $end }} of {{ $totalRecords }} entries</div>
    </div>
    @endif
</div>
@endsection

@section('script')
<script>
    $(window).on('load', function() {
        $('.loader').hide();
    });
</script>
@endsection
