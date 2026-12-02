<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    protected $fillable = ['classroom_quiz_id', 'student_id', 'answers', 'score', 'submitted_at'];
    protected $casts = ['answers' => 'array', 'submitted_at' => 'datetime', 'score' => 'decimal:2'];
    public function quiz() { return $this->belongsTo(ClassroomQuiz::class, 'classroom_quiz_id'); }
    public function student() { return $this->belongsTo(Student::class); }
}
