<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\RegionOffice;
use Illuminate\Http\Request;

class RegionOfficeController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();

        $regions = RegionOffice::query()
            ->when($q, fn($query) => $query->where('name', 'like', "%{$q}%"))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('regions.index', compact('regions', 'q'));
    }

    public function create()
    {
        return view('regions.form', [
            'regionOffice' => new RegionOffice(),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request)
    {
        if (!auth()->user()?->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255|unique:region_offices,name',
            'code' => 'required|string|max:50|unique:region_offices,code',
        ]);

        RegionOffice::create($data);

        return redirect()
            ->route('regions.index')
            ->with('success', 'Region added successfully.');
    }

    public function edit(RegionOffice $regionOffice)
    {
        return view('regions.form', [
            'regionOffice' => $regionOffice,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, RegionOffice $regionOffice)
    {
        if (!auth()->user()?->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255|unique:region_offices,name,' . $regionOffice->id,
        ]);

        $regionOffice->update($data);

        return redirect()
            ->route('regions.index')
            ->with('success', 'Region updated successfully.');
    }
}
