<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Project;
use App\Models\ExpertiseArea;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::table('users')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);


        // Create 5 random users
        $users = User::factory(5)->create();

        // Get all projects (or select some)
        $projects = Project::all();
        // Get all expertise areas
        $expertiseAreas = ExpertiseArea::all();

        /// Assign all projects to admin as lead
        foreach ($projects as $project) {
            $admin->projects()->syncWithoutDetaching([
                $project->id => [
                    'role' => 'lead',
                    'assigned_at' => now(),
                ]
            ]);
        }

        // Assign random projects and expertise to other users
        foreach ($users as $user) {
            // Assign 1-3 random projects if projects exist
            if ($projects->isNotEmpty()) {
                $numProjects = rand(1, min(3, $projects->count()));
                $randomProjects = $projects->random($numProjects);
                foreach ($randomProjects as $project) {
                    $user->projects()->syncWithoutDetaching([
                        $project->id => [
                            'role' => 'member',
                            'assigned_at' => now(),
                        ]
                    ]);
                }
            }

            // Assign 1-2 random expertise areas if any exist
            if ($expertiseAreas->isNotEmpty()) {
                $numExpertise = rand(1, min(2, $expertiseAreas->count()));
                $randomExpertise = $expertiseAreas->random($numExpertise);
                foreach ($randomExpertise as $exp) {
                    $user->expertiseAreas()->syncWithoutDetaching([
                        $exp->id => [
                            'proficiency_level' => ['beginner', 'intermediate', 'expert'][rand(0, 2)],
                        ]
                    ]);
                }
            }
        }

        // Optional: feedback in console
        $this->command->info('Users seeded successfully!');

    }
}
