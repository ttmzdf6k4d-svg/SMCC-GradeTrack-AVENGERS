<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuditTrailController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $role = $user->role;

        /*
        |--------------------------------------------------------------------------
        | Grade Sheet Submission History
        |--------------------------------------------------------------------------
        */

        $gradeHistoryQuery = DB::table('submission_histories')
            ->join(
                'grade_sheets',
                'submission_histories.grade_sheet_id',
                '=',
                'grade_sheets.id'
            )
            ->join('sections', 'grade_sheets.section_id', '=', 'sections.id')
            ->join('subjects', 'grade_sheets.subject_id', '=', 'subjects.id')
            ->join(
                'grading_periods',
                'grade_sheets.grading_period_id',
                '=',
                'grading_periods.id'
            )
            ->leftJoin('users', 'submission_histories.actor_id', '=', 'users.id')
            ->select(
                'submission_histories.id',
                'submission_histories.previous_status',
                'submission_histories.new_status',
                'submission_histories.remarks',
                'submission_histories.created_at',
                'users.name as actor_name',
                'sections.name as section_name',
                'subjects.name as subject_name',
                'grading_periods.name as period_name'
            );

        if ($role === 'subject_teacher') {
            $gradeHistoryQuery->where('grade_sheets.teacher_id', $user->id);
        }

        if ($role === 'adviser') {
            $gradeHistoryQuery->whereExists(function ($query) use ($user) {
                $query->select(DB::raw(1))
                    ->from('adviser_assignments')
                    ->whereColumn(
                        'adviser_assignments.section_id',
                        'grade_sheets.section_id'
                    )
                    ->whereColumn(
                        'adviser_assignments.academic_year_id',
                        'grade_sheets.academic_year_id'
                    )
                    ->where('adviser_assignments.adviser_id', $user->id);
            });
        }

        $gradeHistory = $gradeHistoryQuery
            ->latest('submission_histories.created_at')
            ->limit(300)
            ->get()
            ->map(function ($record) {
                return [
                    'record_type' => 'Grade Sheet',
                    'section' => $record->section_name,
                    'subject' => $record->subject_name,
                    'period' => $record->period_name,
                    'actor' => $record->actor_name ?? 'Unknown user',
                    'previous_status' => $record->previous_status ?? '—',
                    'new_status' => $record->new_status,
                    'remarks' => $record->remarks,
                    'created_at' => $record->created_at,
                ];
            });

        /*
        |--------------------------------------------------------------------------
        | Section Submission History
        |--------------------------------------------------------------------------
        */

        $sectionHistoryQuery = DB::table('section_submission_histories')
            ->join(
                'section_submissions',
                'section_submission_histories.section_submission_id',
                '=',
                'section_submissions.id'
            )
            ->join(
                'sections',
                'section_submissions.section_id',
                '=',
                'sections.id'
            )
            ->join(
                'grading_periods',
                'section_submissions.grading_period_id',
                '=',
                'grading_periods.id'
            )
            ->leftJoin(
                'users',
                'section_submission_histories.actor_id',
                '=',
                'users.id'
            )
            ->select(
                'section_submission_histories.id',
                'section_submission_histories.previous_status',
                'section_submission_histories.new_status',
                'section_submission_histories.remarks',
                'section_submission_histories.created_at',
                'users.name as actor_name',
                'sections.name as section_name',
                'grading_periods.name as period_name'
            );

        if ($role === 'adviser') {
            $sectionHistoryQuery->whereExists(function ($query) use ($user) {
                $query->select(DB::raw(1))
                    ->from('adviser_assignments')
                    ->whereColumn(
                        'adviser_assignments.section_id',
                        'section_submissions.section_id'
                    )
                    ->whereColumn(
                        'adviser_assignments.academic_year_id',
                        'section_submissions.academic_year_id'
                    )
                    ->where('adviser_assignments.adviser_id', $user->id);
            });
        } elseif ($role === 'subject_teacher') {
            $sectionHistoryQuery->whereRaw('1 = 0');
        }

        $sectionHistory = $sectionHistoryQuery
            ->latest('section_submission_histories.created_at')
            ->limit(300)
            ->get()
            ->map(function ($record) {
                return [
                    'record_type' => 'Section Submission',
                    'section' => $record->section_name,
                    'subject' => 'All Subjects',
                    'period' => $record->period_name,
                    'actor' => $record->actor_name ?? 'Unknown user',
                    'previous_status' => $record->previous_status ?? '—',
                    'new_status' => $record->new_status,
                    'remarks' => $record->remarks,
                    'created_at' => $record->created_at,
                ];
            });

        /*
        |--------------------------------------------------------------------------
        | General Audit Logs
        |--------------------------------------------------------------------------
        */

        $auditQuery = DB::table('audit_logs')
            ->leftJoin('users', 'audit_logs.actor_id', '=', 'users.id')
            ->select(
                'audit_logs.action',
                'audit_logs.subject_type',
                'audit_logs.subject_id',
                'audit_logs.metadata',
                'audit_logs.ip_address',
                'audit_logs.created_at',
                'users.name as actor_name'
            );

        if ($role !== 'admin') {
            $auditQuery->where('audit_logs.actor_id', $user->id);
        }

        $auditHistory = $auditQuery
            ->latest('audit_logs.created_at')
            ->limit(300)
            ->get()
            ->map(function ($record) {
                $metadata = is_array($record->metadata)
                    ? $record->metadata
                    : json_decode($record->metadata ?? '{}', true);

                return [
                    'record_type' => 'Audit Log',
                    'section' => '—',
                    'subject' => class_basename($record->subject_type ?? ''),
                    'period' => '—',
                    'actor' => $record->actor_name ?? 'Unknown user',
                    'previous_status' => '—',
                    'new_status' => $record->action,
                    'remarks' => $metadata
                        ? json_encode($metadata, JSON_UNESCAPED_UNICODE)
                        : null,
                    'created_at' => $record->created_at,
                ];
            });

        /*
        |--------------------------------------------------------------------------
        | Combine and Sort History
        |--------------------------------------------------------------------------
        */

        $history = $gradeHistory
            ->concat($sectionHistory)
            ->concat($auditHistory)
            ->sortByDesc('created_at')
            ->values();

        return view('audit-trail.index', compact('history'));
    }
}
