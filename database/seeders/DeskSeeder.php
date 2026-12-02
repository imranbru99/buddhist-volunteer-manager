<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\DanaShift::query()->updateOrCreate(
            ['volunteer' => 'Volunteer 1'],
            [
                'volunteer' => 'Volunteer 1',
                'shift_on' => '2026-12-02',
                'duty' => 'cooking',
                'center_name' => 'Center 1',
                'confirmed' => true,
                'hours' => 3,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\DanaShift::query()->updateOrCreate(
            ['volunteer' => 'Volunteer 2'],
            [
                'volunteer' => 'Volunteer 2',
                'shift_on' => '2026-12-03',
                'duty' => 'greeting',
                'center_name' => 'Center 2',
                'confirmed' => false,
                'hours' => 7,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\DanaShift::query()->updateOrCreate(
            ['volunteer' => 'Volunteer 3'],
            [
                'volunteer' => 'Volunteer 3',
                'shift_on' => '2026-12-04',
                'duty' => 'shrine',
                'center_name' => 'Center 3',
                'confirmed' => true,
                'hours' => 11,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Danaseva Center',
                'reach' => 'desk1@buddhist-volunteer-manager.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Danaseva Center',
                'reach' => 'desk2@buddhist-volunteer-manager.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Danaseva Center',
                'reach' => 'desk3@buddhist-volunteer-manager.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
