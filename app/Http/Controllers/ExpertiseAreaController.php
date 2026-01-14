<?php

namespace App\Http\Controllers;

use App\Models\ExpertiseArea;
use Illuminate\Http\Request;

class ExpertiseAreaController extends Controller
{
    public function index()
    {
        return ExpertiseArea::all();
    }

    public function store(Request $request)
    {
        $expertise = ExpertiseArea::create($request->only(['name', 'slug', 'description']));
        return $expertise;
    }

    public function show(ExpertiseArea $expertiseArea)
    {
        return $expertiseArea->load('users');
    }

    public function update(Request $request, ExpertiseArea $expertiseArea)
    {
        $expertiseArea->update($request->only(['name', 'description']));
        return $expertiseArea;
    }

    public function destroy(ExpertiseArea $expertiseArea)
    {
        $expertiseArea->delete();
        return response()->noContent();
    }
}
