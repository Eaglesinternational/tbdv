<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionAttendance extends Model
{
    protected $table = 'session_attendance';

    protected $fillable = ['session_id', 'user_id', 'student_id', 'joined_at', 'left_at'];

    protected $casts = [
        'joined_at' => 'datetime',
        'left_at'   => 'datetime',
    ];

    public function session() { return $this->belongsTo(ClassSession::class, 'session_id'); }
    public function user()    { return $this->belongsTo(User::class); }
    public function student() { return $this->belongsTo(Student::class); }
}
