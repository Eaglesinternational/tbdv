<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payout extends Model
{
    protected $fillable = [
        'teacher_id', 'payment_id', 'amount', 'method', 'status', 'reference', 'processed_at',
    ];

    protected $casts = [
        'amount'       => 'decimal:2',
        'processed_at' => 'datetime',
    ];

    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
    public function payment() { return $this->belongsTo(Payment::class); }
}
