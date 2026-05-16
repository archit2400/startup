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
        
        $totalOpportunities = $opportunities->count();

        return view('startup.dashboard', compact('startupProfile', 'opportunities', 'totalOpportunities', 'totalApplications'));
    }
}
