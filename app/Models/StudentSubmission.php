<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentSubmission extends Model
{
    protected $fillable = ['classroom_material_id', 'student_id', 'body', 'file_path', 'status', 'score', 'feedback', 'reviewed_at'];
    protected $casts = ['reviewed_at' => 'datetime', 'score' => 'decimal:2'];
    public function material() { return $this->belongsTo(ClassroomMaterial::class, 'classroom_material_id'); }
    public function student() { return $this->belongsTo(Student::class); }
}
