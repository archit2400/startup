<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $opportunity->title }}
            </h2>
            <a href="{{ route('corporate.dashboard') }}" class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition">
                &larr; Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Opportunity Details Card -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-2xl border border-gray-100 dark:border-gray-700 p-6">
                <div class="flex flex-col md:flex-row justify-between gap-6">
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Challenge Details</h3>
                        <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">{{ $opportunity->description }}</p>
                        
                        <div class="flex flex-wrap gap-4 mt-4 text-sm">
                            <div>
                                <span class="block text-gray-500 dark:text-gray-400 text-xs uppercase font-semibold">Industry</span>
                                <span class="font-medium text-gray-900 dark:text-white">{{ $opportunity->industry }}</span>
                            </div>
                            @if($opportunity->budget)
                            <div>
                                <span class="block text-gray-500 dark:text-gray-400 text-xs uppercase font-semibold">Budget</span>
                                <span class="font-medium text-green-600 dark:text-green-400">{{ $opportunity->budget }}</span>
                            </div>
                            @endif
                            <div>
                                <span class="block text-gray-500 dark:text-gray-400 text-xs uppercase font-semibold">Deadline</span>
                                <span class="font-medium text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($opportunity->deadline)->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Applications List -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-6 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Startups Applications ({{ $applications->count() }})</h3>
                </div>

                <div class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($applications as $application)
                        <div class="p-6 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                            <div class="flex flex-col md:flex-row gap-6">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="text-xl font-bold text-gray-900 dark:text-white">
                                            {{ $application->applicant_name ?? $application->startupProfile->company_name ?? 'Applicant' }}
                                        </h4>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300 capitalize">
                                            {{ $application->status }}
                                        </span>
                                    </div>
                                    
                                    <div class="mt-4">
                                        <h5 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Proposed Idea</h5>
                                        <div class="text-gray-600 dark:text-gray-400 text-sm bg-gray-50 dark:bg-gray-900/50 p-4 rounded-lg border border-gray-100 dark:border-gray-800">
                                            {!! nl2br(e($application->proposal)) !!}
                                        </div>
                                    </div>

                                    <div class="mt-4 flex flex-wrap gap-4 items-center">
                                        @if($application->github_link)
                                            <a href="{{ $application->github_link }}" target="_blank" class="inline-flex items-center text-sm text-blue-600 dark:text-blue-400 hover:underline">
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"></path></svg>
                                                View GitHub
                                            </a>
                                        @endif

                                        @if($application->attachment_path)
                                            <a href="{{ Storage::url($application->attachment_path) }}" target="_blank" class="inline-flex items-center text-sm font-medium px-3 py-1.5 bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                                                <svg class="w-4 h-4 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                Download Pitch Deck
                                            </a>
                                        @endif
                                    </div>
                                </div>
                                <div class="text-xs text-gray-400 flex flex-col justify-between items-end">
                                    <span>Applied {{ $application->created_at->diffForHumans() }}</span>
                                    
                                    <!-- Action buttons like Shortlist/Reject -->
                                    <div class="flex items-center gap-2 mt-4">
                                        @if($application->status === 'pending')
                                            <form action="{{ route('corporate.applications.shortlist', $application) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 border border-green-500 text-green-600 dark:text-green-400 rounded hover:bg-green-50 dark:hover:bg-green-900/20 transition font-semibold text-xs">
                                                    Shortlist
                                                </button>
                                            </form>
                                            <form action="{{ route('corporate.applications.reject', $application) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 border border-red-500 text-red-600 dark:text-red-400 rounded hover:bg-red-50 dark:hover:bg-red-900/20 transition font-semibold text-xs">
                                                    Reject
                                                </button>
                                            </form>
                                        @elseif($application->status === 'shortlisted')
                                            <form action="{{ route('corporate.applications.reject', $application) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 border border-red-500 text-red-600 dark:text-red-400 rounded hover:bg-red-50 dark:hover:bg-red-900/20 transition font-semibold text-xs">
                                                    Reject
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center">
                            <div class="w-16 h-16 mx-auto rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-1">No applications yet</h3>
                            <p class="text-gray-500 dark:text-gray-400">When startups apply to this challenge, they will appear here.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
