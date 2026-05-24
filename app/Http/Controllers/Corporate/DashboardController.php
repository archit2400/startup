<?php

namespace App\Http\Controllers\Corporate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $corporateProfile = $request->user()->corporateProfile;
        
        $opportunities = $corporateProfile ? $corporateProfile->opportunities()->withCount('applications')->latest()->get() : collect();
        $totalOpportunities = $opportunities->count();
        $totalApplications = $opportunities->sum('applications_count');

        // Load all active startup pitches for the Innovation Hub
        $pitches = \App\Models\Pitch::with('startupProfile.user')->latest()->get();

        // Load proposals sent by this corporate
        $sentProposals = $corporateProfile ? $corporateProfile->proposals()->with('pitch.startupProfile.user')->latest()->get() : collect();

        // Load applications received for corporate's challenges
        $receivedApplications = collect();
        if ($corporateProfile && $totalOpportunities > 0) {
            $receivedApplications = \App\Models\Application::whereIn('opportunity_id', $opportunities->pluck('id'))
                ->with(['opportunity', 'startupProfile.user'])
                ->latest()
                ->get();
        }

        return view('corporate.dashboard', compact(
            'corporateProfile', 'opportunities', 'totalOpportunities', 
            'totalApplications', 'pitches', 'sentProposals', 'receivedApplications'
        ));
    }
}
