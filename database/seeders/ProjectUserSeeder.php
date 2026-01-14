<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = \App\Models\User::first();
        $project = \App\Models\Project::first();

        if ($user && $project) {
            $user->projects()->syncWithoutDetaching([
                $project->id => [
                    'role' => 'lead',
                    'assigned_at' => now(),
                ],
            ]);
        }
    }

}
