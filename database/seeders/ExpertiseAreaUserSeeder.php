<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExpertiseAreaUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = \App\Models\User::first();
        $expertise = \App\Models\ExpertiseArea::first();

        if ($user && $expertise) {
            $user->expertiseAreas()->syncWithoutDetaching([
                $expertise->id => [
                    'proficiency_level' => 'expert',
                ],
            ]);
        }
    }

}
