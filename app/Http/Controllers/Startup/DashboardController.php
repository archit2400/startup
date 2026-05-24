<?php

namespace App\Http\Controllers\Startup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Opportunity;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $startupProfile = $request->user()->startupProfile;
        
        // Fetch all active opportunities, eager loading the corporate profile so we can show the company name
        $opportunities = Opportunity::with('corporateProfile.user')->latest()->get();
        
        // Count how many applications the current startup has submitted
        $totalApplications = $startupProfile ? $startupProfile->applications()->count() : 0;
        
        $appliedOpportunityIds = $startupProfile ? $startupProfile->applications()->pluck('opportunity_id')->toArray() : [];

        $totalOpportunities = $opportunities->count();

        $pitches = $startupProfile ? $startupProfile->pitches()->latest()->get() : collect();
        $totalPitches = $pitches->count();

        $receivedProposals = collect();
        if ($startupProfile && $totalPitches > 0) {
            $receivedProposals = \App\Models\Proposal::whereIn('pitch_id', $pitches->pluck('id'))
                ->with(['pitch', 'corporateProfile.user'])
                ->latest()
                ->get();
        }

        // Fetch startup's submitted applications to check their status (Shortlisted, Rejected, Pending)
        $myApplications = collect();
        if ($startupProfile) {
            $myApplications = $startupProfile->applications()
                ->with(['opportunity.corporateProfile.user'])
                ->latest()
                ->get();
        }

        return view('startup.dashboard', compact(
            'startupProfile', 'opportunities', 'totalOpportunities', 
            'totalApplications', 'appliedOpportunityIds', 
            'pitches', 'totalPitches', 'receivedProposals', 'myApplications'
        ));
    }
}
