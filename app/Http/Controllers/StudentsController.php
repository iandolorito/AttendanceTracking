<?php

namespace App\Http\Controllers;

use App\Models\Students;
use App\Models\Section;
use Illuminate\Http\Request;

class StudentsController extends Controller
{
    public function index(Request $request)
    {
        $query = Students::with('section');
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('firstName', 'like', "%{$search}%")
                  ->orWhere('lastName', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%");
            });
        }
        if ($request->filled('grade')) {
            $query->whereHas('section', function ($q) use ($request) {
                $q->where('grade_level', $request->grade);
            });
        }

        if ($request->filled('section')) {
            $sectionFilter = $request->section;

            $query->whereHas('section', function ($q) use ($sectionFilter) {
                if (is_numeric($sectionFilter)) {
                    $q->where('id', $sectionFilter);
                } else {
                    $q->where('section_name', $sectionFilter);
                }
            });
        }
        if ($request->filled('track')) {
            $query->whereHas('section', function ($q) use ($request) {
                $q->where('track_name', $request->track);
            });
        }

        $students = $query->paginate(9);

  
        $sections = Section::all();

        $sectionNames = Section::distinct('section_name')->pluck('section_name');
        $grades = Section::distinct('grade_level')->pluck('grade_level');
        $tracks = Section::distinct('track_name')->pluck('track_name');

        return view('students.studentlist', compact('students', 'sections', 'grades', 'tracks', 'sectionNames'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rfid' => 'nullable|unique:students,rfid',
            'student_id' => 'required|unique:students,student_id',
            'firstName' => 'required',
            'lastName' => 'required',
            'gender' => 'required',
            'age' => 'required|integer',
            'section_id' => 'required|exists:sections,id',
        ]);

        Students::create([
            'rfid' => $request->rfid,
            'student_id' => $request->student_id,
            'firstName' => $request->firstName,
            'lastName' => $request->lastName,
            'middleName' => $request->middleName,
            'gender' => $request->gender,
            'age' => $request->age,
            'section_id' => $request->section_id,
        ]);

        return redirect()->route('students.studentlist')->with('success', 'Student Added');
    }

    public function update(Request $request, Students $student)
    {
        $request->validate([
            'student_id' => 'required|unique:students,student_id,' . $student->id,
            'firstName' => 'required',
            'lastName' => 'required',
            'gender' => 'required',
            'age' => 'required|integer',
            'section_id' => 'required|exists:sections,id',
        ]);

        $student->update($request->all());

        return redirect()->route('students.studentlist')->with('success', 'Student Updated');
    }

    public function destroy(Students $student)
    {
        $student->delete();
        return redirect()->route('students.studentlist')->with('success', 'Student Deleted');
    }
    
}
