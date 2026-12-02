<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ClassSession extends Model
{
    protected $table = 'class_sessions';

    protected $fillable = [
        'assignment_id', 'title', 'scheduled_at', 'duration_minutes',
        'type', 'meeting_link', 'webrtc_room_id', 'status', 'recording_url', 'notes',
        'approval_status', 'approved_by', 'rejection_reason', 'started_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'started_at'   => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function ($session) {
            if (!$session->webrtc_room_id) {
                $session->webrtc_room_id = Str::uuid();
            }
        });
    }

    public function assignment()          { return $this->belongsTo(Assignment::class); }
    public function attendance()          { return $this->hasMany(SessionAttendance::class, 'session_id'); }
    public function materials()           { return $this->hasMany(ClassroomMaterial::class, 'session_id'); }
    public function ratings()             { return $this->hasMany(\App\Models\SessionRating::class, 'session_id'); }
    public function rescheduleRequests()  { return $this->hasMany(\App\Models\RescheduleRequest::class, 'session_id'); }

    public function isLive(): bool        { return $this->status === 'live'; }
    public function isScheduled(): bool   { return $this->status === 'scheduled'; }
    public function isUpcoming(): bool    { return $this->status === 'scheduled' && $this->scheduled_at->isFuture(); }
    public function isApproved(): bool    { return $this->approval_status === 'approved'; }
    public function isPendingApproval(): bool { return $this->approval_status === 'pending_approval'; }
    public function isRejected(): bool    { return $this->approval_status === 'rejected'; }
    public function approvedBy()          { return $this->belongsTo(\App\Models\User::class, 'approved_by'); }
}
