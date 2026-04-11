@extends('../layout/' . $layout)

@section('subhead')
<title>Puja Package List</title>
@endsection

@section('subcontent')
<div class="loader"></div>
<h2 class="intro-y text-lg font-medium mt-10 d-inline">Puja Package List</h2>
<a class="btn btn-primary shadow-md mr-2 mt-10 d-inline addbtn" href="{{ route('add-pujapackage') }}">Add Package</a>

<div class="intro-y col-span-12 mt-4 mb-2">
    <div class="flex flex-wrap justify-end items-center gap-2">
        <form action="{{ route('package-list') }}" method="GET" class="flex items-center gap-2">
            <div class="relative w-full sm:w-80">
                <input type="text" name="searchString" value="{{ $searchString ?? '' }}" class="form-control w-full box pr-10"
                    placeholder="Search package by title, description">
                <i class="w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0" data-lucide="search"></i>
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="{{ route('package-list') }}" class="btn btn-outline-secondary">Clear</a>
        </form>
    </div>
</div>

@if ($totalRecords > 0)
    <div class="intro-y col-span-12 overflow-auto lg:overflow-visible list-table">
        <table class="table table-report mt-2" aria-label="package-list">
            <thead class="sticky-top">
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">Title</th>
                    <th class="whitespace-nowrap text-center">Persons</th>
                    <th class="whitespace-nowrap text-center">Price</th>
                    <th class="whitespace-nowrap text-center">USD Price</th>
                    <th class="whitespace-nowrap">Description</th>
                    <th class="text-center whitespace-nowrap">Status</th>
                    <th class="text-center whitespace-nowrap">Actions</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 0; @endphp
                @foreach ($packeges as $package)
                    <tr class="intro-x">
                        <td>{{ ($page - 1) * 15 + ++$no }}</td>
                        <td>
                            <div class="font-medium whitespace-nowrap">{{ $package->title ?? '--' }}</div>
                        </td>
                        <td class="text-center">{{ $package->person ?? '--' }}</td>
                        <td class="text-center">{{ $package->package_price ?? '--' }}</td>
                        <td class="text-center">{{ $package->package_price_usd ?? '--' }}</td>
                        <td>
                            @php
                                $description = is_array($package->description) ? implode(', ', $package->description) : $package->description;
                            @endphp
                            <div class="font-medium" style="cursor:pointer;" title="{{ $description }}">
                                {{ \Illuminate\Support\Str::words($description, 12, '...') }}
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="flex justify-center items-center">
                                <div class="form-check form-switch justify-center w-full sm:w-auto sm:ml-auto mt-3 sm:mt-0 mr-3">
                                    <input class="toggle-class show-code form-check-input mr-3 ml-3" type="checkbox"
                                        data-tw-toggle="modal" data-onstyle="success" data-offstyle="danger" data-toggle="toggle"
                                        data-on="Active" data-off="InActive"
                                        {{ !empty($package->package_status) ? 'checked' : '' }}
                                        onclick="editStatus({{ $package->id }}, {{ (int) !empty($package->package_status) }})"
                                        data-tw-target="#statusModal">
                                </div>
                            </div>
                        </td>
                        <td class="table-report__action w-56">
                            <div class="flex justify-center items-center">
                                <a class="flex items-center mr-3" href="{{ route('edit-pujapackage', $package->id) }}">
                                    <i data-lucide="check-square" class="w-4 h-4 mr-1"></i>Edit
                                </a>
                                <a class="flex items-center text-primary mr-3" href="{{ route('duplicate-pujapackage', $package->id) }}">
                                    <i data-lucide="copy" class="w-4 h-4 mr-1"></i>Duplicate
                                </a>
                                <a href="javascript:;" class="flex items-center deletebtn text-danger"
                                    data-tw-toggle="modal" data-tw-target="#deleteModal" onclick="delbtn({{ $package->id }})">
                                    <i data-lucide="trash-2" class="w-4 h-4 mr-1"></i>Delete
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="d-inline text-slate-500 pagecount">Showing {{ $start }} to {{ $end }} of {{ $totalRecords }} entries</div>
    <div class="d-inline addbtn intro-y col-span-12">
        <nav class="w-full sm:w-auto sm:mr-auto">
            <ul class="pagination">
                <li class="page-item {{ $page == 1 ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ route('package-list', ['page' => $page - 1, 'searchString' => $searchString ?? '']) }}">
                        <i class="w-4 h-4" data-lucide="chevron-left"></i>
                    </a>
                </li>
                @for ($i = 0; $i < $totalPages; $i++)
                    <li class="page-item {{ $page == $i + 1 ? 'active' : '' }}">
                        <a class="page-link" href="{{ route('package-list', ['page' => $i + 1, 'searchString' => $searchString ?? '']) }}">{{ $i + 1 }}</a>
                    </li>
                @endfor
                <li class="page-item {{ $page == $totalPages ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ route('package-list', ['page' => $page + 1, 'searchString' => $searchString ?? '']) }}">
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

<div id="deleteModal" class="modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body p-0">
                <div class="p-5 text-center">
                    <i data-lucide="x-circle" class="w-16 h-16 text-danger mx-auto mt-3"></i>
                    <div class="text-3xl mt-5">Are you sure?</div>
                    <div class="text-slate-500 mt-2">Do you really want to delete these records? <br>This process cannot be undone.</div>
                </div>
                <form action="{{ route('deletePujaPackage') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" id="del_id" name="del_id">
                    <div class="px-5 pb-8 text-center">
                        <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary w-24 mr-1">Cancel</button>
                        <button class="btn btn-danger w-24">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="statusModal" class="modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body p-0">
                <div class="p-5 text-center">
                    <div class="text-3xl mt-5">Are You Sure?</div>
                    <div class="text-slate-500 mt-2" id="active">You want to change package status.</div>
                </div>
                <form action="{{ route('PackageStatus') }}" method="POST">
                    @csrf
                    <input type="hidden" id="status_id" name="status_id">
                    <div class="px-5 pb-8 text-center">
                        <button class="btn btn-primary mr-3">Yes</button>
                        <a type="button" data-tw-dismiss="modal" class="btn btn-secondary btn-submit w-24" onclick="location.reload();">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $(window).on('load', function() {
        $('.loader').hide();
    });

    function delbtn(id) {
        document.getElementById('del_id').value = id;
    }

    function editStatus(id, status) {
        document.getElementById('status_id').value = id;
        document.getElementById('active').innerText = status
            ? 'You want Inactive!'
            : 'You want Active!';
    }
</script>
@endsection
