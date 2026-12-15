<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    protected $fillable = [
        'user_id',
        'nim',
        'study_program',
        'faculty',
        'phone',
        'bio',
        'address',
        'graduation_year',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function competencies()
    {
        return $this->hasMany(Competency::class);
    }

    public function portfolios()
    {
        return $this->hasMany(Portfolio::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
