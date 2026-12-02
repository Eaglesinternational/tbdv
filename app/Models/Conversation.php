<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $fillable = ['assignment_id', 'tutor_request_id', 'title'];

    public function assignment()   { return $this->belongsTo(Assignment::class); }
    public function tutorRequest() { return $this->belongsTo(TutorRequest::class); }
    public function messages()     { return $this->hasMany(Message::class); }
    public function participants() { return $this->belongsToMany(User::class, 'conversation_participants'); }
    public function latestMessage(){ return $this->hasOne(Message::class)->latestOfMany(); }
}
