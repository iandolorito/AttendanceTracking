@extends('layouts.app')

@section('title', 'Grade & Section')

@section('content')

<style>
.page-container { padding:30px; background:#f8fafc; min-height:100vh; }
.page-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:25px; }
.page-header h2 { font-weight:600; margin-bottom:5px; }
.sub-text { color:#6b7280; font-size:14px; }

/* Filter/Header Container */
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
    outline:none;
}

/* Add/Edit buttons */
.add-btn {
    background: linear-gradient(135deg, #1d7345 0%, #1a3a52 100%);
    color:#fff;
    padding:10px 18px;
    border-radius:8px;
    font-size:14px;
    font-weight:500;
    border:none;
    cursor:pointer;
}
.add-btn:hover { background: linear-gradient(135deg, #34b470 0%, #2e648d 100%); }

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

.attendance-table tbody tr:hover { background:#f9f9f9; }

.status-present { color:#16a34a; font-weight:600; }
.status-absent { color:#dc2626; font-weight:600; }

.btn {
    border-radius:6px;
    font-size:13px;
    padding:6px 12px;
}
</style>

<div class="page-container">

    <div class="page-header">
        <div>
            <h2>Grade & Section</h2>
            <div class="sub-text">Manage grade levels and sections</div>
        </div>
        <button class="add-btn" data-bs-toggle="modal" data-bs-target="#addSectionModal">+ Add Section</button>
    </div>

    <!-- TABLE -->
    <div class="attendance-table">
        <table>
            <thead>
                <tr>
                    <th>Grade Level</th>
                    <th>Track</th>
                    <th>Section</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sections as $section)
                <tr>
                    <td>{{ $section->grade_level }}</td>
                    <td>{{ $section->track_name }}</td>
                    <td>{{ $section->section_name }}</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning" 
                                data-bs-toggle="modal" 
                                data-bs-target="#editSectionModal{{ $section->id }}">
                            Edit
                        </button>
                        <form action="{{ route('sections.destroy', $section->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure you want to delete this section?')">Delete</button>
                        </form>
                    </td>
                </tr>

                <!-- Edit Modal -->
                <div class="modal fade" id="editSectionModal{{ $section->id }}" tabindex="-1" aria-labelledby="editSectionLabel{{ $section->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('sections.update', $section->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editSectionLabel{{ $section->id }}">Edit Section</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label>Grade Level</label>
                                        <input type="text" name="grade_level" class="form-control" value="{{ $section->grade_level }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Track</label>
                                        <input type="text" name="track_name" class="form-control" value="{{ $section->track_name }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Section Name</label>
                                        <input type="text" name="section_name" class="form-control" value="{{ $section->section_name }}" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-warning">Update Section</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">No sections found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<!-- Add Section Modal -->
<div class="modal fade" id="addSectionModal" tabindex="-1" aria-labelledby="addSectionLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('sections.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addSectionLabel">Add Section</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Grade Level</label>
                        <input type="text" name="grade_level" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Track</label>
                        <input type="text" name="track_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Section Name</label>
                        <input type="text" name="section_name" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Section</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection