@extends('../layout/' . $layout)

@section('subhead')
    <title>Order Request</title>
@endsection

@section('subcontent')
    <div class="loader"></div>
    <h2 class="intro-y text-lg font-medium mt-10 d-inline">Order Request</h2>
    @if ($totalRecords > 0)
        <a class="btn btn-primary shadow-md mr-2 mt-10 d-inline addbtn printpdf">PDF</a>
        <a class="downloadcsv btn btn-primary shadow-md mr-2 mt-10 d-inline addbtn">CSV</a>
    @endif
    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                <form action="{{ route('orderrequest') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="w-56 relative text-slate-500" style="display:inline-block">
                        <input value="{{ $searchString }}" type="text" class="form-control w-56 box pr-10"
                            placeholder="Search..." id="searchString" name="searchString">
                        @if (!$searchString)
                            <i class="w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0" data-lucide="search"></i>
                        @else
                            <a href="{{ route('orderrequest') }}"><i class="w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0"
                                    data-lucide="x"></i></a>
                        @endif
                    </div>
                    <button class="btn btn-primary shadow-md mr-2">Search</button>
                </form>
            </div>
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
            </div>
        </div>
    </div>
    <!-- BEGIN: Data List -->
    @if ($totalRecords > 0)
        <div class="intro-y col-span-12 overflow-auto lg:overflow-visible list-table">
            <table class="table table-report -mt-2" aria-label="order-request">
                <thead class="sticky-top">
                    <tr>
                        <th class="whitespace-nowrap">#</th>
                        <th class="text-center whitespace-nowrap">User</th>
                        <th class="text-center whitespace-nowrap">ProductImage</th>
                        <th class="text-center whitespace-nowrap">Product</th>
                        <th class="text-center whitespace-nowrap">Amount</th>
                        <th class="text-center whitespace-nowrap">Order Date</th>
                        <th class="text-center whitespace-nowrap">Order Status</th>
                        <th class="text-center whitespace-nowrap">Shipping</th>
                        <th class="text-center whitespace-nowrap">Order Address</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $no = 0;
                    @endphp
                    @foreach ($orderRequest as $request)
                        <tr class="intro-x">
                            <td>{{ ($page - 1) * 15 + ++$no }}</td>

                            <td class="text-center">
                                {{ $request->userName }}
                            </td>
                            <td>
                                <div class="flex">
                                    <div class="w-10 h-10 image-fit zoom-in">
                                        <img class="rounded-full cursor-pointer" src="{{ Str::startsWith($request->productImage, ['http://','https://']) ? $request->productImage : '/' . $request->productImage }}" onerror="this.onerror=null;this.src='/build/assets/images/person.png';" alt="Customer image" onclick="openImage('{{ $request->productImage }}')" />
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                {{ $request->productName }}({{ $request->categoryName }})
                            </td>
                            <td class="text-center">
                                {{ number_format($request->payableAmount,2) }}
                            </td>

                            <td class="text-center">
                                {{ date('d-m-Y', strtotime($request->created_at)) ? date('d-m-Y h:i a', strtotime($request->created_at)) : '--' }}
                            </td>
                            <td class="text-center">
                                <span @class([
                                    'text-green' => $request->orderStatus == 'Confirmed',
                                    'text-red' => $request->orderStatus == 'Pending',
                                ])>{{ $request->orderStatus }}</span>
                            </td>
                            <td class="text-center">
                                @if ($request->shiprocket_order_id)
                                    <div class="flex justify-center items-center gap-2">
                                        @if ($request->awb_code)
                                            <button onclick="trackOrder('{{ $request->id }}')" class="btn btn-sm btn-primary py-1 px-2" title="Track Order">
                                                <i data-lucide="map-pin" class="w-4 h-4"></i>
                                            </button>
                                        @endif
                                        @if ($request->shiprocket_shipment_id)
                                            <a href="{{ route('download-shiprocket-label', ['id' => $request->id]) }}" class="btn btn-sm btn-secondary py-1 px-2" title="Download Label" target="_blank">
                                                <i data-lucide="download" class="w-4 h-4"></i>
                                            </a>
                                        @endif
                                    </div>
                                    <div class="text-xs text-slate-500 mt-1">ID: {{ $request->shiprocket_order_id }}</div>
                                @else
                                    <span class="text-slate-400 text-xs text-center d-block">Not Integrated</span>
                                @endif
                            </td>
                            <td class="text-center">
                                {{ $request->flatNo }},{{ $request->landmark }},{{ $request->city }},{{ $request->state }},{{ $request->country }}-{{ $request->pincode }}
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <!-- Fullscreen Image Viewer -->
<div class="image-overlay" id="imageOverlay">
                <img src="your-image.jpg" id="popupImage" alt="Full Screen Image">
                <span class="closebtn" id="closeBtn">&times;</span>
            </div>
            <script>
            const overlay = document.getElementById('imageOverlay');
            const closeBtn = document.getElementById('closeBtn');
            function openImage(src) {
                document.getElementById('popupImage').src = src;
                overlay.classList.add('active');
            }
            closeBtn.addEventListener('click', () => {
                overlay.classList.remove('active');
            });
            overlay.addEventListener('click', (e) => {
                if(e.target === overlay) {
                    overlay.classList.remove('active');
                }
            });
            </script>
        <div class="d-inline text-slate-500 pagecount">Showing {{ $start }} to {{ $end }} of
            {{ $totalRecords }} entries</div>
        <div class="d-inline addbtn intro-y col-span-12">
            <nav class="w-full sm:w-auto sm:mr-auto">
                <ul class="pagination" id="pagination">
                    <li class="page-item {{ $page == 1 ? 'disabled' : '' }}">
                        <a class="page-link"
                            href="{{ route('orderrequest', ['page' => $page - 1, 'searchString' => $searchString]) }}">
                            <i class="w-4 h-4" data-lucide="chevron-left"></i>
                        </a>
                    </li>
                    @for ($i = 0; $i < $totalPages; $i++)
                        <li class="page-item {{ $page == $i + 1 ? 'active' : '' }} ">
                            <a class="page-link"
                                href="{{ route('orderrequest', ['page' => $i + 1, 'searchString' => $searchString]) }}">{{ $i + 1 }}</a>
                        </li>
                    @endfor
                    <li class="page-item {{ $page == $totalPages ? 'disabled' : '' }}">
                        <a class="page-link"
                            href="{{ route('orderrequest', ['page' => $page + 1, 'searchString' => $searchString]) }}">
                            <i class="w-4 h-4" data-lucide="chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    @else
        <div class="intro-y mt-5" style="height:100%">
            <div style="display:flex;align-items:center;height:100%;">
                <div style="margin:auto">
                    <img src="{{ asset('build/assets/images/nodata.png') }}" style="height:290px" alt="noData">
                    <h3 class="text-center">No Data Available</h3>
                </div>
            </div>
        </div>
    @endif
    <!-- BEGIN: Tracking Modal -->
    <div id="tracking-modal" class="modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="font-medium text-base mr-auto">Shipment Tracking</h2>
                    <a data-tw-dismiss="modal" href="javascript:;"><i data-lucide="x" class="w-8 h-8 text-slate-400"></i></a>
                </div>
                <div class="modal-body p-5">
                    <div id="tracking-content">
                        <div class="flex justify-center items-center p-5">
                            <div class="loader-inner">Loading...</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END: Tracking Modal -->
@endsection
@section('script')
    <script type="text/javascript">
        var spinner = $('.loader');

        jQuery(function() {
            jQuery('.printpdf').click(function(e) {
                e.preventDefault();
                spinner.show();
                var searchString = $("#searchString").val();
                jQuery.ajax({
                    type: 'GET',
                    url: "{{ route('printOrder') }}",
                    data: {
                        "searchString": searchString,
                    },
                    xhrFields: {
                        responseType: 'blob'
                    },
                    success: function(data) {
                        if (jQuery.isEmptyObject(data.error)) {
                            var blob = new Blob([data]);
                            var link = document.createElement('a');
                            link.href = window.URL.createObjectURL(blob);
                            link.download = "orderRequest.pdf";
                            link.click();
                            spinner.hide();
                        } else {
                            spinner.hide();
                        }
                    }
                });
            });
            jQuery('.downloadcsv').click(function(e) {
                e.preventDefault();
                spinner.show();
                var searchString = $("#searchString").val();
                jQuery.ajax({
                    type: 'GET',
                    url: "{{ route('exportOrderRequestCSV') }}",
                    data: {
                        "searchString": searchString,
                    },
                    xhrFields: {
                        responseType: 'blob'
                    },
                    success: function(data) {
                        if (jQuery.isEmptyObject(data.error)) {
                            var blob = new Blob([data]);
                            var link = document.createElement('a');
                            link.href = window.URL.createObjectURL(blob);
                            link.download = "orderRequest.csv";
                            link.click();
                            spinner.hide();
                        } else {
                            spinner.hide();
                        }
                    }
                });
            });
        });

        function trackOrder(id) {
            const el = document.querySelector("#tracking-modal");
            const modal = tailwind.Modal.getOrCreateInstance(el);
            modal.show();
            $('#tracking-content').html('<div class="flex justify-center items-center p-5"><div class="loader-inner">Loading Tracking Info...</div></div>');

            $.ajax({
                url: "{{ url('track-shiprocket-order') }}/" + id,
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        let tracking = response.data;
                        let html = '';
                        if (tracking && tracking.tracking_data && tracking.tracking_data.shipment_track && tracking.tracking_data.shipment_track.length > 0) {
                            let track = tracking.tracking_data.shipment_track[0];
                            html = `
                                <div class="p-2">
                                    <div class="flex items-center mb-4">
                                        <div class="font-bold text-lg text-primary mr-2">AWB: ${track.awb_code}</div>
                                        <div class="badge badge-primary px-2 py-1">${track.current_status}</div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4 mb-4">
                                        <div><strong>Courier:</strong> ${track.courier_name}</div>
                                        <div><strong>Origin:</strong> ${track.pickup_date || '--'}</div>
                                        <div><strong>Destination:</strong> ${track.delivered_date || '--'}</div>
                                        <div><strong>Expected:</strong> ${track.edd || '--'}</div>
                                    </div>
                                    <div class="border-t pt-4">
                                        <h3 class="font-bold mb-2">Tracking History</h3>
                                        <div class="relative pl-6 border-l-2 border-slate-200 ml-2">
                                            ${track.activities.map(act => `
                                                <div class="mb-4 relative">
                                                    <div class="absolute -left-[1.65rem] top-1 w-3 h-3 rounded-full bg-primary"></div>
                                                    <div class="font-bold text-sm">${act.date}</div>
                                                    <div class="text-slate-600">${act.activity}</div>
                                                    <div class="text-xs text-slate-400">${act.location}</div>
                                                </div>
                                            `).join('')}
                                        </div>
                                    </div>
                                </div>
                            `;
                        } else {
                            html = '<div class="alert alert-warning">No tracking information available for this AWB yet.</div>';
                        }
                        $('#tracking-content').html(html);
                    } else {
                        $('#tracking-content').html('<div class="alert alert-danger">' + response.message + '</div>');
                    }
                },
                error: function() {
                    $('#tracking-content').html('<div class="alert alert-danger">Failed to fetch tracking details.</div>');
                }
            });
        }
    </script>
    <script>
        $(window).on('load', function() {
            $('.loader').hide();
        })
    </script>
@endsection
