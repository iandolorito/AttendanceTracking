@extends('layouts.app')

@section('title', 'Attendance')

@section('content')

<style>
.page-container { padding:30px; background:#f8fafc; min-height:100vh; }
.page-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:25px; }
.page-header h2 { font-weight:600; margin-bottom:5px; }
.sub-text { color:#6b7280; font-size:14px; }
.add-btn { background: linear-gradient(135deg, #1d7345 0%, #1a3a52 100%);
        color:#fff; padding:10px 18px;
        border-radius:8px; text-decoration:none; font-size:14px; 
        font-weight:500; 
        border:none; 
        cursor:pointer;}
.add-btn:hover { background: linear-gradient(135deg, #34b470 0%, #2e648d 100%); }
.filter-container {
    background: linear-gradient(135deg, #1d7345 0%, #1a3a52 100%);
    padding:20px;
    border-radius:12px;
    margin-bottom:25px;
    display:flex;
    align-items:center;
    gap:15px;
    flex-wrap:wrap;
    box-shadow:0 1px 3px rgba(0,0,0,0.05);
}

.filter-container input,
.filter-container select {
    padding:8px 12px;
    border-radius:8px;
    border:1px solid #e5e7eb;
    font-size:14px;
}

.attendance-table {
    background:#fff;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 1px 3px rgba(0,0,0,0.05);
}

.attendance-table table {
    width:100%;
    border-collapse:collapse;
}

.attendance-table th,
.attendance-table td {
    padding:15px;
    text-align:left;
    font-size:14px;
}

.attendance-table th {
    background:#f3f4f6;
    font-weight:600;
}

.status-present { color:#16a34a; font-weight:600; }
.status-absent { color:#dc2626; font-weight:600; }
</style>

<div class="page-container">

<div class="page-header">
    <div>
        <h2>Mark Attendance</h2>
        <div class="sub-text">Scan RFID to mark student attendance</div>
    </div>
    <button class="add-btn" onclick="addnoclass()">+ No Class</button>
</div>

<!-- FILTER + DATE -->
<form method="GET" action="{{ route('students.attendance') }}" class="filter-container">
    <input type="date" name="date" value="{{ request('date', date('Y-m-d')) }}">

    <select name="grade">
        <option value="">All Grades</option>
        @foreach($grades as $grade)
            <option value="{{ $grade }}" {{ request('grade') == $grade ? 'selected' : '' }}>{{ $grade }}</option>
        @endforeach
    </select>

    <select name="section">
        <option value="">All Sections</option>
        @foreach($sectionNames as $sectionName)
            <option value="{{ $sectionName }}" {{ request('section') == $sectionName ? 'selected' : '' }}>
                {{ $sectionName }}
            </option>
        @endforeach
    </select>

    <select name="track">
        <option value="">All Track</option>
        @foreach($tracks as $track)
            <option value="{{ $track }}" {{ request('track') == $track ? 'selected' : '' }}>{{ $track }}</option>
        @endforeach
    </select>

    <div style="margin-left:auto; color:White; font-size:14px;">
        Showing {{ $attendance->count() }} students
    </div>
</form>

<!-- RFID SCANNER FORM (HIDDEN) -->
<form method="POST" action="{{ route('attendance.store') }}" id="rfidForm">
    @csrf
    <input type="hidden" name="rfid" id="rfidInput">
    <input type="hidden" name="date" value="{{ request('date', date('Y-m-d')) }}">
</form>


<div class="attendance-table">
    <table>
        <thead >
            <tr>
                <th>Student ID</th>
                <th>Name</th>
                <th>Grade</th>
                <th>Section</th>
                <th>Track</th>
                <th>Time In</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        @foreach($attendance as $record)
            <tr>
                <td>{{ $record->student->student_id }}</td>
                <td>{{ $record->student->firstName }} {{ $record->student->lastName }}</td>
                <td>{{ $record->student->section->grade_level ?? '-' }}</td>
                <td>{{ $record->student->section->section_name ?? '-' }}</td>
                <td>{{ $record->student->section->track_name ?? '-' }}</td>
                <td>
                    {{ $record->time_in ? \Carbon\Carbon::parse($record->time_in)->format('h:i:s A') : '-' }}
                </td>
                <td>
                    @if($record->status == 'present')
                        <span class="status-present">Present</span>
                    @elseif($record->status == 'late')
                        <span style="color:#f59e0b;font-weight:600;">Late</span>
                    @elseif($record->status == 'absent')
                        <span class="status-absent">Absent</span>
                    @elseif($record->status == 'Class Suspended' || $record->status == 'Holiday')
                        <span style="color:#3b82f6;font-weight:600;">
                            {{ $record->status }}
                        </span>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="modal fade" id="noClassModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('attendance.noclass') }}">
            @csrf

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Mark No Class</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" 
                               value="{{ now()->toDateString() }}"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Select Section</label>
                        <select name="section_id" class="form-select" required>
                            <option value="">Choose Section</option>
                            @foreach($sections as $section)
                                <option value="{{ $section->id }}">
                                    {{ $section->track_name }} -
                                    {{ $section->grade_level }} -
                                    {{ $section->section_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="">Select Status</option>
                            <option value="Class Suspended">Class Suspended</option>
                            <option value="Holiday">Holiday</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" 
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Save
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

</div>

<script>
// AUTO-SUBMIT FILTER
document.querySelectorAll('.filter-container select, .filter-container input[type="date"]')
.forEach(el => el.addEventListener('change', () => el.form.submit()));

function addnoclass() {
    var modal = new bootstrap.Modal(document.getElementById('noClassModal'));
    modal.show();
}

$('#rfidForm').on('submit', function(e) {
    e.preventDefault();
    $.post($(this).attr('action'), $(this).serialize(), function() {
        location.reload();
    });
});

$('#noClassModal form').on('submit', function(e) {
    e.preventDefault();
    $.post($(this).attr('action'), $(this).serialize(), function() {
        location.reload();
    });
});

</script>

@endsection