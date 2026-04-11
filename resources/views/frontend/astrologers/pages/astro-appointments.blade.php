@extends('frontend.astrologers.layout.master')

<style>
    :root {
        --theme-purple: #6f42c1;
        --theme-purple-dark: #2a1c40;
        --theme-purple-light: #f3f0ff;
        --text-dark: #2c3e50;
        --text-muted: #6c757d;
        --border-color: #eaeaea;
    }
    .ib-appt-container { padding: 40px 0; }
    .ib-heading-box { margin-bottom: 25px; }
    .ib-heading-box h1 { font-weight: 800; color: var(--text-dark); font-size: 28px; margin-bottom: 5px; }
    .ib-heading-box p { color: var(--text-muted); font-size: 15px; margin: 0; }
    /* Filter Buttons */
    .ib-filter-btn { border-radius: 50px; padding: 6px 18px; font-size: 13px; font-weight: 600; border: 2px solid transparent; transition: all 0.25s; margin: 3px; }
    .ib-filter-btn[data-status="All"] { border-color: var(--theme-purple); color: var(--theme-purple); background: transparent; }
    .ib-filter-btn[data-status="All"]:hover, .ib-filter-btn[data-status="All"].active { background: var(--theme-purple); color: #fff; }
    .ib-filter-btn[data-status="Rejected"] { border-color: #dc3545; color: #dc3545; background: transparent; }
    .ib-filter-btn[data-status="Rejected"]:hover { background: #dc3545; color: #fff; }
    .ib-filter-btn[data-status="Completed"] { border-color: #28a745; color: #28a745; background: transparent; }
    .ib-filter-btn[data-status="Completed"]:hover { background: #28a745; color: #fff; }
    .ib-filter-btn[data-status="Pending"] { border-color: #ffc107; color: #856404; background: transparent; }
    .ib-filter-btn[data-status="Pending"]:hover { background: #ffc107; color: #fff; }
    /* Table */
    .ib-table-wrapper { background: #fff; border-radius: 16px; padding: 25px; box-shadow: 0 4px 25px rgba(0,0,0,0.04); border: 1px solid var(--border-color); }
    .ib-appt-table { width: 100%; border-collapse: separate; border-spacing: 0 8px; }
    .ib-appt-table thead th { background: var(--theme-purple-light); color: var(--theme-purple-dark); font-weight: 700; font-size: 13px; padding: 12px 15px; text-transform: uppercase; letter-spacing: 0.5px; border: none; }
    .ib-appt-table thead th:first-child { border-radius: 10px 0 0 10px; }
    .ib-appt-table thead th:last-child { border-radius: 0 10px 10px 0; }
    .ib-appt-table tbody td { padding: 14px 15px; background: #fff; border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color); vertical-align: middle; transition: all 0.3s; font-size: 14px; }
    .ib-appt-table tbody td:first-child { border-left: 1px solid var(--border-color); border-radius: 10px 0 0 10px; }
    .ib-appt-table tbody td:last-child { border-right: 1px solid var(--border-color); border-radius: 0 10px 10px 0; }
    .ib-appt-table tbody tr:hover td { background: var(--theme-purple-light); border-color: transparent; }
    .ib-empty-state { text-align: center; padding: 40px 0; color: var(--text-muted); }
</style>

@section('content')
<div class="ib-appt-container">
<div class="container">
    <div class="ib-heading-box text-center">
        <h1>📅 My Appointments</h1>
        <p>Manage and track all your consultation appointments here.</p>
    </div>

    {{-- 🔹 Filter Links --}}
    <div class="text-center mb-4">
        <a href="javascript:void(0)" class="ib-filter-btn filter-btn" data-status="All">All</a>
        <a href="javascript:void(0)" class="ib-filter-btn filter-btn" data-status="Rejected">Rejected</a>
        <a href="javascript:void(0)" class="ib-filter-btn filter-btn" data-status="Completed">Completed</a>
        <a href="javascript:void(0)" class="ib-filter-btn filter-btn" data-status="Pending">Missed</a>
    </div>

    {{-- 🔹 Flash Messages --}}
    @foreach (['success', 'error', 'warning', 'info'] as $msg)
        @if(session($msg))
            <div class="alert alert-{{ $msg }} alert-dismissible fade show text-center" role="alert">
                {{ session($msg) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    @endforeach

    @if($appointments->count() > 0)
        <div class="ib-table-wrapper">
        <div class="table-responsive">
            <table class="ib-appt-table" id="appointmentsTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Astrologer</th>
                        <th>Status</th>
                        <th>Call Type</th>
                        <th>Schedule Date</th>
                        <th>Schedule Time</th>
                        <th>Call Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $index => $appointment)
                        <tr data-status="{{ $appointment->callStatus }}">
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <img src="{{ $appointment->profileImage ?? '/build/assets/images/person.png' }}" 
                                     class="rounded-circle me-2" 
                                     width="40" height="40" 
                                     alt="Astrologer"
                                     style="border:2px solid var(--theme-purple-light);">
                                {{ $appointment->astrologerName }}
                            </td>
                            <td>
                                <span class="badge 
                                    @if($appointment->callStatus == 'Pending') bg-warning 
                                    @elseif($appointment->callStatus == 'Completed') bg-success 
                                    @elseif($appointment->callStatus == 'Rejected') bg-danger 
                                    @elseif($appointment->IsSchedule == 1) bg-info 
                                    @else bg-secondary @endif"
                                    style="border-radius:50px;padding:5px 12px;">
                                    {{ $appointment->IsSchedule == 1 ? 'Scheduled' : $appointment->callStatus }}
                                </span>
                            </td>
                            <td>{{ $appointment->call_type == 10 ? 'Audio Call' : 'Video Call' }}</td>
                            <td>{{ $appointment->schedule_date ?? '-' }}</td>
                            <td>{{ $appointment->schedule_time ?? '-' }}</td>
                            <td>{{ $appointment->callStatus ?? '-' }}</td>
                            <td>
                                <form action="{{ route('appointment.delete', $appointment->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" style="border-radius:50px;">Cancel</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        </div>
    @else
        <div class="ib-empty-state">
            <i class="fa-solid fa-calendar-xmark" style="font-size:48px;color:var(--theme-purple);margin-bottom:16px;"></i>
            <h4>No Appointments Found</h4>
            <p>Your appointments will appear here.</p>
        </div>
    @endif
</div>
</div>

{{-- 🔹 Filter Script --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.filter-btn');
    const rows = document.querySelectorAll('#appointmentsTable tbody tr');

    buttons.forEach(btn => {
        btn.addEventListener('click', function() {
            const status = this.dataset.status;

            rows.forEach(row => {
                if (status === 'All' || row.dataset.status === status) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });
});
</script>
@endsection
