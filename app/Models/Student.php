<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'parent_id', 'user_id', 'name', 'date_of_birth', 'grade', 'subjects_needed', 'notes',
    ];

    protected $casts = [
        'subjects_needed' => 'array',
        'date_of_birth'   => 'date',
    ];

    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function user() { return $this->belongsTo(User::class); }
    public function submissions() { return $this->hasMany(StudentSubmission::class); }
    public function quizAttempts() { return $this->hasMany(QuizAttempt::class); }
}
