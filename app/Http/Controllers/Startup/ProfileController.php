<?php

namespace App\Http\Controllers\Startup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StartupProfile;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $startupProfile = $request->user()->startupProfile ?? new StartupProfile();
        return view('startup.profile.edit', compact('startupProfile'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'startup_name' => 'required|string|max:255',
            'industry' => 'required|string|max:255',
            'funding_stage' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'website' => 'nullable|url|max:255',
            'location' => 'required|string|max:255',
            'team_size' => 'required|integer|min:1',
            'technologies_used' => 'nullable|string|max:1000',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048', // 2MB max
            'pitch_deck' => 'nullable|file|mimes:pdf,ppt,pptx,doc,docx|max:10240', // 10MB max
        ]);

        $user = $request->user();
        $startupProfile = $user->startupProfile ?? new StartupProfile(['user_id' => $user->id]);

        $data = $request->only([
            'startup_name', 'industry', 'funding_stage', 'description',
            'website', 'location', 'team_size', 'technologies_used'
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        if ($request->hasFile('pitch_deck')) {
            $data['pitch_deck'] = $request->file('pitch_deck')->store('pitch_decks', 'public');
        }

        $user->startupProfile()->updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return redirect()->route('startup.dashboard')->with('success', 'Profile updated successfully!');
    }
}
