<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RescheduleRequest extends Model
{
    protected $fillable = ['session_id', 'requested_by', 'proposed_at', 'reason', 'status'];
    protected $casts    = ['proposed_at' => 'datetime'];

    public function session()      { return $this->belongsTo(ClassSession::class); }
    public function requestedBy()  { return $this->belongsTo(User::class, 'requested_by'); }
}
