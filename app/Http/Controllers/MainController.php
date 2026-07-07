<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Attendance;
use App\Models\Section;
use App\Models\Students;

class MainController extends Controller
{
    public function summary(Request $request)
    {
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->toDateString();
        $endDate   = $request->end_date ?? Carbon::now()->endOfMonth()->toDateString();

        $start = Carbon::parse($startDate);
        $end   = Carbon::parse($endDate);

        $totalWeeks = 0;
        $current = $start->copy()->startOfWeek(Carbon::MONDAY);

        while ($current <= $end) {
            $totalWeeks++;
            $current->addWeek();
        }

        $requiredPresentDays = $totalWeeks * 3;

        $query = Attendance::with('student.section')
            ->whereBetween('date', [$startDate, $endDate]);


        if ($request->filled('grade')) {
            $query->whereHas('student.section', function ($q) use ($request) {
                $q->where('grade_level', $request->grade);
            });
        }

        if ($request->filled('section')) {
            $sectionFilter = $request->section;
            $query->whereHas('student.section', function ($q) use ($sectionFilter) {
                if (is_numeric($sectionFilter)) {
                    $q->where('id', $sectionFilter);
                } else {
                    $q->where('section_name', $sectionFilter);
                }
            });
        }

        if ($request->filled('track')) {
            $query->whereHas('student.section', function ($q) use ($request) {
                $q->where('track_name', $request->track);
            });
        }

        $perfectStudents = $query
            ->selectRaw('student_id, COUNT(*) as days_present')
            ->where('status', 'Present')
            ->groupBy('student_id')
            ->having('days_present', '>=', $requiredPresentDays)
            ->with('student.section')
            ->get();

        $sections = Section::all();
        $sectionNames = Section::distinct('section_name')->pluck('section_name');
        $grades = Section::distinct('grade_level')->pluck('grade_level');
        $tracks = Section::distinct('track_name')->pluck('track_name');

        return view('students.summary', compact(
            'perfectStudents',
            'sections',
            'sectionNames',
            'grades',
            'tracks',
            'startDate',
            'endDate',
            'requiredPresentDays',
            'totalWeeks'
        ));
    }
}
