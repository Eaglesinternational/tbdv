<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionRating extends Model
{
    protected $fillable = ['session_id', 'parent_id', 'rating', 'comment'];

    public function session() { return $this->belongsTo(ClassSession::class); }
    public function parent()  { return $this->belongsTo(User::class, 'parent_id'); }
}
