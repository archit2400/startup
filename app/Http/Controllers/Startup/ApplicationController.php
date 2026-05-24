<?php

namespace App\Http\Controllers\Startup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Opportunity;
use App\Models\Application;

class ApplicationController extends Controller
{
    public function store(Request $request, Opportunity $opportunity)
    {
        $request->validate([
            'applicant_name' => 'required|string|max:255',
            'proposal' => 'required|string|max:2000',
            'github_link' => 'nullable|url|max:255',
            'attachment' => 'nullable|file|mimes:pdf,ppt,pptx,doc,docx|max:10240', // 10MB max
        ]);

        $startupProfile = $request->user()->startupProfile;

        if (!$startupProfile) {
            return redirect()->back()->with('error', 'You need a startup profile to apply.');
        }

        // Check if already applied
        $existingApplication = Application::where('opportunity_id', $opportunity->id)
            ->where('startup_profile_id', $startupProfile->id)
            ->first();

        if ($existingApplication) {
            return redirect()->back()->with('error', 'You have already applied to this opportunity.');
        }

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('attachments', 'public');
        }

        Application::create([
            'opportunity_id' => $opportunity->id,
            'startup_profile_id' => $startupProfile->id,
            'applicant_name' => $request->applicant_name,
            'proposal' => $request->proposal,
            'github_link' => $request->github_link,
            'attachment_path' => $attachmentPath,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Application submitted successfully!');
    }
}
