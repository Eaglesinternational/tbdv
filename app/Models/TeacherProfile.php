<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherProfile extends Model
{
    protected $fillable = [
        'user_id', 'bio', 'qualifications', 'subjects', 'availability',
        'bank_name', 'account_number', 'account_name',
        'stripe_account_id', 'paystack_recipient_code', 'teacher_code',
        'is_approved', 'approved_at', 'approved_by',
    ];

    protected $casts = [
        'subjects'     => 'array',
        'availability' => 'array',
        'is_approved'  => 'boolean',
        'approved_at'  => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
