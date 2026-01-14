<?php

namespace App\Http\Controllers;

use App\Models\KnowledgeItemDB as KnowledgeItem;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // User projects
        $projects = $user->projects;

        // Recently published knowledge items (latest 5)
        $recentKnowledgeItems = KnowledgeItem::where('status', 'published')
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('dashboard', compact('user', 'projects', 'recentKnowledgeItems'));
    }
}
