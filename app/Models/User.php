<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'status', 'phone', 'avatar', 'identity_document', 'identity_document_type', 'timezone',
        'contract_accepted_at', 'contract_signed_name', 'contract_version',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'contract_accepted_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Role helpers
    public function isAdmin(): bool    { return $this->role === 'admin'; }
    public function isTeacher(): bool  { return $this->role === 'teacher'; }
    public function isParent(): bool   { return $this->role === 'parent'; }
    public function isStudent(): bool  { return $this->role === 'student'; }
    public function isActive(): bool   { return $this->status === 'active'; }
    public function hasAcceptedContract(): bool { return ! is_null($this->contract_accepted_at); }

    // Relationships
    public function teacherProfile()
    {
        return $this->hasOne(TeacherProfile::class);
    }

    public function parentProfile()
    {
        return $this->hasOne(ParentProfile::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'parent_id');
    }

    public function studentProfile()
    {
        return $this->hasOne(Student::class);
    }

    public function tutorRequests()
    {
        return $this->hasMany(TutorRequest::class, 'parent_id');
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'teacher_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'parent_id');
    }

    public function payouts()
    {
        return $this->hasMany(Payout::class, 'teacher_id');
    }

    public function notifications()
    {
        return $this->hasMany(AppNotification::class);
    }

    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'conversation_participants');
    }

    public function sessionAttendance()
    {
        return $this->hasMany(SessionAttendance::class);
    }

    public function unreadNotificationsCount(): int
    {
        return $this->notifications()->unread()->count();
    }
}
