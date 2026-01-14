<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            'ATM',
            'Mobile Banking',
            'Security',
            'Compliance',
            'UX',
            'Best Practices'
        ];

        foreach ($tags as $tag) {
            Tag::firstOrCreate([
                'name' => $tag,
                'slug' => strtolower(str_replace(' ', '-', $tag)),
            ]);
        }
    }
}
