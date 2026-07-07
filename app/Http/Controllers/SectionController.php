<?php

namespace App\Http\Controllers;

use App\Models\Section;
use Illuminate\Http\Request;

class SectionController extends Controller
{

    public function index()
    {
        $sections = Section::all();
        return view('students.gradeandsection', compact('sections'));
    }

    public function create()
    {
        return view('students.sections.create'); // create form view
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'grade_level' => 'required|string|max:20',
            'track_name' => 'required|string|max:50',
            'section_name' => 'required|string|max:50',
        ]);
        Section::create($validated);
        return redirect()->route('sections.index')
                         ->with('success', 'Section added successfully.');
    }

    public function show(Section $section)
    {
        return view('students.sections.show', compact('section'));
    }

    public function edit(Section $section)
    {
        return view('students.sections.edit', compact('section'));
    }


    public function update(Request $request, Section $section)
    {
        $validated = $request->validate([
            'grade_level' => 'required|string|max:20',
            'track_name' => 'required|string|max:50',
            'section_name' => 'required|string|max:50',
        ]);
        $section->update($validated);
        return redirect()->route('sections.index')
                         ->with('success', 'Section updated successfully.');
    }

    public function destroy(Section $section)
    {
        $section->delete();
        return redirect()->route('sections.index')
                         ->with('success', 'Section deleted successfully.');
    }
}