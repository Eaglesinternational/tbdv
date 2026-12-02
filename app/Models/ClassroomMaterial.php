<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassroomMaterial extends Model
{
    protected $fillable = [
        'assignment_id', 'session_id', 'uploaded_by',
        'title', 'file_path', 'google_drive_file_id', 'type',
    ];

    public function assignment()  { return $this->belongsTo(Assignment::class); }
    public function session()     { return $this->belongsTo(ClassSession::class, 'session_id'); }
    public function uploader()    { return $this->belongsTo(User::class, 'uploaded_by'); }
    public function submissions() { return $this->hasMany(StudentSubmission::class); }
}
