<?php

namespace App\Http\Controllers;


use App\Models\Project;

use App\Models\RegionOffice;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $status = $request->string('status')->toString();
        $regionId = $request->integer('region_office_id');

        $projects = Project::query()
            ->with(['regionOffice:id,name'])
            ->when(
                $q,
                fn($query) =>
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('code', 'like', "%{$q}%")
            )
            ->when($status !== '', fn($query) => $query->where('status', $status))
            ->when($regionId, fn($query) => $query->where('region_office_id', $regionId))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $regions = RegionOffice::select('id', 'name')->orderBy('name')->get();

        return view('projects.index', compact(
            'projects',
            'q',
            'status',
            'regionId',
            'regions'
        ));
    }

    public function create()
    {
        return view('projects.form', [
            'project' => new Project(),
            'regions' => RegionOffice::select('id', 'name')->orderBy('name')->get(),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $data = $request->validate([
            'name' => 'required|string|max:255|unique:projects,name',
            'code' => 'required|string|max:50|unique:projects,code',
            'region_office_id' => 'required|exists:region_offices,id',
            'start_date' => 'nullable|date',
            'status' => 'required|in:active,inactive,on_hold',
        ]);

        Project::create($data);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project / Client added successfully.');
    }

    public function edit(Project $project)
    {
        return view('projects.form', [
            'project' => $project,
            'regions' => RegionOffice::select('id', 'name')->orderBy('name')->get(),
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, Project $project)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $data = $request->validate([
            'name' => 'required|string|max:255|unique:projects,name,' . $project->id,
            'code' => 'nullable|string|max:50|unique:projects,code,' . $project->id,
            'region_office_id' => 'required|exists:region_offices,id',
            'start_date' => 'nullable|date',
            'status' => 'required|in:active,inactive,on_hold',
        ]);

        $project->update($data);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project / Client updated successfully.');
    }
}
