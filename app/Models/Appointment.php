<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'preferred_datetime',
        'reason',
        'status',
        'admin_note',
        'suggested_datetime',
    ];

    protected $casts = [
        'preferred_datetime' => 'datetime',
        'suggested_datetime' => 'datetime',
    ];

    /**
     * Get the user that owns the appointment.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include pending appointments.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'Pending');
    }

    /**
     * Scope a query to only include today's appointments.
     */
    public function scopeToday($query)
    {
        return $query->whereDate('preferred_datetime', today());
    }
}
