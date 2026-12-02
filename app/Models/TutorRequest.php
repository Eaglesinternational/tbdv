<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutorRequest extends Model
{
    protected $fillable = [
        'parent_id', 'student_id', 'subject', 'level',
        'pricing_type', 'budget', 'price_status', 'agreed_budget', 'price_decided_at',
        'schedule', 'notes', 'status',
    ];

    protected $casts = [
        'schedule' => 'array',
        'budget'   => 'decimal:2',
        'agreed_budget' => 'decimal:2',
        'price_decided_at' => 'datetime',
    ];

    public function parent()    { return $this->belongsTo(User::class, 'parent_id'); }
    public function student()   { return $this->belongsTo(Student::class); }
    public function assignment(){ return $this->hasOne(Assignment::class, 'request_id'); }
    public function negotiationConversation() { return $this->hasOne(Conversation::class, 'tutor_request_id'); }

    public function scopePending($q)  { return $q->where('status', 'pending'); }
    public function scopeMatched($q)  { return $q->where('status', 'matched'); }
    public function scopeActive($q)   { return $q->where('status', 'active'); }
}
