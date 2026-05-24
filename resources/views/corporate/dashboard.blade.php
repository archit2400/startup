<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Corporate Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Session Messages -->
            @if(session('success'))
                <div class="bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-800 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg mb-6 relative shadow-sm" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 dark:bg-red-900/30 border border-red-400 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg mb-6 relative shadow-sm" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif
            
            <!-- Statistics Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-2xl border border-gray-100 dark:border-gray-700 p-6">
                    <div class="flex items-center text-gray-500 dark:text-gray-400 text-sm font-medium mb-2">
                        <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        Total Challenges
                    </div>
                    <div class="text-3xl font-bold text-gray-900 dark:text-white">{{ $totalOpportunities }}</div>
                </div>

                <!-- Card 2 -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-2xl border border-gray-100 dark:border-gray-700 p-6">
                    <div class="flex items-center text-gray-500 dark:text-gray-400 text-sm font-medium mb-2">
                        <svg class="w-5 h-5 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Pending Applications
                    </div>
                    <div class="text-3xl font-bold text-gray-900 dark:text-white">{{ $totalApplications }}</div>
                </div>

                <!-- Card 3 -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-2xl border border-gray-100 dark:border-gray-700 p-6 flex flex-col justify-center items-center text-center">
                    <a href="{{ route('corporate.opportunities.create') }}" class="w-full py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white rounded-lg font-semibold transition shadow-lg shadow-purple-500/25 flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Post New Challenge
                    </a>
                </div>
            </div>

            <!-- Recent Activity Table -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Active Challenges</h3>
                    <a href="#" class="text-sm text-purple-500 hover:text-purple-400 font-medium">View All &rarr;</a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700/50 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-6 py-4 font-semibold">Title</th>
                                <th scope="col" class="px-6 py-4 font-semibold">Industry</th>
                                <th scope="col" class="px-6 py-4 font-semibold text-center">Applications</th>
                                <th scope="col" class="px-6 py-4 font-semibold">Deadline</th>
                                <th scope="col" class="px-6 py-4 font-semibold text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($opportunities as $opportunity)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        {{ $opportunity->title }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300 text-xs font-medium">
                                            {{ $opportunity->industry }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300 font-bold text-xs">
                                            {{ $opportunity->applications_count }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ \Carbon\Carbon::parse($opportunity->deadline)->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('corporate.opportunities.show', $opportunity) }}" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Manage</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center mb-4">
                                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                            </div>
                                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-1">No challenges posted yet</h3>
                                            <p class="text-gray-500 dark:text-gray-400 mb-4">Get started by creating your first innovation challenge.</p>
                                            <a href="{{ route('corporate.opportunities.create') }}" class="px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                                Create Challenge
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Applications Received -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-6 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center">
                        <svg class="w-5 h-5 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        Applications Received
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Review proposals submitted by startups for your active innovation challenges.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700/50 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-6 py-4 font-semibold">Startup / Applicant</th>
                                <th scope="col" class="px-6 py-4 font-semibold">Challenge</th>
                                <th scope="col" class="px-6 py-4 font-semibold">Proposal Summary</th>
                                <th scope="col" class="px-6 py-4 font-semibold">Applied On</th>
                                <th scope="col" class="px-6 py-4 font-semibold">Status</th>
                                <th scope="col" class="px-6 py-4 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($receivedApplications as $application)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                        <div class="font-bold text-base text-purple-600 dark:text-purple-400">
                                            {{ $application->applicant_name }}
                                        </div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">
                                            Company: {{ $application->startupProfile->startup_name ?? 'Startup Member' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-900 dark:text-white">
                                        <a href="{{ route('corporate.opportunities.show', $application->opportunity) }}" class="font-medium hover:underline text-blue-600 dark:text-blue-500">
                                            {{ $application->opportunity->title }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 max-w-xs">
                                        <div class="text-xs text-gray-600 dark:text-gray-300 line-clamp-2" title="{{ $application->proposal }}">
                                            {{ $application->proposal }}
                                        </div>
                                        <div class="flex gap-3 mt-1 text-xs">
                                            @if($application->github_link)
                                                <a href="{{ $application->github_link }}" target="_blank" class="text-blue-500 hover:underline inline-flex items-center">
                                                    <svg class="w-3 h-3 mr-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"></path></svg>
                                                    GitHub
                                                </a>
                                            @endif
                                            @if($application->attachment_path)
                                                <a href="{{ Storage::url($application->attachment_path) }}" target="_blank" class="text-purple-500 hover:underline inline-flex items-center">
                                                    <svg class="w-3 h-3 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                    Deck
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ $application->created_at->diffForHumans() }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($application->status === 'shortlisted')
                                            <span class="px-2.5 py-0.5 rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300 text-xs font-semibold">
                                                Shortlisted
                                            </span>
                                        @elseif($application->status === 'rejected')
                                            <span class="px-2.5 py-0.5 rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300 text-xs font-semibold">
                                                Rejected
                                            </span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300 text-xs font-semibold">
                                                Pending
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                        @if($application->status === 'pending')
                                            <form action="{{ route('corporate.applications.shortlist', $application) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 bg-green-600 hover:bg-green-500 text-white rounded-lg text-xs font-bold transition shadow-sm">
                                                    Shortlist
                                                </button>
                                            </form>
                                            <form action="{{ route('corporate.applications.reject', $application) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 bg-red-600 hover:bg-red-500 text-white rounded-lg text-xs font-bold transition shadow-sm">
                                                    Reject
                                                </button>
                                            </form>
                                        @elseif($application->status === 'shortlisted')
                                            <form action="{{ route('corporate.applications.reject', $application) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 bg-red-600 hover:bg-red-500 text-white rounded-lg text-xs font-bold transition shadow-sm">
                                                    Reject
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">
                                        No applications received for your challenges yet. When startups apply, they will show up here.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Innovation Hub / Pitched Ideas -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center">
                            <svg class="w-5 h-5 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                            Innovation Hub / Pitched Ideas
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Review innovative concepts posted by startup members and propose partnerships.</p>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($pitches as $pitch)
                            <div x-data="{ showProposalModal: false }" class="border border-gray-100 dark:border-gray-700 hover:border-purple-500/30 rounded-2xl p-6 flex flex-col h-full bg-gray-50/50 dark:bg-gray-800/50 hover:bg-white dark:hover:bg-gray-800 transition duration-300 relative group">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <span class="px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300 text-xs font-semibold">
                                            {{ $pitch->industry }}
                                        </span>
                                    </div>
                                    <div class="text-xs text-gray-400">
                                        {{ $pitch->created_at->diffForHumans() }}
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <h4 class="text-xs font-medium text-purple-600 dark:text-purple-400 uppercase tracking-wider">
                                        {{ $pitch->startupProfile->startup_name ?? 'Startup Member' }}
                                    </h4>
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white group-hover:text-purple-500 transition mt-0.5">
                                        {{ $pitch->title }}
                                    </h3>
                                </div>

                                <p class="text-gray-600 dark:text-gray-300 text-sm line-clamp-3 mb-4 flex-grow">
                                    {{ $pitch->description }}
                                </p>

                                @if($pitch->problem_solved)
                                    <div class="mb-4">
                                        <h5 class="text-xs font-bold text-gray-400 uppercase mb-1">Problem Solved:</h5>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 line-clamp-2">{{ $pitch->problem_solved }}</p>
                                    </div>
                                @endif

                                @if($pitch->funding_needed)
                                    <div class="flex items-center gap-2 mb-4 bg-gray-100/50 dark:bg-gray-700/50 px-3 py-1.5 rounded-lg text-xs text-gray-700 dark:text-gray-300 border border-gray-100/50 dark:border-gray-700/50">
                                        <span class="font-bold text-gray-400 uppercase">Target Stage:</span>
                                        <span class="font-bold text-green-500">{{ $pitch->funding_needed }}</span>
                                    </div>
                                @endif

                                <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-100 dark:border-gray-700">
                                    <div>
                                        @if($pitch->pitch_deck)
                                            <a href="{{ asset('storage/' . $pitch->pitch_deck) }}" target="_blank" class="inline-flex items-center text-xs font-semibold text-purple-600 dark:text-purple-400 hover:underline">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                                View Deck
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400 italic">No Deck</span>
                                        @endif
                                    </div>
                                    <button @click="showProposalModal = true" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white rounded-lg text-xs font-bold transition shadow-sm">
                                        Express Interest
                                    </button>
                                </div>

                                <!-- Send Proposal Modal -->
                                <div x-show="showProposalModal" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
                                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                        <!-- Overlay -->
                                        <div x-show="showProposalModal" x-transition.opacity class="fixed inset-0 bg-gray-900/75 transition-opacity" aria-hidden="true"></div>

                                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                                        <!-- Panel -->
                                        <div x-show="showProposalModal" 
                                             @click.away="showProposalModal = false"
                                             x-transition:enter="ease-out duration-300" 
                                             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                                             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                                             x-transition:leave="ease-in duration-200" 
                                             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                                             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                                             class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-100 dark:border-gray-700">
                                            
                                            <form action="{{ route('corporate.pitches.proposals.store', $pitch) }}" method="POST">
                                                @csrf
                                                <div class="p-6">
                                                    <div class="flex items-center justify-between mb-4 border-b border-gray-100 dark:border-gray-700 pb-3">
                                                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">
                                                            Express Interest / Send Proposal
                                                        </h3>
                                                        <button type="button" @click="showProposalModal = false" class="text-gray-400 hover:text-gray-500">
                                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                        </button>
                                                    </div>

                                                    <div class="space-y-4">
                                                        <div class="bg-purple-50 dark:bg-purple-900/20 border border-purple-100 dark:border-purple-900/50 rounded-xl p-3.5">
                                                            <h4 class="text-xs font-bold text-purple-600 dark:text-purple-400 uppercase tracking-wider">Target Pitch:</h4>
                                                            <p class="text-sm font-semibold text-gray-900 dark:text-white mt-1">{{ $pitch->title }}</p>
                                                            <p class="text-xs text-gray-500 mt-0.5">By {{ $pitch->startupProfile->startup_name ?? 'Startup Member' }}</p>
                                                        </div>

                                                        <div>
                                                            <label for="message_{{ $pitch->id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Proposal Message</label>
                                                            <textarea name="message" id="message_{{ $pitch->id }}" rows="5" class="shadow-sm focus:ring-purple-500 focus:border-purple-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white" placeholder="Introduce your corporate firm and outline what interests you about this pitch. Propose collaboration terms, request an initial alignment call, or ask questions..." required></textarea>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="bg-gray-50 dark:bg-gray-700/50 px-6 py-4 flex flex-row-reverse gap-3 border-t border-gray-100 dark:border-gray-700">
                                                    <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white rounded-lg text-sm font-semibold shadow-md transition">
                                                        Submit Proposal
                                                    </button>
                                                    <button type="button" @click="showProposalModal = false" class="px-5 py-2.5 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                                        Cancel
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full bg-white dark:bg-gray-800/50 p-12 text-center rounded-2xl border border-gray-100 dark:border-gray-700/50">
                                <div class="w-16 h-16 mx-auto rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center mb-4">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">No pitches active</h3>
                                <p class="text-gray-500 dark:text-gray-400">Our startups are currently refining their ideas. Check back soon for fresh innovations!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Sent Proposals -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center">
                        <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        Sent Expressions of Interest
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700/50 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-6 py-4 font-semibold">Pitch Idea</th>
                                <th scope="col" class="px-6 py-4 font-semibold">Startup</th>
                                <th scope="col" class="px-6 py-4 font-semibold">Message Sent</th>
                                <th scope="col" class="px-6 py-4 font-semibold">Sent On</th>
                                <th scope="col" class="px-6 py-4 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sentProposals as $proposal)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        {{ $proposal->pitch->title }}
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        {{ $proposal->pitch->startupProfile->startup_name ?? 'Startup Member' }}
                                    </td>
                                    <td class="px-6 py-4 max-w-xs truncate" title="{{ $proposal->message }}">
                                        {{ $proposal->message }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ $proposal->created_at->format('M d, Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($proposal->status === 'accepted')
                                            <span class="px-2.5 py-0.5 rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300 text-xs font-semibold">
                                                Accepted
                                            </span>
                                        @elseif($proposal->status === 'declined')
                                            <span class="px-2.5 py-0.5 rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300 text-xs font-semibold">
                                                Declined
                                            </span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300 text-xs font-semibold">
                                                Pending
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">
                                        You have not submitted any expressions of interest yet. Review pitched ideas above and send your first proposal!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
