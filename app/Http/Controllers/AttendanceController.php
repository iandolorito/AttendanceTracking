<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Section;
use App\Models\Attendance;
use App\Models\Students;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->date ?? now('Asia/Manila')->toDateString();

        $query = Attendance::with('student.section')
            ->whereDate('date', $date);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('student', function ($q) use ($search) {
                $q->where('firstName', 'like', "%{$search}%")
                ->orWhere('lastName', 'like', "%{$search}%")
                ->orWhere('student_id', 'like', "%{$search}%");
            });
        }

        if ($request->filled('grade')) {
            $query->whereHas('student.section', function ($q) use ($request) {
                $q->where('grade_level', $request->grade);
            });
        }

        if ($request->filled('section')) {
            $query->whereHas('student.section', function ($q) use ($request) {
                $q->where('section_name', $request->section);
            });
        }

        if ($request->filled('track')) {
            $query->whereHas('student.section', function ($q) use ($request) {
                $q->where('track_name', $request->track);
            });
        }

        $attendance = $query->orderBy('time_in')->get();

        $sections = Section::all();
        $sectionNames = Section::distinct()->pluck('section_name');
        $grades = Section::distinct()->pluck('grade_level');
        $tracks = Section::distinct()->pluck('track_name');

        return view('students.attendance', compact(
            'attendance','sections','sectionNames','grades','tracks','date'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rfid' => 'required'
        ]);

        $now = Carbon::now('Asia/Manila');
        $today = $now->toDateString();

        $student = Students::where('rfid', $request->rfid)->first();

        if (!$student) {
            return response()->json([
                'status' => 'denied',
                'message' => 'RFID not registered'
            ]);
        }

        $exists = Attendance::where('student_id', $student->id)
            ->whereDate('date', $today)
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => 'already',
                'message' => 'Already Scanned',
                'student' => $student->firstName
            ]);
        }

        $cutoff = Carbon::createFromTime(7, 30, 0, 'Asia/Manila');

        $status = $now->greaterThan($cutoff) ? 'late' : 'present';

        Attendance::create([
            'student_id' => $student->id,
            'date' => $today,
            'status' => $status,
            'time_in' => $now->format('H:i:s'),
        ]);

        return response()->json([
            'status' => strtolower($status),
            'message' => 'Good Morning',
            'student' => $student->firstName
        ]);
    }

    public function noclass(Request $request)
    {
        $request->validate([
            'section_id' => 'required|exists:sections,id',
            'date' => 'required|date',
            'status' => 'required|in:Class Suspended,Holiday'
        ]);

        $students = Students::where('section_id', $request->section_id)->get();

        foreach ($students as $student) {

            Attendance::firstOrCreate(
                [
                    'student_id' => $student->id,
                    'date' => $request->date,
                ],
                [
                    'status' => $request->status,
                    'time_in' => null,
                ]
            );
        }

        return back()->with('success', $request->status . ' recorded.');
    }
}