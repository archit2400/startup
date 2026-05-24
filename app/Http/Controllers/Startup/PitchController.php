<?php

namespace App\Http\Controllers\Startup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pitch;

class PitchController extends Controller
{
    public function index(Request $request)
    {
        $startupProfile = $request->user()->startupProfile;

        if (!$startupProfile) {
            return redirect()->route('startup.profile.edit')->with('error', 'Please complete your startup profile first.');
        }

        $pitches = $startupProfile->pitches()->latest()->get();
        return view('startup.pitches.index', compact('pitches'));
    }

    public function create(Request $request)
    {
        $startupProfile = $request->user()->startupProfile;

        if (!$startupProfile) {
            return redirect()->route('startup.profile.edit')->with('error', 'Please complete your startup profile first.');
        }

        return view('startup.pitches.create');
    }

    public function store(Request $request)
    {
        $startupProfile = $request->user()->startupProfile;

        if (!$startupProfile) {
            return redirect()->route('startup.profile.edit')->with('error', 'Please complete your startup profile first.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'industry' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'funding_needed' => 'nullable|string|max:255',
            'problem_solved' => 'nullable|string|max:5000',
            'target_audience' => 'nullable|string|max:255',
            'pitch_deck' => 'nullable|file|mimes:pdf,ppt,pptx,doc,docx|max:10240', // 10MB max
        ]);

        $data = $request->only([
            'title', 'industry', 'description', 'funding_needed', 'problem_solved', 'target_audience'
        ]);

        if ($request->hasFile('pitch_deck')) {
            $data['pitch_deck'] = $request->file('pitch_deck')->store('pitch_decks', 'public');
        }

        $startupProfile->pitches()->create($data);

        return redirect()->route('startup.pitches.index')->with('success', 'Pitch created successfully!');
    }

    public function edit(Request $request, Pitch $pitch)
    {
        $startupProfile = $request->user()->startupProfile;

        if (!$startupProfile || $pitch->startup_profile_id !== $startupProfile->id) {
            abort(403, 'Unauthorized action.');
        }

        return view('startup.pitches.edit', compact('pitch'));
    }

    public function update(Request $request, Pitch $pitch)
    {
        $startupProfile = $request->user()->startupProfile;

        if (!$startupProfile || $pitch->startup_profile_id !== $startupProfile->id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'industry' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'funding_needed' => 'nullable|string|max:255',
            'problem_solved' => 'nullable|string|max:5000',
            'target_audience' => 'nullable|string|max:255',
            'pitch_deck' => 'nullable|file|mimes:pdf,ppt,pptx,doc,docx|max:10240', // 10MB max
        ]);

        $data = $request->only([
            'title', 'industry', 'description', 'funding_needed', 'problem_solved', 'target_audience'
        ]);

        if ($request->hasFile('pitch_deck')) {
            $data['pitch_deck'] = $request->file('pitch_deck')->store('pitch_decks', 'public');
        }

        $pitch->update($data);

        return redirect()->route('startup.pitches.index')->with('success', 'Pitch updated successfully!');
    }

    public function destroy(Request $request, Pitch $pitch)
    {
        $startupProfile = $request->user()->startupProfile;

        if (!$startupProfile || $pitch->startup_profile_id !== $startupProfile->id) {
            abort(403, 'Unauthorized action.');
        }

        $pitch->delete();

        return redirect()->route('startup.pitches.index')->with('success', 'Pitch deleted successfully!');
    }
}
