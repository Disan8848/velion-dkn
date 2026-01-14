<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KnowledgeItemDB as KnowledgeItem;
use Illuminate\Support\Facades\Auth;

class KnowledgeItemWorkflowController extends Controller
{
    /**
     * Draft → Pending Review
     * Consultant submits item for review
     */
    public function submit(KnowledgeItem $knowledgeItem)
    {
        $this->authorize('submit', $knowledgeItem);

        abort_unless(
            $knowledgeItem->canTransitionTo(KnowledgeItem::STATUS_PENDING),
            422,
            'Invalid workflow transition'
        );

        $knowledgeItem->update([
            'status' => KnowledgeItem::STATUS_PENDING,
            'submitted_at' => now(),
        ]);

        $knowledgeItem->logAudit('submitted', auth()->user());

        return back()->with('success', 'Knowledge item submitted for review');
    }

    /**
     * Pending Review → Published
     * Knowledge Champion approves item
     */
    public function publish(KnowledgeItem $knowledgeItem)
    {
        $this->authorize('publish', $knowledgeItem);

        // Ensure the workflow allows publishing
        abort_unless(
            $knowledgeItem->canTransitionTo(KnowledgeItem::STATUS_PUBLISHED),
            422,
            'Invalid workflow transition'
        );

        \DB::transaction(function () use ($knowledgeItem) {

            // 1. Unpublish older versions (same parent or self if parent_id is null)
            $parentId = $knowledgeItem->parent_id ?? $knowledgeItem->id;

            KnowledgeItem::where(function ($query) use ($parentId) {
                $query->where('id', $parentId)
                    ->orWhere('parent_id', $parentId);
            })
                ->where('status', KnowledgeItem::STATUS_PUBLISHED)
                ->update([
                    'status' => KnowledgeItem::STATUS_ARCHIVED, // mark old versions as archived
                ]);

            // 2. Publish current version
            $knowledgeItem->update([
                'status' => KnowledgeItem::STATUS_PUBLISHED,
                'published_at' => now(),
                'reviewed_at' => now(),
                'reviewed_by' => auth()->id(),
            ]);

            // 3. Log audit
            $knowledgeItem->logAudit('published', auth()->user());
        });

        // ✅ Return JSON for JS instead of redirect
        return response()->json([
            'success' => true,
            'message' => 'Knowledge item published successfully',
            'item' => $knowledgeItem->fresh() // return the latest state
        ]);
    }



    /**
     * Pending Review → Rejected
     * Knowledge Champion rejects item
     */
    public function reject(Request $request, KnowledgeItem $knowledgeItem)
    {
        $this->authorize('review', $knowledgeItem);

        abort_unless(
            $knowledgeItem->canTransitionTo(KnowledgeItem::STATUS_REJECTED),
            422,
            'Invalid workflow transition'
        );

        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $knowledgeItem->update([
            'status' => KnowledgeItem::STATUS_REJECTED,
            'rejection_reason' => $request->rejection_reason,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        $knowledgeItem->logAudit(
            'rejected',
            auth()->user(),
            $request->rejection_reason
        );

        return back()->with('success', 'Knowledge item rejected');
    }

    /**
     * Published → Archived
     * Governance Council action
     */
    public function archive(KnowledgeItem $knowledgeItem)
    {
        $this->authorize('archive', $knowledgeItem);

        abort_unless(
            $knowledgeItem->canTransitionTo(KnowledgeItem::STATUS_ARCHIVED),
            422,
            'Invalid workflow transition'
        );

        $knowledgeItem->update([
            'status' => KnowledgeItem::STATUS_ARCHIVED,
        ]);

        $knowledgeItem->logAudit(
            'archived',
            auth()->user(),
            'Archived by Governance Council'
        );

        return back()->with('success', 'Knowledge item archived');
    }

    public function newVersion(KnowledgeItem $knowledgeItem)
    {
        try {
            // Determine root parent
            $parentId = $knowledgeItem->parent_id ?? $knowledgeItem->id;

            // Find latest version number
            $latestVersion = KnowledgeItem::where('id', $parentId)
                ->orWhere('parent_id', $parentId)
                ->orderByDesc('version')
                ->first();

            $nextVersion = $latestVersion ? $latestVersion->version + 1 : 1;

            // Clone the record
            $newVersion = $knowledgeItem->replicate();

            // REQUIRED fields
            $newVersion->parent_id = $parentId;
            $newVersion->version = $nextVersion;
            $newVersion->status = 'draft';
            $newVersion->audit_status = 'pending';
            $newVersion->published_at = null;
            $newVersion->submitted_at = null;
            $newVersion->reviewed_at = null;
            $newVersion->reviewed_by = null;

            $newVersion->created_by = auth()->id();

            $newVersion->save();

            return redirect()->route('knowledge-items.edit', $newVersion->id)
                ->with('success', 'New version created. You are now editing the draft.');

        } catch (\Throwable $e) {
            \Log::error('Version creation failed', [
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Failed to create new version.');
        }
    }



    /**
     * Show all versions of a knowledge item
     */
    public function versions(KnowledgeItem $knowledgeItem)
    {
        $parentId = $knowledgeItem->parent_id ?? $knowledgeItem->id;

        $versions = KnowledgeItem::where('id', $parentId)
            ->orWhere('parent_id', $parentId)
            ->orderBy('version', 'desc')
            ->get();

        return view('knowledge-items.versions', compact('versions'));
    }
}
