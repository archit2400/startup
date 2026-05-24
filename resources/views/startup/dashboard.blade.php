<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Startup Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Statistics Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-2xl border border-gray-100 dark:border-gray-700 p-6">
                    <div class="flex items-center text-gray-500 dark:text-gray-400 text-sm font-medium mb-2">
                        <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        Available Opportunities
                    </div>
                    <div class="text-3xl font-bold text-gray-900 dark:text-white">{{ $totalOpportunities }}</div>
                </div>

                <!-- Card 2 -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-2xl border border-gray-100 dark:border-gray-700 p-6">
                    <div class="flex items-center text-gray-500 dark:text-gray-400 text-sm font-medium mb-2">
                        <svg class="w-5 h-5 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        My Applications
                    </div>
                    <div class="text-3xl font-bold text-gray-900 dark:text-white">{{ $totalApplications }}</div>
                </div>

                <!-- Card 3 -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-2xl border border-gray-100 dark:border-gray-700 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center text-gray-500 dark:text-gray-400 text-sm font-medium mb-2">
                                <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                Profile Status
                            </div>
                            <div class="text-xl font-bold text-green-500">Active</div>
                        </div>
                        <a href="{{ route('startup.profile.edit') }}" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white rounded-lg text-sm font-medium transition shadow-sm">
                            Edit Profile
                        </a>
                    </div>
                </div>
            </div>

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

            <!-- Startup Pitches & Proposals Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Pitches Card -->
                <div class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl shadow-sm p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center">
                                <svg class="w-5 h-5 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                                My Active Pitches
                            </h3>
                            <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300">
                                {{ $totalPitches }}
                            </span>
                        </div>
                        <div class="space-y-3 mb-6">
                            @forelse($pitches->take(3) as $pitch)
                                <div class="p-3 bg-gray-50 dark:bg-gray-700/30 border border-gray-100 dark:border-gray-700/50 rounded-xl hover:border-purple-500/20 transition">
                                    <h4 class="font-semibold text-sm text-gray-900 dark:text-white truncate">{{ $pitch->title }}</h4>
                                    <p class="text-xs text-purple-500 mt-0.5">{{ $pitch->industry }}</p>
                                </div>
                            @empty
                                <div class="text-center py-6">
                                    <p class="text-sm text-gray-500 dark:text-gray-400 italic">No pitches submitted yet.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                    <div class="space-y-2">
                        <a href="{{ route('startup.pitches.index') }}" class="w-full text-center py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg text-sm font-semibold transition block">
                            Manage All Pitches
                        </a>
                        <a href="{{ route('startup.pitches.create') }}" class="w-full text-center py-2.5 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white rounded-lg text-sm font-semibold transition shadow-md block">
                            Post New Pitch
                        </a>
                    </div>
                </div>

                <!-- Proposals Received Card -->
                <div class="lg:col-span-2 bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl shadow-sm p-6 flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center mb-4">
                            <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            Proposals Received / Corporate Interest
                        </h3>
                        <div class="overflow-x-auto min-h-[220px]">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700/50 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 font-semibold">Pitch Idea</th>
                                        <th scope="col" class="px-4 py-3 font-semibold">Corporate</th>
                                        <th scope="col" class="px-4 py-3 font-semibold">Proposal Message</th>
                                        <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                                        <th scope="col" class="px-4 py-3 font-semibold text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($receivedProposals as $proposal)
                                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-white max-w-[120px] truncate">
                                                {{ $proposal->pitch->title }}
                                            </td>
                                            <td class="px-4 py-3 text-gray-900 dark:text-white font-medium max-w-[120px] truncate">
                                                {{ $proposal->corporateProfile->company_name ?? 'Corporate Partner' }}
                                            </td>
                                            <td class="px-4 py-3 max-w-[200px] truncate" title="{{ $proposal->message }}">
                                                {{ $proposal->message }}
                                            </td>
                                            <td class="px-4 py-3">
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
                                            <td class="px-4 py-3 text-right">
                                                @if($proposal->status === 'pending')
                                                    <div class="flex gap-2 justify-end">
                                                        <form action="{{ route('startup.proposals.accept', $proposal) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="px-2.5 py-1 bg-green-500 hover:bg-green-600 text-white rounded text-xs font-semibold transition">
                                                                Accept
                                                            </button>
                                                        </form>
                                                        <form action="{{ route('startup.proposals.decline', $proposal) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="px-2.5 py-1 bg-red-500 hover:bg-red-600 text-white rounded text-xs font-semibold transition">
                                                                Decline
                                                            </button>
                                                        </form>
                                                    </div>
                                                @else
                                                    <span class="text-xs text-gray-400 italic">No action</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-4 py-8 text-center text-gray-400 italic">
                                                No proposals received yet.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- My Submitted Applications -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-6 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center">
                        <svg class="w-5 h-5 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        My Submitted Applications / Pitch Status
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Track the review status of your applications submitted for corporate challenges.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700/50 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-6 py-4 font-semibold">Challenge / Opportunity</th>
                                <th scope="col" class="px-6 py-4 font-semibold">Corporate Partner</th>
                                <th scope="col" class="px-6 py-4 font-semibold">My Proposal</th>
                                <th scope="col" class="px-6 py-4 font-semibold">Applied On</th>
                                <th scope="col" class="px-6 py-4 font-semibold">Status / Outcome</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($myApplications as $application)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                    <td class="px-6 py-4 font-bold text-gray-900 dark:text-white whitespace-nowrap">
                                        {{ $application->opportunity->title }}
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                        {{ $application->opportunity->corporateProfile->company_name ?? 'Corporate Partner' }}
                                    </td>
                                    <td class="px-6 py-4 max-w-xs">
                                        <div class="text-xs text-gray-600 dark:text-gray-300 line-clamp-2" title="{{ $application->proposal }}">
                                            {{ $application->proposal }}
                                        </div>
                                        <div class="flex gap-3 mt-1 text-xs">
                                            @if($application->github_link)
                                                <a href="{{ $application->github_link }}" target="_blank" class="text-blue-500 hover:underline inline-flex items-center">
                                                    GitHub
                                                </a>
                                            @endif
                                            @if($application->attachment_path)
                                                <a href="{{ Storage::url($application->attachment_path) }}" target="_blank" class="text-purple-500 hover:underline inline-flex items-center">
                                                    Attachment Deck
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $application->created_at->format('M d, Y H:i') }}
                                        <div class="text-xs text-gray-400">
                                            {{ $application->created_at->diffForHumans() }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($application->status === 'shortlisted')
                                            <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300 text-xs font-bold uppercase tracking-wider">
                                                🎉 Shortlisted
                                            </span>
                                        @elseif($application->status === 'rejected')
                                            <span class="px-3 py-1 rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300 text-xs font-bold uppercase tracking-wider">
                                                Declined
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300 text-xs font-bold uppercase tracking-wider">
                                                Under Review
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">
                                        You have not applied to any challenges yet. Find interesting opportunities in the Innovation Feed below and apply!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Opportunities Feed -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">Innovation Feed</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Discover challenges and investment opportunities from leading corporates.</p>
                    </div>
                    <div class="flex space-x-2">
                        <select class="text-sm border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option>All Industries</option>
                            <option>Technology</option>
                            <option>Healthcare</option>
                            <option>Logistics</option>
                        </select>
                    </div>
                </div>
                
                <div class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($opportunities as $opportunity)
                        <div x-data="{ showModal: false }" class="p-6 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition duration-150 relative">
                            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-2">
                                        <div class="w-10 h-10 rounded-lg bg-gradient-to-tr from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-600 flex items-center justify-center font-bold text-gray-500 dark:text-gray-400">
                                            {{ substr($opportunity->corporateProfile->company_name ?? 'C', 0, 1) }}
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                                {{ $opportunity->corporateProfile->company_name ?? 'Corporate Partner' }}
                                            </h4>
                                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                                                {{ $opportunity->title }}
                                            </h3>
                                        </div>
                                    </div>
                                    
                                    <p class="text-gray-600 dark:text-gray-300 text-sm mt-3 line-clamp-2">
                                        {{ $opportunity->description }}
                                    </p>
                                    
                                    <div class="flex flex-wrap items-center gap-3 mt-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                            {{ $opportunity->industry }}
                                        </span>
                                        @if($opportunity->budget)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                {{ $opportunity->budget }}
                                            </span>
                                        @endif
                                        <span class="inline-flex items-center text-xs text-gray-500 dark:text-gray-400">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            Due {{ \Carbon\Carbon::parse($opportunity->deadline)->format('M d, Y') }}
                                        </span>
                                    </div>
                                </div>
                                <div class="mt-4 md:mt-0 md:ml-6 flex flex-col items-end justify-between min-h-full">
                                    <div class="text-xs text-gray-400 mb-6">
                                        Posted {{ $opportunity->created_at->diffForHumans() }}
                                    </div>
                                    @if(in_array($opportunity->id, $appliedOpportunityIds))
                                        <button disabled class="w-full md:w-auto px-6 py-2 bg-gray-400 dark:bg-gray-600 cursor-not-allowed text-white rounded-lg font-semibold transition text-center">
                                            Applied
                                        </button>
                                    @else
                                        <button @click="showModal = true" class="w-full md:w-auto px-6 py-2 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white rounded-lg font-semibold transition shadow-lg shadow-purple-500/25 text-center">
                                            Apply Now
                                        </button>
                                    @endif
                                </div>
                                <!-- Apply Modal -->
                                <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
                                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                        <!-- Background overlay -->
                                        <div x-show="showModal" x-transition.opacity class="fixed inset-0 bg-gray-500 dark:bg-gray-900 bg-opacity-75 dark:bg-opacity-75 transition-opacity" aria-hidden="true"></div>

                                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                                        <!-- Modal panel -->
                                        <div x-show="showModal" 
                                             @click.away="showModal = false"
                                             x-transition:enter="ease-out duration-300" 
                                             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                                             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                                             x-transition:leave="ease-in duration-200" 
                                             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                                             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                                             class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-200 dark:border-gray-700">
                                            
                                            <form action="{{ route('startup.opportunities.apply', $opportunity) }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                                    <div class="sm:flex sm:items-start w-full">
                                                        <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white" id="modal-title">
                                                                Apply for {{ $opportunity->title }}
                                                            </h3>
                                                            
                                                            <div class="mt-4 space-y-4">
                                                                <!-- Applicant Name -->
                                                                <div>
                                                                    <label for="applicant_name_{{ $opportunity->id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Applicant Name / Team</label>
                                                                    <input type="text" name="applicant_name" id="applicant_name_{{ $opportunity->id }}" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-white" required>
                                                                </div>

                                                                <!-- Proposed Idea -->
                                                                <div>
                                                                    <label for="proposal_{{ $opportunity->id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Proposed Idea</label>
                                                                    <textarea name="proposal" id="proposal_{{ $opportunity->id }}" rows="4" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-white" placeholder="Explain your idea and why you are the best fit..." required></textarea>
                                                                </div>

                                                                <!-- GitHub Link (Optional) -->
                                                                <div>
                                                                    <label for="github_link_{{ $opportunity->id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">GitHub Link <span class="text-gray-400 font-normal">(Optional)</span></label>
                                                                    <input type="url" name="github_link" id="github_link_{{ $opportunity->id }}" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-white" placeholder="https://github.com/your-repo">
                                                                </div>

                                                                <!-- Presentation/Document (Optional) -->
                                                                <div>
                                                                    <label for="attachment_{{ $opportunity->id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Pitch Deck / Document <span class="text-gray-400 font-normal">(Optional)</span></label>
                                                                    <input type="file" name="attachment" id="attachment_{{ $opportunity->id }}" class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-900/30 dark:file:text-indigo-400 dark:hover:file:bg-indigo-900/50">
                                                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">PDF, PPT, DOC up to 10MB.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bg-gray-50 dark:bg-gray-700/50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-100 dark:border-gray-600">
                                                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-base font-medium text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                                                        Submit Application
                                                    </button>
                                                    <button type="button" @click="showModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                                        Cancel
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center">
                            <div class="w-16 h-16 mx-auto rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-1">No opportunities available yet</h3>
                            <p class="text-gray-500 dark:text-gray-400">Check back soon! Corporates are currently creating new innovation challenges.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
