<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegionOfficeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('region_offices')->insert([
            ['name' => 'Kathmandu Office', 'code' => 'KTM'],
            ['name' => 'Pokhara Office', 'code' => 'PKR'],
        ]);
    }

}
