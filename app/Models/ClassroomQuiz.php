<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassroomQuiz extends Model
{
    protected $fillable = ['assignment_id', 'session_id', 'created_by', 'title', 'instructions', 'questions', 'is_published'];
    protected $casts = ['questions' => 'array', 'is_published' => 'boolean'];
    public function assignment() { return $this->belongsTo(Assignment::class); }
    public function session() { return $this->belongsTo(ClassSession::class); }
    public function attempts() { return $this->hasMany(QuizAttempt::class); }
}
