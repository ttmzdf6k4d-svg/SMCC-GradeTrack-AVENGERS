<?php

namespace App\Console\Commands;

use App\Models\Deadline;
use App\Models\Notification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SendDeadlineReminders extends Command
{
    protected $signature = 'deadlines:send-reminders';

    protected $description = 'Send automatic deadline reminders and overdue notifications.';

    public function handle(): int
    {
        $now = now();

        $deadlines = Deadline::with([
            'academicYear',
            'gradingPeriod',
            'section',
            'subject',
        ])
            ->where('due_at', '<=', $now->copy()->addDay())
            ->get();

        $sent = 0;

        foreach ($deadlines as $deadline) {
            if (!$deadline->gradingPeriod) {
                continue;
            }

            if ($deadline->due_at->isPast()) {
                $reminderKey = 'overdue';
                $type = 'deadline_overdue';

                $message = 'A grade submission deadline has passed. Please complete and submit the required grades.';
            } else {
                $reminderKey = 'due_24_hours';
                $type = 'deadline_reminder';

                $message = 'A grade submission deadline is within 24 hours. Please complete and submit the required grades.';
            }

            $recipientIds = $this->getRecipients($deadline);

            foreach ($recipientIds as $userId) {
                $alreadySent = Notification::where('user_id', $userId)
                    ->where('type', $type)
                    ->where('data->deadline_id', $deadline->id)
                    ->where('data->reminder_key', $reminderKey)
                    ->exists();

                if ($alreadySent) {
                    continue;
                }

                Notification::create([
                    'user_id' => $userId,
                    'type' => $type,
                    'data' => [
                        'deadline_id' => $deadline->id,
                        'reminder_key' => $reminderKey,
                        'message' => $message,
                        'deadline_at' => $deadline->due_at->toDateTimeString(),
                        'academic_year_id' => $deadline->academic_year_id,
                        'grading_period_id' => $deadline->grading_period_id,
                        'section_id' => $deadline->section_id,
                        'subject_id' => $deadline->subject_id,
                    ],
                ]);

                $sent++;
            }
        }

        $this->info("Deadline reminder process completed. Notifications sent: {$sent}");

        return self::SUCCESS;
    }

    /**
     * Get the teachers and advisers affected by a deadline.
     */
    private function getRecipients(Deadline $deadline): array
    {
        $period = $deadline->gradingPeriod;

        // Find assigned subject teachers.
        $teacherQuery = DB::table('teacher_assignments')
            ->join(
                'sections',
                'teacher_assignments.section_id',
                '=',
                'sections.id'
            )
            ->join(
                'users',
                'teacher_assignments.teacher_id',
                '=',
                'users.id'
            )
            ->where('teacher_assignments.academic_year_id', $deadline->academic_year_id)
            ->where('sections.academic_year_id', $deadline->academic_year_id)
            ->where('sections.grade_level', $period->grade_level)
            ->where('users.is_active', true);

        if ($deadline->section_id) {
            $teacherQuery->where(
                'teacher_assignments.section_id',
                $deadline->section_id
            );
        }

        if ($deadline->subject_id) {
            $teacherQuery->where(
                'teacher_assignments.subject_id',
                $deadline->subject_id
            );
        }

        $teacherIds = $teacherQuery
            ->distinct()
            ->pluck('teacher_assignments.teacher_id')
            ->all();

        // Find advisers assigned to the affected sections.
        $adviserQuery = DB::table('adviser_assignments')
            ->join(
                'sections',
                'adviser_assignments.section_id',
                '=',
                'sections.id'
            )
            ->join(
                'users',
                'adviser_assignments.adviser_id',
                '=',
                'users.id'
            )
            ->where('adviser_assignments.academic_year_id', $deadline->academic_year_id)
            ->where('sections.academic_year_id', $deadline->academic_year_id)
            ->where('sections.grade_level', $period->grade_level)
            ->where('users.is_active', true);

        if ($deadline->section_id) {
            $adviserQuery->where(
                'adviser_assignments.section_id',
                $deadline->section_id
            );
        }

        $adviserIds = $adviserQuery
            ->distinct()
            ->pluck('adviser_assignments.adviser_id')
            ->all();

        return array_values(array_unique(array_merge(
            $teacherIds,
            $adviserIds
        )));
    }
}
