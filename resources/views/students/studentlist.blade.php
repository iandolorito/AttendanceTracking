@extends('layouts.app')

@section('title', 'Students')

@section('content')

<style>
/* KEEPING YOUR EXACT STYLE */
.page-container { padding:30px; background:#f8fafc; min-height:100vh; }
.page-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:25px; }
.page-header h2 { font-weight:600; margin-bottom:5px; }
.sub-text { color:#6b7280; font-size:14px; }
.add-btn { background: linear-gradient(135deg, #1d7345 0%, #1a3a52 100%); color:#fff; padding:10px 18px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:500; border:none; cursor:pointer;}
.add-btn:hover { background: linear-gradient(135deg, #34b470 0%, #2e648d 100%); }

.filter-container { background:#ffffff; padding:20px; border-radius:12px; margin-bottom:25px; display:flex; align-items:center; gap:15px; flex-wrap:wrap; box-shadow:0 1px 3px rgba(0,0,0,0.05); }
.filter-container input, .filter-container select { padding:8px 12px; border-radius:8px; border:1px solid #e5e7eb; font-size:14px; }
.search-input { width:220px; }

.student-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }
.student-card { background:#ffffff; border-radius:12px; padding:20px; box-shadow:0 1px 3px rgba(0,0,0,0.05); cursor:pointer; }

.student-header { display:flex; align-items:center; margin-bottom:15px; }
.avatar { width:45px; height:45px; border-radius:50%; background:#e0e7ff; color:#2563eb; display:flex; align-items:center; justify-content:center; font-weight:600; margin-right:12px; }
.student-name { font-weight:600; margin-bottom:3px; }
.student-id { font-size:12px; color:#6b7280; }
.student-info { font-size:14px; margin-top:10px; }
.student-info span { float:right; font-weight:500; }

.profile-card {
    text-align:center;
    padding:20px 15px 15px;
    background:#fafafa;
    border-radius:12px;
    box-shadow:0 2px 6px rgba(0,0,0,0.08);
    margin-bottom:20px;
}
.profile-avatar {
    width:90px;
    height:90px;
    border-radius:50%;
    background:#1a73e8;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:36px;
    margin:0 auto 14px;
}
.profile-name { font-size:22px; font-weight:700; margin-bottom:6px; }
.profile-id { font-size:15px; color:#4b5563; margin-bottom:14px; }
.profile-details p { margin:6px 0; font-size:15px; }

.modal-overlay {
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.4);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:9999;
}

.modal-box {
    background:#ffffff;
    border-radius:12px;
    padding:30px 25px 25px;
    width:360px;
    max-width:90%;
    box-shadow:0 6px 18px rgba(0,0,0,0.12);
}

.modal-box h3 {
    margin-bottom:15px;
    font-weight:600;
}

.modal-box input,
.modal-box select {
    width:100%;
    padding:8px 12px;
    border-radius:8px;
    border:1px solid #e5e7eb;
    margin-bottom:12px;
}

.modal-actions {
    display:flex;
    justify-content:space-between;
    gap:10px;
}

.btn-delete {
    background:#ef4444;
    color:#fff;
    border:none;
    padding:8px 12px;
    border-radius:8px;
}

.btn-cancel {
    background:#6b7280;
    color:#fff;
    border:none;
    padding:8px 12px;
    border-radius:8px;
}
</style>

<div class="page-container">

<div class="page-header">
    <div>
        <h2>Students</h2>
        <div class="sub-text">Manage student information</div>
    </div>
    <button class="add-btn" onclick="openAddModal()">+ Add Student</button>
</div>

<form method="GET" action="{{ route('students.studentlist') }}" class="filter-container">
    <input type="text" name="search" class="search-input" placeholder="Search students..." value="{{ request('search') }}">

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

    <div style="margin-left:auto; font-size:14px; color:#6b7280;">
        Showing {{ $students->count() }} students
    </div>
</form>

<div class="student-grid">
@foreach($students as $student)
<div class="student-card" onclick="openViewModal({{ $student->id }})">
    <div class="student-header">
        <div class="avatar">
            {{ strtoupper(substr($student->firstName,0,1).substr($student->lastName,0,1)) }}
        </div>
        <div>
            <div class="student-name">{{ $student->firstName }} {{ $student->lastName }} - {{ $student->section->track_name ?? '-' }}</div>
            <div class="student-id">{{ $student->student_id }}</div>
        </div>
    </div>
    <div class="student-info">
        Grade <span>{{ $student->section->grade_level ?? '-' }}</span>
    </div>
    <div class="student-info">
        Section <span>{{ $student->section->section_name ?? '-' }}</span>
    </div>
    
</div>

<div class="modal-overlay" id="viewModal{{ $student->id }}">
    <div class="modal-box">
        <div class="profile-card">
            <div class="profile-avatar">{{ strtoupper(substr($student->firstName,0,1).substr($student->lastName,0,1)) }}</div>
            <div class="profile-name">{{ $student->firstName }} {{ $student->lastName }}</div>
            <div class="profile-id">{{ $student->student_id }}</div>
        </div>
        <div class="profile-details">
            <p><strong>RFID:</strong> {{ $student->rfid }}</p>
            <p><strong>Age:</strong> {{ $student->age }}</p>
            <p><strong>Gender:</strong> {{ $student->gender }}</p>
            <p><strong>Track:</strong> {{ $student->section->track_name ?? '-' }}</p>
            <p><strong>Grade:</strong> {{ $student->section->grade_level ?? '-' }}</p>
            <p><strong>Section:</strong> {{ $student->section->section_name ?? '-' }}</p>
        </div>

        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeViewModal({{ $student->id }})">Close</button>
            <button class="add-btn" onclick="openEditModal({{ $student->id }})">Edit</button>
            <form method="POST" action="{{ route('students.destroy',$student->id) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-delete">Delete</button>
            </form>
        </div>
    </div>
</div>

<div class="modal-overlay" id="editModal{{ $student->id }}">
    <div class="modal-box">
        <h3 class="modal-title" style="margin-bottom: 10px; justify-content: center; display: flex;">Update Student</h3>

        <form method="POST" action="{{ route('students.update', $student->id) }}">
            @csrf
            @method('PUT')
            <input type="text" name="rfid" placeholder="RFID" value="{{ $student->rfid }}">
            <input type="text" name="student_id" placeholder="Student ID" value="{{ $student->student_id }}" required>
            <input type="text" name="firstName" placeholder="First Name" value="{{ $student->firstName }}" required>
            <input type="text" name="lastName" placeholder="Last Name" value="{{ $student->lastName }}" required>
            <input type="text" name="middleName" placeholder="Middle Name" value="{{ $student->middleName }}">
            <input type="number" name="age" placeholder="Age" value="{{ $student->age }}" required>

            <select name="gender">
                <option value="Male" {{ $student->gender == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ $student->gender == 'Female' ? 'selected' : '' }}>Female</option>
            </select>   
            <select name="section_id">
                @foreach($sections as $section)
                    <option value="{{ $section->id }}" {{ $student->section_id == $section->id ? 'selected' : '' }}>
                        {{$section->track_name}} - {{ $section->grade_level }} - {{ $section->section_name }}
                    </option>
                @endforeach
            </select>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeEditModal({{ $student->id }})">Cancel</button>
                <button type="submit" class="add-btn">Update</button>
            </div>
        </form>
    </div>
</div>
@endforeach
</div>

</div>

<div class="modal-overlay" id="addModal">
    <div class="modal-box">
        <h3>Add Student</h3>

        <form method="POST" action="{{ route('students.store') }}">
            @csrf
            <input type="text" name="rfid" placeholder="RFID">
            <input type="text" name="student_id" placeholder="Student ID" required>
            <input type="text" name="firstName" placeholder="First Name" required>
            <input type="text" name="lastName" placeholder="Last Name" required>
            <input type="text" name="middleName" placeholder="Middle Name">
            <input type="number" name="age" placeholder="Age" required>

            <select name="gender">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>

            <select name="section_id">
                @foreach($sections as $section)
                    <option value="{{ $section->id }}">
                        {{$section->track_name}} - {{ $section->grade_level }} - {{ $section->section_name }}
                    </option>
                @endforeach
            </select>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeAddModal()">Cancel</button>
                <button type="submit" class="add-btn">Save</button>
            </div>
        </form>
    </div>
</div>


<script>
function openEditModal(id){
    document.getElementById('editModal'+id).style.display='flex';
}
function closeEditModal(id){
    document.getElementById('editModal'+id).style.display='none';
}
function openAddModal(){
    document.getElementById('addModal').style.display='flex';
}
function closeAddModal(){
    document.getElementById('addModal').style.display='none';
}
function openViewModal(id){
    document.getElementById('viewModal'+id).style.display='flex';
}
function closeViewModal(id){
    document.getElementById('viewModal'+id).style.display='none';
}

// auto-submit filters when changed
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.filter-container');
    if (form) {
        form.querySelectorAll('input, select').forEach(el => {
            el.addEventListener('change', () => form.submit());
        });
        const search = form.querySelector('.search-input');
        if (search) {
            search.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    form.submit();
                }
            });
        }
    }
});
</script>

@endsection