@extends('../layout/' . $layout)

@section('subhead')
    <title>Announcement Bar Settings</title>
@endsection

@section('subcontent')
    <div class="intro-y flex items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">Announcement Bar Management</h2>
    </div>
    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 lg:col-span-8">
            <!-- BEGIN: Form Validation -->
            <div class="intro-y box">
                <div class="p-5">
                    <form method="POST" action="{{ route('update.donation.settings') }}">
                        @csrf
                        @foreach($settings as $setting)
                            <div class="mt-3">
                                <label for="{{ $setting->name }}" class="form-label">{{ $setting->displayName }}</label>
                                @if($setting->name == 'donation_chips')
                                    <input id="{{ $setting->name }}" type="text" name="settings[{{ $setting->name }}]" class="form-control" value="{{ $setting->value }}" placeholder="e.g. 10, 50, 100, 500">
                                    <div class="form-help text-gray-500">Comma separated values for chips.</div>
                                @elseif($setting->name == 'donation_gst_percentage')
                                    <input id="{{ $setting->name }}" type="number" step="0.01" name="settings[{{ $setting->name }}]" class="form-control" value="{{ $setting->value }}">
                                @else
                                    <input id="{{ $setting->name }}" type="text" name="settings[{{ $setting->name }}]" class="form-control" value="{{ $setting->value }}">
                                @endif
                            </div>
                        @endforeach
                        <div class="mt-5">
                            <button type="submit" class="btn btn-primary w-24">Save</button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- END: Form Layout -->
        </div>
    </div>
@endsection
