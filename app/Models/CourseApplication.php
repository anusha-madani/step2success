<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseApplication extends Model
{
    const STATUS_PENDING = 'pending';
    const STATUS_UNDER_REVIEW = 'under_review';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'user_id',
        'course_id',
        'full_name',
        'email',
        'phone',
        'country',
        'city',
        'highest_qualification',
        'current_status',
        'previous_experience',
        'skill_level',
        'preferred_learning_mode',
        'preferred_batch_timing',
        'motivation',
        'declaration_accepted',
        'status',
        'admin_notes',
        'reviewed_by',
        'reviewed_at',
        'enrollment_requested_at',
    ];

    protected function casts(): array
    {
        return [
            'declaration_accepted' => 'boolean',
            'reviewed_at' => 'datetime',
            'enrollment_requested_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function getApplicationNoAttribute(): string
    {
        return 'S2S-APP-' . str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }
}
