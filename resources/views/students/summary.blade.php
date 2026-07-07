@extends('layouts.app')

@section('title', 'Perfect Attendance Summary')

@section('content')
<style>
    .attendance-table {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

.attendance-table table {
    width: 100%;
    border-collapse: collapse;
}

.attendance-table th,
.attendance-table td {
    padding: 15px;
    text-align: left;
    font-size: 14px;
}

.attendance-table th {
    background: #f3f4f6;
    font-weight: 600;
}
</style>
<div class="container-fluid px-4 py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Perfect Attendance Summary</h2>
        <p class="text-muted mb-0">
            View all students with perfect attendance by track, grade, and section
        </p>
    </div>

    <div class="card border-0 shadow-sm mb-4"
         style="background: linear-gradient(135deg, #1d7345 0%, #1a3a52 100%); border-radius: 14px;">
        <div class="card-body d-flex justify-content-between align-items-center text-white p-4">

            <div class="d-flex align-items-center gap-3">
                <div style="font-size: 30px;">🏅</div>
                <div>
                    <h3 class="fw-bold mb-0">{{ $perfectStudents->count() }}</h3>
                    <small>Students with Perfect Attendance</small>
                </div>
            </div>

            <div class="text-end">
                <small class="opacity-75">Date Range</small><br>
                <strong>{{ $startDate }} - {{ $endDate }}</strong><br>
                <small class="opacity-75">
                    Required: {{ $requiredPresentDays }} days
                </small>
            </div>

        </div>
    </div>


    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px; background: #f3f4f6;">
        <div class="card-body p-4">

            <form method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Track</label>
                        <select name="track" class="form-select">
                            <option value="">All Tracks</option>
                            @foreach($tracks as $track)
                                <option value="{{ $track }}"
                                    {{ request('track') == $track ? 'selected' : '' }}>
                                    {{ $track }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Grade</label>
                        <select name="grade" class="form-select">
                            <option value="">All Grades</option>
                            @foreach($grades as $grade)
                                <option value="{{ $grade }}"
                                    {{ request('grade') == $grade ? 'selected' : '' }}>
                                    {{ $grade }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Section</label>
                        <select name="section" class="form-select">
                            <option value="">All Sections</option>
                            @foreach($sectionNames as $sectionName)
                                <option value="{{ $sectionName }}"
                                    {{ request('section') == $sectionName ? 'selected' : '' }}>
                                    {{ $sectionName }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Start Date</label>
                        <input type="date"
                               name="start_date"
                               value="{{ $startDate }}"
                               class="form-control">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">End Date</label>
                        <input type="date"
                               name="end_date"
                               value="{{ $endDate }}"
                               class="form-control">
                    </div>

                    <div class="col-md-2 d-grid">
                        <button class="btn fw-semibold" style="background: linear-gradient(135deg, #1d7345 0%, #1a3a52 100%); color:White;" type="submit">
                            Refresh
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>

    <div class="attendance-table">
        <table>
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Grade</th>
                    <th>Section</th>
                    <th>Track</th>
                    <th>Days Present</th>
                </tr>
            </thead>
            <tbody>
                @forelse($perfectStudents as $record)
                    <tr>
                        <td>{{ $record->student->student_id }}</td>
                        <td>{{ $record->student->firstName }} {{ $record->student->lastName }}</td>
                        <td>{{ $record->student->section->grade_level ?? '-' }}</td>
                        <td>{{ $record->student->section->section_name ?? '-' }}</td>
                        <td>{{ $record->student->section->track_name ?? '-' }}</td>
                        <td class="text-success fw-semibold">{{ $record->days_present }} days</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No students found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection