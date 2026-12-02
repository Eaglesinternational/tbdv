<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['name', 'level_group', 'stream', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    const LEVEL_GROUPS = [
        'nursery'          => 'Nursery',
        'primary'          => 'Primary',
        'junior_secondary' => 'Junior Secondary (JSS)',
        'senior_secondary' => 'Senior Secondary (SSS)',
    ];

    const STREAMS = [
        'general'    => 'General',
        'science'    => 'Science',
        'arts'       => 'Arts',
        'commercial' => 'Commercial',
    ];

    public function scopeActive($q) { return $q->where('is_active', true); }

    public static function groupedForDropdown(): array
    {
        return static::active()
            ->orderBy('level_group')
            ->orderBy('stream')
            ->orderBy('name')
            ->get()
            ->groupBy(fn($s) => self::LEVEL_GROUPS[$s->level_group])
            ->map(fn($group) => $group->groupBy(fn($s) => $s->stream === 'general' ? '' : self::STREAMS[$s->stream]))
            ->toArray();
    }
}
