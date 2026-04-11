@extends('frontend.astrologers.layout.master')
@section('content')

@php
    // Redundant logic removed as it's already handled in the header
@endphp



<meta name="csrf-token" content="{{ csrf_token() }}">



<div class="container mt-5 mb-5">
    <div class="ib-schedule-heading">
        <h1>📅 My Live Schedules</h1>
        <p>Manage your scheduled live sessions from here.</p>
    </div>

    @php
        $astrologerId = astroauthcheck()['astrologerId'];
        $astrologerLive = DB::table('liveastro')
            ->where('astrologerId', $astrologerId)
            ->first();
    @endphp

    @if($schedules->isEmpty())
        <div class="ib-empty-schedule">
            <i class="fa-solid fa-calendar-xmark"></i>
            <strong>No schedules found.</strong>
            <p class="mt-2 mb-0">Your upcoming live schedules will appear here once created.</p>
        </div>
    @else
        <div class="row g-4">
            @foreach($schedules as $schedule)
                @php
                    $scheduleDateTime = \Carbon\Carbon::parse($schedule->schedule_live_date . ' ' . $schedule->schedule_live_time);
                    $now = \Carbon\Carbon::now();

                    // ✅ Go Live 10 minutes before, Expire 10 minutes after
                    $startBefore10Min = $scheduleDateTime->copy()->subMinutes(50);
                    $expireAfter10Min = $scheduleDateTime->copy()->addMinutes(50);
                    $canGoLive = $now->between($startBefore10Min, $expireAfter10Min);

                    if ($canGoLive) {
                        $statusText = "Active"; $statusClass = "bg-success";
                    } elseif ($now->lessThan($startBefore10Min)) {
                        $statusText = "Coming Soon"; $statusClass = "bg-warning";
                    } else {
                        $statusText = "Expired"; $statusClass = "bg-danger";
                    }
                @endphp

                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 schedule-card">
                        <div class="schedule-card-header">
                            <span class="text-white fw-bold">{{ $statusText }}</span>
                            <i class="fa-solid fa-video sc-icon"></i>
                        </div>
                        <div class="schedule-card-body">
                            <div class="sc-date-row">
                                <div>
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ \Carbon\Carbon::parse($schedule->schedule_live_date)->format('d M, Y') }}
                                </div>
                                <div>
                                    <i class="fa-regular fa-clock"></i>
                                    {{ \Carbon\Carbon::parse($schedule->schedule_live_time)->format('h:i A') }}
                                </div>
                            </div>
                            <div class="sc-actions">
                                <button class="btn btn-outline-primary btn-sm px-3 editScheduleBtn"
                                    data-id="{{ $schedule->id }}"
                                    data-date="{{ $schedule->schedule_live_date }}"
                                    data-time="{{ $schedule->schedule_live_time }}"
                                    data-status="{{ $statusText }}"
                                    style="border-radius:50px;">
                                    <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                </button>
                                <button class="btn btn-outline-danger btn-sm px-3 deleteScheduleBtn"
                                    data-id="{{ $schedule->id }}"
                                    data-status="{{ $statusText }}"
                                    style="border-radius:50px;">
                                    <i class="fa-solid fa-trash me-1"></i> Delete
                                </button>
                                @if ($canGoLive)
                                    @if (empty($astrologerLive) || $astrologerLive->isActive == 0)
                                        <a href="javascript:void(0);"
                                            class="btn btn-success btn-sm px-3 goLiveScheduleBtn"
                                            data-schedule-id="{{ $schedule->id }}"
                                            data-channel="{{ $schedule->id . '_live_channel' }}"
                                            style="border-radius:50px;">
                                            <i class="fa-solid fa-circle-play"></i> Go Live
                                        </a>
                                    @else
                                        <button class="btn btn-secondary btn-sm" style="border-radius:50px;" disabled>Already Live</button>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{--  Edit Modal --}}
<div class="modal fade" id="editScheduleModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header modal-header-purple">
        <h5 class="modal-title"><i class="fa-solid fa-calendar-pen me-2"></i>Edit Schedule</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-4">
        <form id="editscheduleForm">
          @csrf
          <input type="hidden" name="id" id="editId">
          <div class="mb-3">
            <label class="form-label">Select Date</label>
            <input type="date" class="form-control" name="schedule_live_date" id="editDate" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Select Time</label>
            <input type="time" class="form-control" name="schedule_live_time" id="editTime" required>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary w-100">Update Schedule</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<style>
:root {
    --theme-purple: #6f42c1;
    --theme-purple-dark:#2a1c40;
    --theme-purple-light: #f3f0ff;
    --text-dark: #2c3e50;
    --text-muted: #6c757d;
    --border-color: #eaeaea;
}
.ib-schedule-heading { text-align: center; margin-bottom: 30px; }
.ib-schedule-heading h1 { font-weight: 800; color: var(--text-dark); font-size: 28px; }
.ib-schedule-heading p { color: var(--text-muted); font-size: 15px; }
/* Schedule Cards */
.schedule-card {
    border-radius: 18px;
    background: #fff;
    border: 1px solid var(--border-color);
    box-shadow: 0 4px 18px rgba(111,66,193,0.07);
    transition: transform .25s ease-in-out, box-shadow .25s;
    overflow: hidden;
}
.schedule-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(111,66,193,0.16);
    border-color: var(--theme-purple);
}
.schedule-card-header {
    background: linear-gradient(135deg, var(--theme-purple), var(--theme-purple-dark));
    padding: 14px 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.schedule-card-header .sc-icon { color: rgba(255,255,255,0.8); font-size: 20px; }
.schedule-card-body { padding: 18px; }
.sc-date-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; color: var(--text-dark); font-weight: 600; font-size: 14px; }
.sc-date-row i { color: var(--theme-purple); margin-right: 6px; }
.sc-actions { display: flex; gap: 8px; flex-wrap: wrap; justify-content: flex-end; }
/* Empty alert */
.ib-empty-schedule { background: var(--theme-purple-light); border: 1px solid var(--theme-purple); border-radius: 16px; padding: 40px; text-align: center; color: var(--theme-purple-dark); }
.ib-empty-schedule i { font-size: 40px; margin-bottom: 12px; display: block; }
/* Modal */
.modal-header-purple { background: linear-gradient(135deg, var(--theme-purple), var(--theme-purple-dark)); color: #fff; border-radius: 12px 12px 0 0; }
.modal-header-purple .btn-close { filter: invert(1); }
.modal-content { border-radius: 12px; border: none; }
</style>

{{-- ✅ SweetAlert2 JS --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    let editId = null;

    // --- Open Edit Modal ---
    $('.editScheduleBtn').click(function() {
        const status = $(this).data('status');
        if (status === 'Expired') {
            Swal.fire('Expired', '❌ This schedule has expired. You cannot edit it.', 'warning');
            return;
        }
        editId = $(this).data('id');
        $('#editId').val(editId);
        $('#editDate').val($(this).data('date'));
        $('#editTime').val($(this).data('time'));
        $('#editScheduleModal').modal('show');
    });

    // --- Update Schedule ---
    $('#editscheduleForm').submit(function(e) {
        e.preventDefault();

        $.post("{{ url('/schedule/update') }}/" + editId, $(this).serialize())
            .done(function(res) {
                Swal.fire({
                    icon: 'success',
                    title: 'Schedule Updated',
                    text: 'Schedule updated successfully!',
                    timer: 1500,
                    showConfirmButton: false
                });
                setTimeout(() => location.reload(), 1500);
            })
            .fail(function() {
                Swal.fire('Error', '❌ Server error while updating schedule.', 'error');
            });
    });

    // --- Delete Schedule ---
    $('.deleteScheduleBtn').click(function() {
        const id = $(this).data('id');
        const status = $(this).data('status');

        if (status === 'Expired') {
            Swal.fire('Expired', '❌ This schedule has expired. You cannot delete it.', 'warning');
            return;
        }

        Swal.fire({
            title: 'Are you sure?',
            text: 'Do you really want to delete this schedule?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post("{{ url('/schedule/delete') }}/" + id)
                    .done(function(res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Schedule Deleted',
                            text: 'Schedule deleted successfully!',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        setTimeout(() => location.reload(), 1500);
                    })
                    .fail(function() {
                        Swal.fire('Error', '❌ Server error while deleting schedule.', 'error');
                    });
            }
        });
    });
});
</script>


{{-- Go live JavaScript --}}
<script>
$(document).ready(function() {
    $('.goLiveScheduleBtn').click(function(e) {
        e.preventDefault();

        let target = $(e.currentTarget);
        let scheduleId = target.data('schedule-id');
        let channelName = target.data('channel');
        let astrologerId = "{{ $astrologerId ?? '' }}";

        console.log("Starting live session with:", {
            scheduleId: scheduleId,
            channelName: channelName,
            astrologerId: astrologerId
        });

        if (!channelName) {
            toastr.error("Error: Channel name is missing from the button!");
            return;
        }

        Swal.fire({
            title: 'Do you want to start your scheduled live?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Go Live',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {

                // Step 1: Get RTC/Zego Token
                let streamMethod = "{{ $stream_method }}";
                let ajaxData = {};
                let ajaxUrl = '';

                if (streamMethod === 'agora') {
                    ajaxUrl = '{{ route('api.generateRtcToken') }}';
                    ajaxData = {
                        appID: '{{ $agoraAppIdValue->value ?? "" }}',
                        appCertificate: '{{ $agorcertificateValue->value ?? "" }}',
                        channelName: channelName
                    };
                } else if (streamMethod === 'zegocloud') {
                    ajaxUrl = '{{ route('api.generateZegoToken') }}';
                    ajaxData = {
                        appId: '{{ $zegoAppId->value ?? "" }}',
                        serverSecret: '{{ $zegoServerSecret->value ?? "" }}',
                        userId: astrologerId
                    };
                }

                $.ajax({
                    url: ajaxUrl,
                    type: 'POST',
                    data: ajaxData,
                    success: function(response) {
                        let token = (streamMethod === 'agora') ? response.rtcToken : response.token;

                        // Step 2: Add Live Astrologer (linked to schedule)
                        $.ajax({
                            url: '{{ route('api.addLiveAstrologerWeb') }}',
                            type: 'POST',
                            data: {
                                astrologerId: astrologerId,
                                schedule_id: scheduleId,
                                channelName: channelName,
                                token: token
                            },
                            success: function(res) {
                                toastr.success('Live started successfully!');
                                window.location.href = "{{ route('front.LiveAstrologers') }}";

                                // Step 3: Notify users in background
                                setTimeout(() => {
                                    $.ajax({
                                        url: '{{ route('api.sendNotificationForliveAstro') }}',
                                        type: 'POST',
                                        data: {
                                            astrologerId: astrologerId,
                                            schedule_id: scheduleId
                                        },
                                        success: function() {
                                            console.log("Notification sent successfully");
                                        },
                                        error: function() {
                                            console.error("Notification failed");
                                        }
                                    });
                                }, 800);
                            },
                            error: function(xhr) {
                                toastr.error('Error while going live!');
                                console.log(xhr.responseText);
                            }
                        });
                    },
                    error: function(xhr) {
                        toastr.error('Token generation failed!');
                        console.log(xhr.responseText);
                    }
                });
            }
        });
    });
});
</script>

@endsection