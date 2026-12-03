<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GradeSheet;
use App\Models\SectionSubmission;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $sheets = GradeSheet::query();
        $sectionSubmissions = SectionSubmission::query();

        $assignedSubjects = null;
        $assignedSections = null;

        if ($user->role === 'subject_teacher') {
            $sheets->where('teacher_id', $user->id);

            $assignedSubjects = $user->teacherAssignments()
                ->distinct('subject_id')
                ->count('subject_id');

            $assignedSections = $user->teacherAssignments()
                ->distinct('section_id')
                ->count('section_id');

            // Teachers only see their own grade sheets.
            $sectionSubmissions->whereRaw('1 = 0');

        } elseif ($user->role === 'adviser') {
            $sectionIds = $user->adviserAssignments()
                ->pluck('section_id')
                ->unique();

            $sheets->whereIn('section_id', $sectionIds);

            $sectionSubmissions->whereIn('section_id', $sectionIds);

            $assignedSections = $sectionIds->count();

        } else {
            // Admin can monitor all grade sheets and section submissions.
            $assignedSubjects = null;
            $assignedSections = null;
        }

        $counts = [
            'total' => (clone $sheets)->count(),

            'draft' => (clone $sheets)
                ->where('status', 'DRAFT')
                ->count(),

            'submitted' => (clone $sheets)
                ->where('status', 'SUBMITTED')
                ->count(),

            'approved' => (clone $sheets)
                ->where('status', 'APPROVED')
                ->count(),

            'returned' => (clone $sheets)
                ->where('status', 'RETURNED')
                ->count(),
        ];

        $sectionCounts = [
            'total' => (clone $sectionSubmissions)->count(),

            'draft' => (clone $sectionSubmissions)
                ->where('status', 'DRAFT')
                ->count(),

            'submitted' => (clone $sectionSubmissions)
                ->where('status', 'SUBMITTED')
                ->count(),

            'approved' => (clone $sectionSubmissions)
                ->where('status', 'APPROVED')
                ->count(),

            'returned' => (clone $sectionSubmissions)
                ->where('status', 'RETURNED')
                ->count(),
        ];

        return view('dashboard', compact(
            'user',
            'counts',
            'sectionCounts',
            'assignedSubjects',
            'assignedSections'
        ));
    }
}
