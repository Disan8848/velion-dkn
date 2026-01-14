<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */


    public function run(): void
    {
        DB::table('projects')->insert([
            [
                'name' => 'Core Banking Upgrade',
                'code' => 'CBU-001',
                'client_id' => 1,
                'region_office_id' => 1
            ],
            [
                'name' => 'Mobile App Revamp',
                'code' => 'MAR-002',
                'client_id' => 2,
                'region_office_id' => 2
            ]
        ]);
    }
}
