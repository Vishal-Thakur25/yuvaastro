@extends('../layout/' . $layout)

@section('subhead')
<title>View Group Puja</title>
@endsection

@section('subcontent')
<div class="grid grid-cols-12 gap-6 mt-5">
    <div class="intro-y col-span-12 mt-2">
        <div class="intro-y box">
            <div class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                <h2 class="font-medium text-base mr-auto">View Group Puja</h2>
            </div>
            <div class="p-5">
                <div class="grid grid-cols-12 gap-6">
                    <div class="col-span-12 sm:col-span-6">
                        <label class="form-label">Puja Name</label>
                        <input type="text" class="form-control w-full" value="{{ $groupPuja->puja_name ?? '' }}" readonly>
                    </div>
                    <div class="col-span-12 sm:col-span-6">
                        <label class="form-label">Puja Price</label>
                        <input type="text" class="form-control w-full" value="{{ $groupPuja->puja_price ?? '' }}" readonly>
                    </div>
                    <div class="col-span-12 sm:col-span-6">
                        <label class="form-label">Place</label>
                        <input type="text" class="form-control w-full" value="{{ $groupPuja->place ?? '' }}" readonly>
                    </div>
                    <div class="col-span-12 sm:col-span-6">
                        <label class="form-label">Zoom Link</label>
                        <input type="text" class="form-control w-full" value="{{ $groupPuja->zoom_link ?? 'Not added yet' }}" readonly>
                    </div>
                </div>

                <div class="grid grid-cols-12 gap-6 mt-5">
                    <div class="col-span-12 sm:col-span-6">
                        <label class="form-label">Puja Start Time</label>
                        <input type="text" class="form-control w-full" value="{{ $groupPuja->puja_start_time ? date('d-m-Y h:i a', strtotime($groupPuja->puja_start_time)) : '--' }}" readonly>
                    </div>
                    <div class="col-span-12 sm:col-span-6">
                        <label class="form-label">Status</label>
                        <input type="text" class="form-control w-full" value="{{ $groupPuja->puja_status ? 'Active' : 'Inactive' }}" readonly>
                    </div>
                </div>

                <div class="mt-5">
                    <label class="form-label">Puja Description</label>
                    <textarea class="form-control w-full" rows="5" readonly>{{ $groupPuja->puja_description ?? '' }}</textarea>
                </div>

                <div class="mt-5">
                    <label class="form-label">Puja Benefits</label>
                    <textarea class="form-control w-full" rows="4" readonly>{{ $groupPuja->puja_benefits ?? '' }}</textarea>
                </div>

                @if($groupPuja->puja_image)
                    @php
                        $imageUrl = \Illuminate\Support\Str::startsWith($groupPuja->puja_image, ['http://', 'https://']) ? $groupPuja->puja_image : asset($groupPuja->puja_image);
                    @endphp
                    <div class="mt-5">
                        <label class="form-label">Puja Image</label>
                        <div class="mt-2">
                            <img src="{{ $imageUrl }}" alt="Group Puja" style="max-width: 240px; border-radius: 12px;">
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
