<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KnowledgeItemDB as KnowledgeItem;

class KnowledgeReviewController extends Controller
{
    public function pending()
    {
        return KnowledgeItem::where('status', 'pending_review')->get();
    }

    public function approve(KnowledgeItem $item)
    {
        $item->update([
            'status' => 'published',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'published_at' => now(),
        ]);

        return response()->json(['message' => 'Knowledge item approved']);
    }

    public function reject(Request $request, KnowledgeItem $item)
    {
        $item->update([
            'status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'rejection_reason' => $request->reason,
        ]);

        return response()->json(['message' => 'Knowledge item rejected']);
    }


}
