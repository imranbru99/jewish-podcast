<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\ShiurEpisode::query()->updateOrCreate(
            ['shiur_title' => 'Shiur 1'],
            [
                'shiur_title' => 'Shiur 1',
                'teacher_name' => 'Teacher 1',
                'text_name' => 'Text 1',
                'heard_on' => '2026-12-02',
                'paused_minute' => 3,
                'finished' => true,
                'takeaway' => 'Notes for takeaway on record 1.'
            ]
        );
        \App\Models\ShiurEpisode::query()->updateOrCreate(
            ['shiur_title' => 'Shiur 2'],
            [
                'shiur_title' => 'Shiur 2',
                'teacher_name' => 'Teacher 2',
                'text_name' => 'Text 2',
                'heard_on' => '2026-12-03',
                'paused_minute' => 7,
                'finished' => false,
                'takeaway' => 'Notes for takeaway on record 2.'
            ]
        );
        \App\Models\ShiurEpisode::query()->updateOrCreate(
            ['shiur_title' => 'Shiur 3'],
            [
                'shiur_title' => 'Shiur 3',
                'teacher_name' => 'Teacher 3',
                'text_name' => 'Text 3',
                'heard_on' => '2026-12-04',
                'paused_minute' => 11,
                'finished' => true,
                'takeaway' => 'Notes for takeaway on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Kehillacast Shul',
                'reach' => 'desk1@jewish-podcast.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'rabbi',
                'place_name' => 'Kehillacast Shul',
                'reach' => 'desk2@jewish-podcast.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'gabbai',
                'place_name' => 'Kehillacast Shul',
                'reach' => 'desk3@jewish-podcast.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
    }
}
