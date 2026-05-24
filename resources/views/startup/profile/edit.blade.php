<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Startup Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-8">
                    <div class="mb-6 flex justify-between items-center">
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Profile Information</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Keep your startup's profile details fresh to attract more corporate interest.</p>
                        </div>
                        <a href="{{ route('startup.dashboard') }}" class="px-4 py-2 text-sm font-semibold bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition flex items-center gap-2">
                            &larr; Back
                        </a>
                    </div>

                    @if ($errors->any())
                        <div class="bg-red-50 dark:bg-red-900/30 border-l-4 border-red-500 p-4 mb-6 rounded-lg">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-red-800 dark:text-red-300">
                                        There were some issues with your submission. Please check below.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('startup.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Startup Name -->
                            <div>
                                <label for="startup_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Startup Name</label>
                                <input type="text" name="startup_name" id="startup_name" value="{{ old('startup_name', $startupProfile->startup_name ?? '') }}" class="shadow-sm focus:ring-purple-500 focus:border-purple-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white" required>
                                @error('startup_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Industry -->
                            <div>
                                <label for="industry" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Industry</label>
                                <select name="industry" id="industry" class="shadow-sm focus:ring-purple-500 focus:border-purple-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white" required>
                                    <option value="">Select Industry</option>
                                    @foreach(['Technology', 'Healthcare', 'Logistics', 'Finance', 'Energy', 'Education', 'Agriculture', 'Other'] as $ind)
                                        <option value="{{ $ind }}" {{ old('industry', $startupProfile->industry ?? '') == $ind ? 'selected' : '' }}>{{ $ind }}</option>
                                    @endforeach
                                </select>
                                @error('industry')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Funding Stage -->
                            <div>
                                <label for="funding_stage" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Funding Stage</label>
                                <select name="funding_stage" id="funding_stage" class="shadow-sm focus:ring-purple-500 focus:border-purple-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white" required>
                                    <option value="">Select Funding Stage</option>
                                    @foreach(['Pre-seed', 'Seed', 'Series A', 'Series B', 'Series C+', 'Bootstrapped'] as $stage)
                                        <option value="{{ $stage }}" {{ old('funding_stage', $startupProfile->funding_stage ?? '') == $stage ? 'selected' : '' }}>{{ $stage }}</option>
                                    @endforeach
                                </select>
                                @error('funding_stage')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Location -->
                            <div>
                                <label for="location" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Location</label>
                                <input type="text" name="location" id="location" value="{{ old('location', $startupProfile->location ?? '') }}" placeholder="e.g., San Francisco, CA" class="shadow-sm focus:ring-purple-500 focus:border-purple-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white" required>
                                @error('location')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Team Size -->
                            <div>
                                <label for="team_size" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Team Size</label>
                                <input type="number" name="team_size" id="team_size" value="{{ old('team_size', $startupProfile->team_size ?? 1) }}" min="1" class="shadow-sm focus:ring-purple-500 focus:border-purple-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white" required>
                                @error('team_size')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Website -->
                            <div>
                                <label for="website" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Website URL</label>
                                <input type="url" name="website" id="website" value="{{ old('website', $startupProfile->website ?? '') }}" placeholder="https://example.com" class="shadow-sm focus:ring-purple-500 focus:border-purple-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                @error('website')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Company Description</label>
                            <textarea name="description" id="description" rows="5" class="shadow-sm focus:ring-purple-500 focus:border-purple-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white" required placeholder="Introduce your startup, vision, and core products...">{{ old('description', $startupProfile->description ?? '') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Technologies Used -->
                        <div>
                            <label for="technologies_used" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Technologies Used (Comma separated)</label>
                            <input type="text" name="technologies_used" id="technologies_used" value="{{ old('technologies_used', $startupProfile->technologies_used ?? '') }}" placeholder="React, Laravel, TailwindCSS, AWS, Docker" class="shadow-sm focus:ring-purple-500 focus:border-purple-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            @error('technologies_used')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Files Upload -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-100 dark:border-gray-700">
                            <!-- Logo Upload -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Company Logo</label>
                                @if($startupProfile->logo)
                                    <div class="flex items-center gap-3 mb-3">
                                        <img src="{{ asset('storage/' . $startupProfile->logo) }}" alt="Logo" class="w-12 h-12 rounded-lg object-cover border border-gray-200 dark:border-gray-600">
                                        <span class="text-xs text-gray-500">Current Logo</span>
                                    </div>
                                @endif
                                <input type="file" name="logo" id="logo" class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 dark:file:bg-purple-900/30 dark:file:text-purple-400 dark:hover:file:bg-purple-900/50">
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">JPEG, PNG, WEBP up to 2MB.</p>
                                @error('logo')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Pitch Deck Upload -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Pitch Deck</label>
                                @if($startupProfile->pitch_deck)
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-12 h-12 rounded-lg bg-red-100 dark:bg-red-900/30 flex items-center justify-center text-red-600">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                        </div>
                                        <a href="{{ asset('storage/' . $startupProfile->pitch_deck) }}" target="_blank" class="text-xs text-purple-600 hover:underline">View Current Pitch Deck</a>
                                    </div>
                                @endif
                                <input type="file" name="pitch_deck" id="pitch_deck" class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 dark:file:bg-purple-900/30 dark:file:text-purple-400 dark:hover:file:bg-purple-900/50">
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">PDF, PPT, DOC up to 10MB.</p>
                                @error('pitch_deck')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-6 border-t border-gray-100 dark:border-gray-700 flex justify-end">
                            <button type="submit" class="px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white font-semibold rounded-lg shadow-lg shadow-purple-500/25 transition">
                                Save Profile Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
