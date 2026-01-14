<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RegionOffice;
use App\Models\Project;
use App\Models\ExpertiseArea;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Eager load projects and expertise areas
        $users = User::with(['projects', 'expertiseAreas', 'regionOffice'])->get();

        return view('users.index', compact('users'));
    }

    // Show single user (optional, can redirect to edit view)
    public function show(User $user)
    {
        return view('users.show', [
            'user' => $user->load(['regionOffice', 'projects']),
        ]);
    }



    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|string',
            'employee_id' => 'required|string|unique:users',
            'region_office_id' => 'nullable|exists:region_offices,id',
            'is_active' => 'required|boolean'
        ]);

        $data['password'] = bcrypt($data['password']);

        User::create($data);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }



    public function create()
    {
        return view('users.form', [
            'user' => new User(),
            'regions' => RegionOffice::all(),
            'mode' => 'create',
        ]);
    }

    public function edit(User $user)
    {
        $regions = RegionOffice::all();
        $projects = Project::all();

        return view('users.edit', compact('user', 'regions', 'projects'));
    }


    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'role' => 'required|string',
            'employee_id' => 'required|string|unique:users,employee_id,' . $user->id,
            'region_office_id' => 'nullable|exists:region_offices,id',
            'is_active' => 'nullable|boolean',
            'projects' => 'nullable|array',
            'projects.*' => 'exists:projects,id',
        ]);

        // checkbox fix
        $data['is_active'] = $request->has('is_active');

        // password handling
        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        // sync projects with pivot data
        if ($request->has('projects')) {
            $projects = $request->projects;
            $syncData = [];
            
            foreach ($projects as $projectId) {
                $syncData[$projectId] = [
                    'assigned_at' => now(),
                    'role' => 'member', // default role
                ];
            }
            
            $user->projects()->sync($syncData);
        } else {
            $user->projects()->sync([]);
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'User updated successfully.');
    }


    public function assignProjects(Request $request, User $user)
    {
        // Validate request
        $request->validate([
            'projects' => 'required|array',
            'projects.*.id' => 'required|exists:projects,id',
            'projects.*.role' => 'nullable|string'
        ]);

        $syncData = [];
        foreach ($request->projects as $proj) {
            $syncData[$proj['id']] = [
                'role' => $proj['role'] ?? 'member',
                'assigned_at' => now(),
            ];
        }

        $user->projects()->syncWithoutDetaching($syncData);

        return response()->json([
            'message' => 'Projects assigned successfully',
            'projects' => $user->projects,
        ], 200);
    }


    public function assignExpertise(Request $request, User $user)
    {
        $user->expertiseAreas()->syncWithoutDetaching([
            $request->expertise_area_id => ['proficiency_level' => $request->proficiency_level ?? 'intermediate']
        ]);
        return $user->expertiseAreas;
    }

    public function getProjects(User $user)
    {
        return response()->json([
            'message' => 'User projects retrieved successfully',
            'projects' => $user->projects
        ], 200);
    }
}
