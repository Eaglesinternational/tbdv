<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = [
        'request_id', 'teacher_id', 'admin_id', 'flat_rate',
        'pricing_type', 'matched_at', 'google_classroom_id',
        'google_classroom_link', 'status', 'family_package_id',
    ];

    protected $casts = [
        'matched_at' => 'datetime',
        'flat_rate'  => 'decimal:2',
    ];

    public function request()       { return $this->belongsTo(TutorRequest::class, 'request_id'); }
    public function teacher()       { return $this->belongsTo(User::class, 'teacher_id'); }
    public function admin()         { return $this->belongsTo(User::class, 'admin_id'); }
    public function familyPackage() { return $this->belongsTo(FamilyPackage::class); }
    public function conversation()  { return $this->hasOne(Conversation::class); }
    public function payments()     { return $this->hasMany(Payment::class); }
    public function sessions()     { return $this->hasMany(ClassSession::class); }
    public function materials()    { return $this->hasMany(ClassroomMaterial::class); }
    public function quizzes()      { return $this->hasMany(ClassroomQuiz::class); }
}
