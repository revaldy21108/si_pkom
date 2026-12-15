<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerEvent extends Model
{
    protected $fillable = [
        'created_by',
        'title',
        'description',
        'type',
        'location',
        'start_at',
        'end_at',
        'registration_deadline',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'registration_deadline' => 'datetime',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
