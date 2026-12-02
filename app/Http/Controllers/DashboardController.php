<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GradeSheet;
use App\Models\Student;
use App\Models\TeacherAssignment;
use App\Models\AdviserAssignment;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $sheets = GradeSheet::query();

        if ($user->role === 'subject_teacher') {
            $sheets->where('teacher_id', $user->id);
            $assignedSubjects = $user->teacherAssignments()->distinct('subject_id')->count('subject_id');
            $assignedSections = $user->teacherAssignments()->distinct('section_id')->count('section_id');
        } elseif ($user->role === 'adviser') {
            $sectionIds = $user->adviserAssignments()->pluck('section_id');
            $sheets->whereIn('section_id', $sectionIds);
            $assignedSubjects = null;
            $assignedSections = $sectionIds->unique()->count();
        } else {
            $assignedSubjects = null;
            $assignedSections = null;
        }

        $counts = [
            'total' => (clone $sheets)->count(),
            'draft' => (clone $sheets)->where('status','DRAFT')->count(),
            'submitted' => (clone $sheets)->where('status','SUBMITTED')->count(),
            'approved' => (clone $sheets)->where('status','APPROVED')->count(),
            'returned' => (clone $sheets)->where('status','RETURNED')->count(),
        ];

        return view('dashboard', compact('user','counts','assignedSubjects','assignedSections'));
    }
}
