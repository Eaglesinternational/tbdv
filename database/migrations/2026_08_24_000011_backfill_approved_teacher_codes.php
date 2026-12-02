<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('teacher_profiles')
            ->join('users', 'users.id', '=', 'teacher_profiles.user_id')
            ->where('teacher_profiles.is_approved', true)
            ->whereNull('teacher_profiles.teacher_code')
            ->orderBy('teacher_profiles.id')
            ->get(['teacher_profiles.id', 'users.name'])
            ->each(function (object $teacher) {
                $firstName = Str::of($teacher->name)
                    ->trim()
                    ->before(' ')
                    ->ascii()
                    ->replaceMatches('/[^A-Za-z0-9]/', '')
                    ->substr(0, 20);

                $code = ($firstName->isNotEmpty() ? $firstName : 'Teacher')
                    . str_pad((string) $teacher->id, 4, '0', STR_PAD_LEFT);

                DB::table('teacher_profiles')
                    ->where('id', $teacher->id)
                    ->update(['teacher_code' => $code]);
            });
    }

    public function down(): void
    {
        // Existing codes are retained when rolling back this data backfill.
    }
};
