<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KnowledgeItemDB as KnowledgeItem;
use App\Models\User;
use App\Models\Project;
use App\Models\Tag;

class KnowledgeItemSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $projects = Project::all();
        $tags = Tag::all();

        // Seed multiple knowledge items
        foreach ([
            ['title' => 'ATM Dispute Resolution', 'summary' => 'Steps to handle ATM disputes efficiently.', 'status' => 'published', 'project_id' => 1],
            ['title' => 'Mobile Banking Best Practices', 'summary' => 'Security and UX guidelines.', 'status' => 'draft', 'project_id' => 2],
        ] as $itemData) {

            $project = $projects->find($itemData['project_id']);
            $creator = $users->random();
            $reviewer = $users->where('id', '!=', $creator->id)->random();

            $knowledgeItem = KnowledgeItem::create([
                'title' => $itemData['title'],
                'summary' => $itemData['summary'],
                'content' => $itemData['summary'], // Can be richer later
                'status' => $itemData['status'],
                'version' => 1,
                'created_by' => $creator->id,
                'reviewed_by' => $reviewer->id,
                'project_id' => $project->id,
                'client_id' => $project->client_id,
                'region_office_id' => $project->region_office_id,
                'submitted_at' => now(),
                'reviewed_at' => now(),
            ]);

            // Attach 1-2 random tags if available
            if ($tags->count()) {
                $knowledgeItem->tags()->attach($tags->random(rand(1, 2))->pluck('id')->toArray());
            }
        }
    }
}
