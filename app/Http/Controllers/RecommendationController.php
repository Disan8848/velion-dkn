<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // ✅ Add this
use App\Models\KnowledgeItem;
use App\Models\RecommendationFeedback;

class RecommendationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'consultant') {
            return response()->json([]);
        }

        $projectIds = $user->projects->pluck('id')->toArray();

        $items = KnowledgeItem::whereIn('project_id', $projectIds)
            ->where('status', 'published')
            ->with([
                'recommendationFeedback' => function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                }
            ])
            ->orderBy('published_at', 'desc')
            ->get(['id', 'title', 'summary']);

        $items = $items->map(function ($item) {
            $feedback = $item->recommendationFeedback->first();
            return [
                'id' => $item->id,
                'title' => $item->title,
                'summary' => $item->summary,
                'feedbackGiven' => $feedback ? true : false,
                'feedbackType' => $feedback?->type,
            ];
        });

        return response()->json($items);
    }




    // public function feedback(Request $request, $id)
    // {
    //     $request->validate([
    //         'type' => 'required|in:useful,not_relevant'
    //     ]);

    //     $user = auth()->user();

    //     // Update or create feedback for this recommendation by this user
    //     $feedback = RecommendationFeedback::updateOrCreate(
    //         [
    //             'user_id' => $user->id,
    //             'recommendation_id' => $id, // this links directly to the recommendation
    //         ],
    //         [
    //             'type' => $request->type
    //         ]
    //     );

    //     return response()->json(['message' => 'Feedback saved!']);
    // }



}
