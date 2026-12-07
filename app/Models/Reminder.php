<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    protected $fillable = ['title', 'type', 'notes', 'remind_at', 'before_minutes', 'alert_at'];

    protected $casts = ['remind_at' => 'datetime', 'alert_at' => 'datetime'];

    public const TYPES = [
        'appointment' => 'موعد',
        'medicine' => 'علاج',
        'meeting' => 'اجتماع',
        'work' => 'عمل / شركة',
        'other' => 'أخرى',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeDue($q)
    {
        return $q->where('alert_at', '<=', now());
    }
}
