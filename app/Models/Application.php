<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'job_listing_id',
        'student_profile_id',
        'cover_letter',
        'cv_path',
        'status',
        'applied_at',
    ];

    protected function casts(): array
    {
        return [
            'applied_at' => 'datetime',
        ];
    }

    public function job()
    {
        return $this->belongsTo(Job::class, 'job_listing_id');
    }

    public function studentProfile()
    {
        return $this->belongsTo(StudentProfile::class);
    }
}
