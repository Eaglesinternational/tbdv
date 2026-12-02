<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\FamilyPackage;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            // Nursery
            ['name' => 'Phonics',          'level_group' => 'nursery',          'stream' => 'general'],
            ['name' => 'Number Work',      'level_group' => 'nursery',          'stream' => 'general'],
            ['name' => 'Rhymes & Stories', 'level_group' => 'nursery',          'stream' => 'general'],

            // Primary
            ['name' => 'English Language', 'level_group' => 'primary',          'stream' => 'general'],
            ['name' => 'Mathematics',      'level_group' => 'primary',          'stream' => 'general'],
            ['name' => 'Basic Science',    'level_group' => 'primary',          'stream' => 'general'],
            ['name' => 'Social Studies',   'level_group' => 'primary',          'stream' => 'general'],
            ['name' => 'Civic Education',  'level_group' => 'primary',          'stream' => 'general'],

            // Junior Secondary
            ['name' => 'English Language', 'level_group' => 'junior_secondary', 'stream' => 'general'],
            ['name' => 'Mathematics',      'level_group' => 'junior_secondary', 'stream' => 'general'],
            ['name' => 'Basic Science',    'level_group' => 'junior_secondary', 'stream' => 'general'],
            ['name' => 'Basic Technology', 'level_group' => 'junior_secondary', 'stream' => 'general'],
            ['name' => 'Social Studies',   'level_group' => 'junior_secondary', 'stream' => 'general'],
            ['name' => 'Civic Education',  'level_group' => 'junior_secondary', 'stream' => 'general'],
            ['name' => 'French',           'level_group' => 'junior_secondary', 'stream' => 'general'],
            ['name' => 'Agricultural Science', 'level_group' => 'junior_secondary', 'stream' => 'general'],

            // Senior Secondary — General
            ['name' => 'English Language', 'level_group' => 'senior_secondary', 'stream' => 'general'],
            ['name' => 'Mathematics',      'level_group' => 'senior_secondary', 'stream' => 'general'],
            ['name' => 'Civic Education',  'level_group' => 'senior_secondary', 'stream' => 'general'],

            // Senior Secondary — Science
            ['name' => 'Physics',          'level_group' => 'senior_secondary', 'stream' => 'science'],
            ['name' => 'Chemistry',        'level_group' => 'senior_secondary', 'stream' => 'science'],
            ['name' => 'Biology',          'level_group' => 'senior_secondary', 'stream' => 'science'],
            ['name' => 'Further Mathematics', 'level_group' => 'senior_secondary', 'stream' => 'science'],
            ['name' => 'Agricultural Science', 'level_group' => 'senior_secondary', 'stream' => 'science'],

            // Senior Secondary — Arts
            ['name' => 'Literature in English', 'level_group' => 'senior_secondary', 'stream' => 'arts'],
            ['name' => 'Government',       'level_group' => 'senior_secondary', 'stream' => 'arts'],
            ['name' => 'History',          'level_group' => 'senior_secondary', 'stream' => 'arts'],
            ['name' => 'Christian Religious Studies', 'level_group' => 'senior_secondary', 'stream' => 'arts'],
            ['name' => 'French',           'level_group' => 'senior_secondary', 'stream' => 'arts'],

            // Senior Secondary — Commercial
            ['name' => 'Economics',        'level_group' => 'senior_secondary', 'stream' => 'commercial'],
            ['name' => 'Accounting',       'level_group' => 'senior_secondary', 'stream' => 'commercial'],
            ['name' => 'Commerce',         'level_group' => 'senior_secondary', 'stream' => 'commercial'],
            ['name' => 'Office Practice',  'level_group' => 'senior_secondary', 'stream' => 'commercial'],
        ];

        foreach ($subjects as $subject) {
            Subject::firstOrCreate(
                ['name' => $subject['name'], 'level_group' => $subject['level_group'], 'stream' => $subject['stream']],
                ['is_active' => true]
            );
        }

        FamilyPackage::firstOrCreate(
            ['name' => 'Family Bundle (3–5 Students)'],
            ['min_students' => 3, 'max_students' => 5, 'discount_percent' => 15.00, 'is_active' => true]
        );
    }
}
