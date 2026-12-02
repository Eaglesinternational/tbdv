<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FamilyPackage extends Model
{
    protected $fillable = ['name', 'min_students', 'max_students', 'discount_percent', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'discount_percent' => 'decimal:2'];

    public function scopeActive($q) { return $q->where('is_active', true); }

    public function appliesTo(int $studentCount): bool
    {
        return $studentCount >= $this->min_students && $studentCount <= $this->max_students;
    }

    public function discountedAmount(float $amount): float
    {
        return round($amount * (1 - $this->discount_percent / 100), 2);
    }
}
