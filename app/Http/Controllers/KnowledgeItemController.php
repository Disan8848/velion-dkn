<?php

namespace App\Http\Controllers;

use App\Models\KnowledgeItemDB as KnowledgeItem;
use App\Models\Project;
use App\Models\Client;
use App\Models\RegionOffice;
use App\Models\RecommendationFeedback;
use Illuminate\Http\Request;
use App\Models\Tag;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Storage;

class KnowledgeItemController extends Controller
{
    /**
     * API: Get all knowledge items with role-based filtering (for AJAX)
     */
    public function index(Request $request)
    {
        try {
            $user = auth()->user();

            if (!$user) {
                return response()->json(['error' => 'User not authenticated'], 401);
            }

            $query = KnowledgeItem::query();

            if ($user->isAdmin()) {
                // Admins see everything - no filtering needed
            } elseif ($user->isConsultant()) {
                // Consultant sees:
                // - Their own drafts
                // - Their own rejected items
                // - Published items from assigned projects
                $assignedProjectIds = $user->projects->pluck('id')->toArray();

                $query->where(function ($q) use ($user, $assignedProjectIds) {
                    $q->where('created_by', $user->id) // their own drafts or rejected
                        ->orWhere(function ($q2) use ($assignedProjectIds) {
                            $q2->where('status', 'published')
                                ->whereIn('project_id', $assignedProjectIds);
                        });
                });
            } elseif ($user->isKnowledgeChampion()) {
                // Knowledge Champion sees:
                // - Pending review
                // - Published
                // - Their own drafts (if they create any)
                $query->where(function ($q) use ($user) {
                    $q->whereIn('status', ['pending_review', 'published'])
                        ->orWhere(function ($subQ) use ($user) {
                            $subQ->where('status', 'draft')
                                ->where('created_by', $user->id);
                        });
                });
            }

            // Apply search filters
            if ($request->filled('keyword') && $request->keyword != '') {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', '%' . $request->keyword . '%')
                        ->orWhere('summary', 'like', '%' . $request->keyword . '%');
                });
            }

            if ($request->filled('project_id') && $request->project_id != '') {
                $query->where('project_id', $request->project_id);
            }

            if ($request->filled('client_id') && $request->client_id != '') {
                $query->where('client_id', $request->client_id);
            }

            if ($request->filled('region_office_id') && $request->region_office_id != '') {
                $query->where('region_office_id', $request->region_office_id);
            }

            if ($request->filled('status') && $request->status != '') {
                $query->where('status', $request->status);
            }

            if ($request->filled('date_from') && $request->date_from != '') {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->filled('date_to') && $request->date_to != '') {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            $query->orderBy('created_at', 'desc');

            $items = $query->paginate(50);

            $items->load([
                'project:id,name',
                'client:id,name',
                'regionOffice:id,name',
                'tags:id,name',
                'creator:id,name'
            ]);

            $items->getCollection()->transform(function ($item) use ($user) {
                $item->can_edit = $user->isAdmin() ||
                    ($user->isConsultant() && $item->created_by === $user->id && $item->status === 'draft');
                return $item;
            });

            return response()->json($items);

        } catch (\Exception $e) {
            \Log::error('Knowledge Items Error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'error' => 'Failed to load knowledge items',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function edit(KnowledgeItem $knowledgeItem)
    {
        $knowledgeItem->load(['project', 'tags']);

        $projects = Project::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('knowledge-items.edit', [
            'item' => $knowledgeItem,
            'projects' => $projects,
            'tags' => $tags,
        ]);
    }

    public function update(Request $request, KnowledgeItem $knowledgeItem)
    {
        // 1️⃣ Authorization: only creator can edit
        if ($knowledgeItem->created_by !== auth()->id()) {
            abort(403, 'You are not allowed to update this item.');
        }

        // 2️⃣ Editable only in draft or rejected
        if (!in_array($knowledgeItem->status, ['draft', 'rejected'])) {
            return back()->withErrors('This version cannot be edited.');
        }

        // 3️⃣ Validation
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'required|string',
            'content' => 'nullable|string',
            'project_id' => 'required|exists:projects,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);


        // 4️⃣ File replacement (optional)
        if ($request->hasFile('file')) {

            // delete old file if exists
            if ($knowledgeItem->file_path && Storage::exists($knowledgeItem->file_path)) {
                Storage::delete($knowledgeItem->file_path);
            }

            $file = $request->file('file');

            $validated['file_path'] = $file->store('knowledge-files');
            $validated['file_type'] = $file->getClientMimeType();
            $validated['file_size'] = $file->getSize();
        }

        // 5️⃣ Status handling
        if ($request->action === 'submit') {
            $validated['status'] = 'pending_review';
            $validated['submitted_at'] = now();
            $validated['rejection_reason'] = null;
        } else {
            // Save as draft
            $validated['status'] = 'draft';
        }

        // 6️⃣ Update record
        $knowledgeItem->update($validated);

        if ($request->has('tags')) {
            $knowledgeItem->tags()->sync($request->tags);
        }


        // 7️⃣ Redirect
        return redirect()
            ->route('knowledge-items.indexView', $knowledgeItem->id)
            ->with('success', 'Knowledge item updated successfully.');
    }



    /**
     * API: Get filter options
     */
    public function getFilterOptions()
    {
        try {
            return response()->json([
                'projects' => Project::select('id', 'name')->orderBy('name')->get(),
                'clients' => Client::select('id', 'name')->orderBy('name')->get(),
                'regions' => RegionOffice::select('id', 'name')->orderBy('name')->get(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Filter Options Error: ' . $e->getMessage());

            return response()->json([
                'projects' => [],
                'clients' => [],
                'regions' => [],
            ], 500);
        }
    }

    /**
     * Web: Show the knowledge items list page (Blade view)
     */
    public function indexView()
    {
        $user = auth()->user();

        // Get only projects assigned to this user if consultant
        if ($user->isConsultant()) {
            $projects = $user->projects()->select('id', 'name')->get();
        } else {
            $projects = \App\Models\Project::select('id', 'name')->get();
        }

        $regions = \App\Models\RegionOffice::select('id', 'name')->get();

        return view('knowledge-items.index', compact('projects', 'regions'));
    }


    /**
     * Web: Show single knowledge item (for recommendations)
     */
    public function show(KnowledgeItem $knowledgeItem)
    {
        $knowledgeItem->load(['project', 'creator']);

        $userFeedback = RecommendationFeedback::where('user_id', auth()->id())
            ->where('knowledge_item_id', $knowledgeItem->id)
            ->value('type');

        return view('knowledge-items.view', [
            'item' => $knowledgeItem,
            'feedback' => $userFeedback,
        ]);
    }


    /**
     * Submit feedback for knowledge item
     */
    public function submitFeedback(Request $request, KnowledgeItem $knowledgeItem)
    {
        $request->validate([
            'type' => 'required|in:useful,not_relevant',
        ]);

        $feedback = RecommendationFeedback::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'knowledge_item_id' => $knowledgeItem->id,
            ],
            [
                'type' => $request->type,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Feedback submitted successfully',
            'feedback_type' => $feedback->type,
        ]);
    }

    /**
     * Submit knowledge item for review
     */
    public function submit(KnowledgeItem $knowledgeItem)
    {
        // Check authorization
        $this->authorize('submit', $knowledgeItem);

        // Validate workflow transition
        if (!$knowledgeItem->canTransitionTo(KnowledgeItem::STATUS_PENDING)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid workflow transition. Item cannot be submitted for review.',
            ], 422);
        }

        // Update status
        $knowledgeItem->update([
            'status' => 'pending_review',
            'submitted_at' => now(),
        ]);

        // Log audit
        try {
            $knowledgeItem->logAudit('submitted', auth()->user(), 'Knowledge item submitted for review');
        } catch (\Exception $e) {
            \Log::error('Failed to log audit for knowledge item submission: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Knowledge item submitted for review',
            'item' => $knowledgeItem->fresh(),
        ]);
    }

    /**
     * Approve knowledge item (Knowledge Champion only)
     */
    // public function approve(KnowledgeItem $knowledgeItem)
    // {
    //     // Check if user is Knowledge Champion
    //     if (!auth()->user()->isKnowledgeChampion() && !auth()->user()->isAdmin()) {
    //         return response()->json([
    //             'error' => 'Unauthorized. Only Knowledge Champions can approve items.'
    //         ], 403);
    //     }

    //     $knowledgeItem->update([
    //         'status' => 'published',
    //         'published_at' => now(),
    //         'reviewed_by' => auth()->id(),
    //     ]);

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Knowledge item approved and published',
    //         'item' => $knowledgeItem,
    //     ]);
    // }

    // /**
    //  * Reject knowledge item (Knowledge Champion only)
    //  */
    // public function reject(Request $request, KnowledgeItem $knowledgeItem)
    // {
    //     // Check if user is Knowledge Champion
    //     if (!auth()->user()->isKnowledgeChampion() && !auth()->user()->isAdmin()) {
    //         return response()->json([
    //             'error' => 'Unauthorized. Only Knowledge Champions can reject items.'
    //         ], 403);
    //     }

    //     $request->validate([
    //         'rejection_reason' => 'required|string|max:500',
    //     ]);

    //     $knowledgeItem->update([
    //         'status' => 'draft',
    //         'rejection_reason' => $request->rejection_reason,
    //         'reviewed_by' => auth()->id(),
    //     ]);

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Knowledge item rejected and returned to draft',
    //         'item' => $knowledgeItem,
    //     ]);
    // }

    /**
     * Restore soft-deleted knowledge item
     */
    public function restore($id)
    {
        $knowledgeItem = KnowledgeItem::withTrashed()->findOrFail($id);
        $knowledgeItem->restore();

        return response()->json([
            'success' => true,
            'message' => 'Knowledge item restored successfully',
        ]);
    }

    /**
     * Delete knowledge item (soft delete)
     */
    public function destroy($id)
    {
        $knowledgeItem = KnowledgeItem::findOrFail($id);

        // Check permissions
        $user = auth()->user();
        if (!$user->isAdmin() && $knowledgeItem->created_by !== $user->id) {
            return response()->json([
                'error' => 'Unauthorized. You can only delete your own items.'
            ], 403);
        }

        if ($knowledgeItem->status !== 'draft') {
            return response()->json([
                'error' => 'Only draft items can be deleted.'
            ], 403);
        }

        $knowledgeItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Knowledge item deleted successfully',
        ]);
    }
    public function create()
    {
        // Fetch projects and tags to populate dropdowns/checkboxes
        $projects = Project::all();
        $tags = Tag::all();

        return view('knowledge-items.create', compact('projects', 'tags'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'content' => 'nullable|string',
            'project_id' => 'required|exists:projects,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,txt|max:10240', // optional file validation
        ]);

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $data['file_path'] = $file->store('knowledge-files', 'public');
            $data['file_type'] = $file->getClientMimeType();
            $data['file_size'] = $file->getSize();
        }

        $data['status'] = 'draft';
        $data['created_by'] = auth()->id();

        $knowledgeItem = KnowledgeItem::create($data);

        // Attach tags if any
        if (isset($data['tags'])) {
            $knowledgeItem->tags()->sync($data['tags']);
        }

        //  Log creation
        AuditLog::create([
            'knowledge_item_id' => $knowledgeItem->id,
            'audited_by' => auth()->id(),
            'action' => 'commented',
            'comment' => 'Knowledge item created (draft).',
        ]);

        return redirect()->route('knowledge-items.indexView')
            ->with('success', 'Knowledge Item created successfully.');
    }

    public function audit_logs(Request $request)
    {
        $logs = AuditLog::query()
            ->with(['knowledgeItem:id,title', 'auditor:id,name,email'])
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = $request->q;
                $q->where(function ($qq) use ($term) {
                    $qq->where('action', 'like', "%{$term}%")
                        ->orWhere('comment', 'like', "%{$term}%");
                })
                    ->orWhereHas('knowledgeItem', function ($k) use ($term) {
                        $k->where('title', 'like', "%{$term}%");
                    })
                    ->orWhereHas('auditor', function ($u) use ($term) {
                        $u->where('name', 'like', "%{$term}%")
                            ->orWhere('email', 'like', "%{$term}%");
                    });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('knowledge-items.audit_logs', compact('logs'));
    }

}