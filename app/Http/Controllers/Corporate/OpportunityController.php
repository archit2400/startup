<?php

namespace App\Http\Controllers\Corporate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Opportunity;

class OpportunityController extends Controller
{
    public function create()
    {
        return view('corporate.opportunities.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'industry' => 'required|string|max:255',
            'budget' => 'nullable|string|max:255',
            'deadline' => 'required|date',
            'requirements' => 'nullable|string',
            'description' => 'required|string',
        ]);

        $corporateProfile = $request->user()->corporateProfile;
        
        $corporateProfile->opportunities()->create([
            'title' => $request->title,
            'industry' => $request->industry,
            'budget' => $request->budget,
            'deadline' => $request->deadline,
            'requirements' => $request->requirements,
            'description' => $request->description,
        ]);

        return redirect()->route('corporate.dashboard')->with('success', 'Innovation Challenge posted successfully!');
    }

    public function show(Opportunity $opportunity)
    {
        // Ensure this opportunity belongs to the current corporate user
        $corporateProfile = request()->user()->corporateProfile;
        if ($opportunity->corporate_profile_id !== $corporateProfile->id) {
            abort(403);
        }

        // Load applications with startup profiles
        $applications = $opportunity->applications()->with('startupProfile.user')->latest()->get();

        return view('corporate.opportunities.show', compact('opportunity', 'applications'));
    }
}
