<?php

namespace App\Http\Controllers\Corporate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Application;

class ApplicationController extends Controller
{
    public function shortlist(Request $request, Application $application)
    {
        $corporateProfile = $request->user()->corporateProfile;

        if (!$corporateProfile || $application->opportunity->corporate_profile_id !== $corporateProfile->id) {
            abort(403, 'Unauthorized action.');
        }

        $application->update(['status' => 'shortlisted']);

        return redirect()->back()->with('success', 'Application shortlisted successfully!');
    }

    public function reject(Request $request, Application $application)
    {
        $corporateProfile = $request->user()->corporateProfile;

        if (!$corporateProfile || $application->opportunity->corporate_profile_id !== $corporateProfile->id) {
            abort(403, 'Unauthorized action.');
        }

        $application->update(['status' => 'rejected']);

        return redirect()->back()->with('success', 'Application rejected successfully!');
    }
}
