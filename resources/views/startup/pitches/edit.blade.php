<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Pitch Idea') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-8">
                    <div class="mb-6 flex justify-between items-center">
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Modify Pitch</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Refine your pitch description and keep corporate matches updated with your latest breakthroughs.</p>
                        </div>
                        <a href="{{ route('startup.pitches.index') }}" class="px-4 py-2 text-sm font-semibold bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                            &larr; Back to list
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

                    <form action="{{ route('startup.pitches.update', $pitch) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Pitch Title -->
                            <div class="col-span-1 md:col-span-2">
                                <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Pitch Title / Concept Name</label>
                                <input type="text" name="title" id="title" value="{{ old('title', $pitch->title) }}" class="shadow-sm focus:ring-purple-500 focus:border-purple-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white" required>
                                @error('title')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Industry -->
                            <div>
                                <label for="industry" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Industry</label>
                                <select name="industry" id="industry" class="shadow-sm focus:ring-purple-500 focus:border-purple-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white" required>
                                    <option value="">Select Industry</option>
                                    @foreach(['Technology', 'Healthcare', 'Logistics', 'Finance', 'Energy', 'Education', 'Agriculture', 'Other'] as $ind)
                                        <option value="{{ $ind }}" {{ old('industry', $pitch->industry) == $ind ? 'selected' : '' }}>{{ $ind }}</option>
                                    @endforeach
                                </select>
                                @error('industry')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Funding Stage Target -->
                            <div>
                                <label for="funding_needed" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Target Funding Stage</label>
                                <select name="funding_needed" id="funding_needed" class="shadow-sm focus:ring-purple-500 focus:border-purple-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                    <option value="">Select Stage</option>
                                    @foreach(['Pre-seed', 'Seed', 'Series A', 'Series B', 'Series C+', 'Bootstrapped', 'Grant/Other'] as $stage)
                                        <option value="{{ $stage }}" {{ old('funding_needed', $pitch->funding_needed) == $stage ? 'selected' : '' }}>{{ $stage }}</option>
                                    @endforeach
                                </select>
                                @error('funding_needed')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Detailed Description</label>
                            <textarea name="description" id="description" rows="4" class="shadow-sm focus:ring-purple-500 focus:border-purple-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white" required>{{ old('description', $pitch->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Problem Solved -->
                        <div>
                            <label for="problem_solved" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Problem Solved / Use Case <span class="text-gray-400 font-normal">(Optional)</span></label>
                            <textarea name="problem_solved" id="problem_solved" rows="3" class="shadow-sm focus:ring-purple-500 focus:border-purple-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white" placeholder="What pain point does this solve? Outline the exact use cases for corporate clients...">{{ old('problem_solved', $pitch->problem_solved) }}</textarea>
                            @error('problem_solved')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Target Audience & Pitch Deck -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Target Audience -->
                            <div>
                                <label for="target_audience" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Target Market / Client Segment <span class="text-gray-400 font-normal">(Optional)</span></label>
                                <input type="text" name="target_audience" id="target_audience" value="{{ old('target_audience', $pitch->target_audience) }}" class="shadow-sm focus:ring-purple-500 focus:border-purple-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                @error('target_audience')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Pitch Deck Upload -->
                            <div>
                                <label for="pitch_deck" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Pitch Deck / Presentation <span class="text-gray-400 font-normal">(Optional)</span></label>
                                @if($pitch->pitch_deck)
                                    <div class="flex items-center gap-3 mb-2">
                                        <div class="w-10 h-10 rounded-lg bg-red-100 dark:bg-red-900/30 flex items-center justify-center text-red-600">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                        </div>
                                        <a href="{{ asset('storage/' . $pitch->pitch_deck) }}" target="_blank" class="text-xs text-purple-600 hover:underline">View Current Deck</a>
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
                                Update Pitch
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
