<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pitch;
use App\Models\Proposal;

class ProposalController extends Controller
{
    public function store(Request $request, Pitch $pitch)
    {
        $corporateProfile = $request->user()->corporateProfile;

        if (!$corporateProfile) {
            return redirect()->back()->with('error', 'You need a corporate profile to express interest.');
        }

        $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        // Check if already sent a proposal
        $existing = Proposal::where('pitch_id', $pitch->id)
            ->where('corporate_profile_id', $corporateProfile->id)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'You have already sent an expression of interest for this pitch.');
        }

        Proposal::create([
            'corporate_profile_id' => $corporateProfile->id,
            'pitch_id' => $pitch->id,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Expression of interest submitted successfully!');
    }

    public function accept(Request $request, Proposal $proposal)
    {
        $startupProfile = $request->user()->startupProfile;

        if (!$startupProfile || $proposal->pitch->startup_profile_id !== $startupProfile->id) {
            abort(403, 'Unauthorized action.');
        }

        $proposal->update(['status' => 'accepted']);

        return redirect()->back()->with('success', 'Proposal accepted successfully!');
    }

    public function decline(Request $request, Proposal $proposal)
    {
        $startupProfile = $request->user()->startupProfile;

        if (!$startupProfile || $proposal->pitch->startup_profile_id !== $startupProfile->id) {
            abort(403, 'Unauthorized action.');
        }

        $proposal->update(['status' => 'declined']);

        return redirect()->back()->with('success', 'Proposal declined successfully!');
    }
}
