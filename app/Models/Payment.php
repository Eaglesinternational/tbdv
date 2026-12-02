<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'parent_id', 'assignment_id', 'amount', 'currency',
        'gateway', 'gateway_ref', 'status', 'paid_at',
    ];

    protected $casts = [
        'amount'  => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function parent()     { return $this->belongsTo(User::class, 'parent_id'); }
    public function assignment() { return $this->belongsTo(Assignment::class); }
    public function payout()     { return $this->hasOne(Payout::class); }
    public function invoice()    { return $this->hasOne(Invoice::class); }
}
