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
        $totalApplications = $opportunities->sum('applications_count');
        $totalOpportunities = $opportunities->count();

        return view('corporate.dashboard', compact('corporateProfile', 'opportunities', 'totalOpportunities', 'totalApplications'));
    }
}
