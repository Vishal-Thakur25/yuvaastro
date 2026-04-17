@extends('../layout/' . $layout)

@section('subhead')
    <title>Astrologer Coupons</title>
@endsection

@section('subcontent')
    <div class="loader"></div>
    <h2 class="intro-y text-lg font-medium mt-10 d-inline">Astrologer Coupon Codes</h2>
    
    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center">
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                <form action="{{ route('astrologerCoupons') }}" method="GET">
                    <div class="w-56 relative text-slate-500" style="display:inline-block">
                        <input value="{{ $searchString }}" type="text" class="form-control w-56 box pr-10"
                            placeholder="Search Name or Coupon..." id="searchString" name="searchString">
                        @if ($searchString)
                            <a href="{{ route('astrologerCoupons') }}"><i class="w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0"
                                    data-lucide="x"></i></a>
                        @else
                            <i class="w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0" data-lucide="search"></i>
                        @endif
                    </div>
                    <button class="btn btn-primary shadow-md mr-2">Search</button>
                </form>
            </div>
        </div>
    </div>

    @if (count($astrologers) > 0)
        <div class="intro-y col-span-12 overflow-auto lg:overflow-visible list-table">
            <table class="table table-report mt-2">
                <thead>
                    <tr>
                        <th class="whitespace-nowrap">#</th>
                        <th class="whitespace-nowrap">ASTROLOGER NAME</th>
                        <th class="text-center whitespace-nowrap">COUPON CODE</th>
                        <th class="text-center whitespace-nowrap">DISCOUNT (%)</th>
                        <th class="text-center whitespace-nowrap">STATUS</th>
                        <th class="text-center whitespace-nowrap">CREATED DATE</th>
                        <th class="text-center whitespace-nowrap">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 0; @endphp
                    @foreach ($astrologers as $astro)
                        <tr class="intro-x">
                            <td>{{ ($page - 1) * 15 + ++$no }}</td>
                            <td>
                                <div class="flex">
                                    <div class="w-10 h-10 image-fit zoom-in">
                                        <img class="rounded-full" src="{{ full_asset_path($astro->profileImage) }}" onerror="this.src='/build/assets/images/person.png';">
                                    </div>
                                    <div class="ml-4">
                                        <a href="{{ url('admin/astrologers/' . $astro->id) }}" class="font-medium whitespace-nowrap">{{ $astro->name }}</a>
                                        <div class="text-slate-500 text-xs whitespace-nowrap mt-0.5">{{ $astro->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center font-bold">
                                <span class="px-2 py-1 rounded bg-success/10 text-success">
                                    {{ $astro->coupon_code ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="text-center">
                                {{ $astro->coupon_discount_percentage ?? 0 }}%
                            </td>
                            <td class="text-center">
                                <div class="flex items-center justify-center {{ $astro->isVerified ? 'text-success' : 'text-danger' }}">
                                    <i data-lucide="{{ $astro->isVerified ? 'check-circle' : 'x-circle' }}" class="w-4 h-4 mr-2"></i>
                                    {{ $astro->isVerified ? 'Active' : 'Inactive' }}
                                </div>
                            </td>
                            <td class="text-center">
                                {{ $astro->created_at ? date('d-m-Y', strtotime($astro->created_at)) : '--' }}
                            </td>
                            <td class="text-center">
                                <div class="flex justify-center items-center">
                                    <a class="flex items-center mr-3 text-primary" href="javascript:;" data-tw-toggle="modal" data-tw-target="#manage-coupon-modal" onclick="manageCoupon({{ json_encode($astro) }})">
                                        <i data-lucide="settings" class="w-4 h-4 mr-1"></i> Manage
                                    </a>
                                    <a class="flex items-center text-secondary" href="{{ url('admin/astrologers/edit/' . $astro->id) }}">
                                        <i data-lucide="user" class="w-4 h-4 mr-1"></i> Profile
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="mt-5 intro-y col-span-12 flex flex-wrap sm:flex-row sm:flex-nowrap items-center">
             @if ($totalRecords > 0)
                <div class="text-slate-500">Showing {{ $start }} to {{ $end }} of {{ $totalRecords }} entries</div>
            @endif
            <nav class="w-full sm:w-auto sm:mr-auto mt-3 sm:mt-0">
                <ul class="pagination">
                    <li class="page-item {{ $page == 1 ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ route('astrologerCoupons', ['page' => $page - 1, 'searchString' => $searchString]) }}">
                            <i class="w-4 h-4" data-lucide="chevron-left"></i>
                        </a>
                    </li>
                    @for ($i = 1; $i <= $totalPages; $i++)
                        <li class="page-item {{ $page == $i ? 'active' : '' }}">
                            <a class="page-link" href="{{ route('astrologerCoupons', ['page' => $i, 'searchString' => $searchString]) }}">{{ $i }}</a>
                        </li>
                    @endfor
                    <li class="page-item {{ $page == $totalPages ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ route('astrologerCoupons', ['page' => $page + 1, 'searchString' => $searchString]) }}">
                            <i class="w-4 h-4" data-lucide="chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    @else
        <div class="intro-y mt-5 text-center p-20">
            <img src="{{ asset('build/assets/images/nodata.png') }}" class="w-48 mx-auto" alt="noData">
            <h3 class="text-xl mt-5">No Coupon Data Available</h3>
        </div>
    @endif

    <!-- Manage Coupon Modal -->
    <div id="manage-coupon-modal" class="modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="font-medium text-base mr-auto">Manage Coupon: <span id="modal-astro-name"></span></h2>
                </div>
                <form action="{{ route('updateCouponApi') }}" method="POST">
                    @csrf
                    <input type="hidden" name="astro_id" id="modal-astro-id">
                    <div class="modal-body grid grid-cols-12 gap-4 gap-y-3">
                        <div class="col-span-12">
                            <label for="coupon_code" class="form-label font-bold">Coupon Code</label>
                            <input type="text" name="coupon_code" id="modal-coupon-code" class="form-control" placeholder="Unique Coupon Code">
                        </div>
                        <div class="col-span-12 mt-3">
                            <label for="coupon_discount_percentage" class="form-label font-bold">Discount Percentage (%)</label>
                            <input type="number" name="coupon_discount_percentage" id="modal-discount" class="form-control" placeholder="e.g. 10">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary w-20 mr-1">Cancel</button>
                        <button type="submit" class="btn btn-primary w-20">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        jQuery(window).on('load', function() {
            jQuery('.loader').hide();
        });

        function manageCoupon(astro) {
            document.getElementById('modal-astro-name').innerText = astro.name;
            document.getElementById('modal-astro-id').value = astro.id;
            document.getElementById('modal-coupon-code').value = astro.coupon_code || '';
            document.getElementById('modal-discount').value = astro.coupon_discount_percentage || 0;
        }
    </script>
@endsection
