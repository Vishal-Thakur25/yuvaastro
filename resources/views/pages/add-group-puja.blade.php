@extends('../layout/' . $layout)

@section('subhead')
<title>{{ isset($groupPuja) ? 'Edit' : 'Add' }} Group Puja</title>
@endsection

@section('subcontent')
<div class="grid grid-cols-12 gap-6 mt-5">
    <div class="intro-y col-span-12 mt-2">
        <div class="intro-y box">
            <div class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                <h2 class="font-medium text-base mr-auto">{{ isset($groupPuja) ? 'Edit' : 'Add' }} Group Puja</h2>
            </div>
            <div class="p-5">
                <form action="{{ isset($groupPuja) ? route('group-puja.update', $groupPuja->id) : route('group-puja.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="existing_image" value="{{ $groupPuja->puja_image ?? '' }}">
                    <div class="grid grid-cols-12 gap-6">
                        <div class="col-span-12 sm:col-span-6">
                            <label for="puja_name" class="form-label">Puja Name <span class="text-danger">*</span></label>
                            <input type="text" name="puja_name" id="puja_name" class="form-control w-full" required value="{{ old('puja_name', @$groupPuja->puja_name) }}" placeholder="Enter puja name">
                        </div>
                        <div class="col-span-12 sm:col-span-6">
                            <label for="puja_price" class="form-label">Puja Price <span class="text-danger">*</span></label>
                            <input type="number" min="0" step="0.01" name="puja_price" id="puja_price" class="form-control w-full" required value="{{ old('puja_price', @$groupPuja->puja_price) }}" placeholder="Enter puja price">
                        </div>
                    </div>

                    <div class="grid grid-cols-12 gap-6 mt-5">
                        <div class="col-span-12 sm:col-span-6">
                            <label for="place" class="form-label">Place <span class="text-danger">*</span></label>
                            <input type="text" name="place" id="place" class="form-control w-full" required value="{{ old('place', @$groupPuja->place) }}" placeholder="Enter place">
                        </div>
                        <div class="col-span-12 sm:col-span-6">
                            <label for="zoom_link" class="form-label">Zoom Link</label>
                            <input type="url" name="zoom_link" id="zoom_link" class="form-control w-full" value="{{ old('zoom_link', @$groupPuja->zoom_link) }}" placeholder="Enter Zoom meeting link later">
                            <small class="text-slate-500">Optional. You can add or update this before the puja starts.</small>
                        </div>
                    </div>

                    <div class="grid grid-cols-12 gap-6 mt-5">
                        <div class="col-span-12 sm:col-span-6">
                            <label for="puja_start_time" class="form-label">Puja Start Time</label>
                            <input type="datetime-local" name="puja_start_time" id="puja_start_time" class="form-control w-full" value="{{ old('puja_start_time', isset($groupPuja->puja_start_time) ? date('Y-m-d\TH:i', strtotime($groupPuja->puja_start_time)) : '') }}">
                        </div>
                        <div class="col-span-12 sm:col-span-6">
                            <label for="puja_image" class="form-label">Puja Image {{ isset($groupPuja) ? '' : '*' }}</label>
                            <input type="file" name="puja_image" id="puja_image" class="form-control w-full" accept="image/*" {{ isset($groupPuja) ? '' : 'required' }}>
                        </div>
                    </div>

                    <div class="mt-5">
                        <label for="puja_description" class="form-label">Puja Description <span class="text-danger">*</span></label>
                        <textarea name="puja_description" id="puja_description" class="form-control w-full" rows="10" style="min-height: 200px;" required placeholder="Enter puja description">{{ old('puja_description', @$groupPuja->puja_description) }}</textarea>
                    </div>

                    <div class="mt-5">
                        <label for="puja_benefits" class="form-label">Puja Benefits</label>
                        <textarea name="puja_benefits" id="puja_benefits" class="form-control w-full" rows="8" style="min-height: 150px;" placeholder="Enter puja benefits">{{ old('puja_benefits', @$groupPuja->puja_benefits) }}</textarea>
                    </div>

                    <div class="mt-5">
                        <label for="extra_images" class="form-label">Extra Images (Max 3)</label>
                        <input type="file" name="extra_images[]" id="extra_images" class="form-control w-full" accept="image/*" multiple>
                        <small class="text-slate-500">Optional. You can upload up to 3 additional gallery images.</small>
                    </div>

                    @if(isset($groupPuja) && !empty($groupPuja->extra_images))
                        <div class="mt-5">
                            <label class="form-label">Current Extra Images</label>
                            <div class="flex flex-wrap gap-4 mt-2">
                                @foreach($groupPuja->extra_images as $extraImg)
                                    @php
                                        $extraUrl = \Illuminate\Support\Str::startsWith($extraImg, ['http://', 'https://']) ? $extraImg : asset($extraImg);
                                    @endphp
                                    <div class="relative">
                                        <img src="{{ $extraUrl }}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;" class="border border-slate-200">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(isset($groupPuja) && $groupPuja->puja_image)
                        <div class="mt-5">
                            <label class="form-label">Current Image</label>
                            <div class="mt-2">
                                @php
                                    $currentImage = $groupPuja->puja_image;
                                    $currentImageUrl = \Illuminate\Support\Str::startsWith($currentImage, ['http://', 'https://']) ? $currentImage : asset($currentImage);
                                @endphp
                                <img src="{{ $currentImageUrl }}" alt="Group Puja" style="max-width: 220px; border-radius: 12px;">
                            </div>
                        </div>
                    @endif

                    <!-- Puja Chadhava Section -->
                    <div class="border border-gray-300 p-4 rounded mt-5">
                        <h3 class="text-lg font-medium">Puja Chadhava (Offerings)</h3>
                        <button type="button" id="add-chadhava" class="btn btn-outline-primary mt-3">+ Add Chadhava</button>

                        <div id="puja-chadhavas" class="grid grid-cols-12 gap-6 mt-3">
                            @if(isset($groupPuja) && count($groupPuja->chadhavas) > 0)
                                @foreach ($groupPuja->chadhavas as $index => $chadhava)
                                    <div class="col-span-12 sm:col-span-6 relative border border-gray-300 p-4 rounded mt-3">
                                        <h3 class="font-bold mb-2"> Chadhava {{ $index + 1 }} </h3>
                                        <input type="hidden" name="chadhava_id[]" value="{{ $chadhava->id }}">
                                        
                                        <label class="form-label">Name</label>
                                        <input type="text" name="chadhava_name[]"
                                            class="form-control w-full mb-2 border border-gray-300 p-2 rounded"
                                            value="{{ $chadhava->chadhava_name }}" placeholder="Enter chadhava name" required>

                                        <label class="form-label">Price</label>
                                        <input type="number" step="0.01" name="chadhava_price[]"
                                            class="form-control w-full mb-2 border border-gray-300 p-2 rounded"
                                            value="{{ $chadhava->chadhava_price }}" placeholder="Enter price" required>

                                        <label class="form-label">Current Image</label>
                                        @if($chadhava->chadhava_image)
                                            <img src="{{ asset($chadhava->chadhava_image) }}" class="w-20 h-20 mb-2 rounded">
                                        @endif
                                        <input type="file" name="chadhava_image[]" class="form-control w-full border border-gray-300 p-2 rounded">

                                        <button type="button"
                                            class="absolute top-0 right-0 bg-red-500 text-danger border border-gray-800 rounded-full w-5 h-5 flex items-center justify-center cursor-pointer text-sm badge-button shadow-md remove-chadhava">×</button>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>

                    <div class="mt-5">
                        <button type="submit" class="btn btn-primary">{{ isset($groupPuja) ? 'Update' : 'Submit' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                toastr.error("{{ $error }}");
            @endforeach
        @endif

        // Chadhava dynamics
        let chadhavaCount = {{ isset($groupPuja) ? count($groupPuja->chadhavas) : 0 }};
        document.getElementById('add-chadhava').addEventListener('click', function () {
            const container = document.getElementById('puja-chadhavas');
            chadhavaCount++;

            const newChadhava = document.createElement('div');
            newChadhava.classList.add('col-span-12', 'sm:col-span-6', 'relative', 'border', 'border-gray-300', 'p-4', 'rounded', 'mt-3');

            newChadhava.innerHTML = `
                <h3 class="font-bold mb-2"> Chadhava ${chadhavaCount} </h3>
                <input type="hidden" name="chadhava_id[]" value="">
                
                <label class="form-label">Name</label>
                <input type="text" name="chadhava_name[]"
                    class="form-control w-full mb-2 border border-gray-300 p-2 rounded"
                    placeholder="Enter chadhava name" required>

                <label class="form-label">Price</label>
                <input type="number" step="0.01" name="chadhava_price[]"
                    class="form-control w-full mb-2 border border-gray-300 p-2 rounded"
                    placeholder="Enter price" required>

                <label class="form-label">Image</label>
                <input type="file" name="chadhava_image[]" class="form-control w-full border border-gray-300 p-2 rounded">

                <button type="button"
                    class="absolute top-0 right-0 bg-red-500 text-danger border border-gray-800 rounded-full w-5 h-5 flex items-center justify-center cursor-pointer text-sm badge-button shadow-md remove-chadhava">×</button>
            `;

            container.appendChild(newChadhava);
        });

        $(document).on('click', '.remove-chadhava', function() {
            $(this).closest('.relative').remove();
        });
</script>
@endsection
