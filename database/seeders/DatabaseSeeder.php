<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RegionOfficeSeeder::class,        // 1️⃣ base lookup
            UserSeeder::class,                // 2️⃣ users
            ClientSeeder::class,              // 3️⃣ clients (needs region)
            ProjectSeeder::class,             // 4️⃣ projects (needs client + region)
            ExpertiseAreaSeeder::class,       // 5️⃣ expertise master
            ProjectUserSeeder::class,         // 6️⃣ user ↔ project
            ExpertiseAreaUserSeeder::class,   // 7️⃣ user ↔ expertise
            TagSeeder::class,              // MUST come before KnowledgeItemSeeder
            KnowledgeItemSeeder::class,
        ]);
    }

}
