<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\StartupProfile;
use App\Models\CorporateProfile;
use App\Models\Opportunity;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalStartups = StartupProfile::count();
        $totalCorporates = CorporateProfile::count();
        $totalOpportunities = Opportunity::count();

        // Get the latest 5 users who registered
        $recentUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalStartups',
            'totalCorporates',
            'totalOpportunities',
            'recentUsers'
        ));
    }
}
