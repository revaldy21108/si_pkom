<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $table = 'job_listings';

    protected $fillable = [
        'partner_profile_id',
        'title',
        'description',
        'type',
        'location',
        'requirements',
        'deadline',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
        ];
    }

    public function partnerProfile()
    {
        return $this->belongsTo(PartnerProfile::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'job_listing_id');
    }
}
