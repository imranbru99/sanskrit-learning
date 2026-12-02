<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\SandhiLesson::query()->updateOrCreate(
            ['lesson_title' => 'Lesson 1'],
            [
                'lesson_title' => 'Lesson 1',
                'topic_name' => 'Topic 1',
                'taught_on' => '2026-12-02',
                'homework' => 'Homework 1',
                'level' => 'varna',
                'ready' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\SandhiLesson::query()->updateOrCreate(
            ['lesson_title' => 'Lesson 2'],
            [
                'lesson_title' => 'Lesson 2',
                'topic_name' => 'Topic 2',
                'taught_on' => '2026-12-03',
                'homework' => 'Homework 2',
                'level' => 'sandhi',
                'ready' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\SandhiLesson::query()->updateOrCreate(
            ['lesson_title' => 'Lesson 3'],
            [
                'lesson_title' => 'Lesson 3',
                'topic_name' => 'Topic 3',
                'taught_on' => '2026-12-04',
                'homework' => 'Homework 3',
                'level' => 'shabda',
                'ready' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Devavani Temple',
                'reach' => 'desk1@sanskrit-learning.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Devavani Temple',
                'reach' => 'desk2@sanskrit-learning.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Devavani Temple',
                'reach' => 'desk3@sanskrit-learning.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
