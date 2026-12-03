<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SectionSubmissionHistory extends Model
{
    protected $fillable = [
        'section_submission_id',
        'actor_id',
        'previous_status',
        'new_status',
        'remarks',
    ];

    /**
     * Get the section submission associated with this history record.
     */
    public function sectionSubmission(): BelongsTo
    {
        return $this->belongsTo(SectionSubmission::class);
    }

    /**
     * Get the user who performed the action.
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
