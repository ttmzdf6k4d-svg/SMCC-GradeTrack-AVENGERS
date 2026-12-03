<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the sections assigned to this user as an adviser.
     */
    public function adviserAssignments(): HasMany
    {
        return $this->hasMany(AdviserAssignment::class, 'adviser_id');
    }

    /**
     * Get the subject and section assignments for this user as a teacher.
     */
    public function teacherAssignments(): HasMany
    {
        return $this->hasMany(TeacherAssignment::class, 'teacher_id');
    }

    /**
     * Get section submissions made by this user as an adviser.
     */
    public function sectionSubmissionsAsAdviser(): HasMany
    {
        return $this->hasMany(SectionSubmission::class, 'adviser_id');
    }

    /**
     * Get section submissions reviewed by this user.
     */
    public function sectionSubmissionsReviewed(): HasMany
    {
        return $this->hasMany(SectionSubmission::class, 'reviewer_id');
    }
}
