<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExpertiseAreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\ExpertiseArea::firstOrCreate(
            ['slug' => 'demo-expertise'],
            ['name' => 'Demo Expertise']
        );
    }

}
