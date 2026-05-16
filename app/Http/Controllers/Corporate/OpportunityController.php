<?php

namespace App\Http\Controllers\Corporate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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
}
