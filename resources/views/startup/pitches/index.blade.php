<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('My Pitches') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Header Section -->
            <div class="flex justify-between items-center bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm">
                <div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Pitches Management</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Pitch your innovative projects and solutions directly to our corporate network.</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('startup.dashboard') }}" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                        Dashboard
                    </a>
                    <a href="{{ route('startup.pitches.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white rounded-lg text-sm font-semibold transition shadow-lg shadow-purple-500/25 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        New Pitch Idea
                    </a>
                </div>
            </div>

            <!-- Session Messages -->
            @if(session('success'))
                <div class="bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-800 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg relative shadow-sm" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Pitches Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($pitches as $pitch)
                    <div class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl p-6 flex flex-col h-full hover:shadow-lg transition duration-300 relative group">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <span class="px-2.5 py-0.5 rounded-full bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300 text-xs font-semibold">
                                    {{ $pitch->industry }}
                                </span>
                            </div>
                            <div class="text-xs text-gray-400">
                                {{ $pitch->created_at->diffForHumans() }}
                            </div>
                        </div>

                        <h3 class="text-xl font-bold text-gray-900 dark:text-white group-hover:text-purple-500 transition mb-2">
                            {{ $pitch->title }}
                        </h3>

                        <p class="text-gray-600 dark:text-gray-300 text-sm line-clamp-3 mb-4 flex-grow">
                            {{ $pitch->description }}
                        </p>

                        @if($pitch->funding_needed)
                            <div class="flex items-center gap-2 mb-4 bg-gray-50 dark:bg-gray-700/30 px-3 py-2 rounded-lg text-sm text-gray-700 dark:text-gray-300 border border-gray-100 dark:border-gray-700/50">
                                <span class="font-semibold text-xs text-gray-400 uppercase">Funding Stage Target:</span>
                                <span class="font-bold text-green-500">{{ $pitch->funding_needed }}</span>
                            </div>
                        @endif

                        <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-100 dark:border-gray-700">
                            <div>
                                @if($pitch->pitch_deck)
                                    <a href="{{ asset('storage/' . $pitch->pitch_deck) }}" target="_blank" class="inline-flex items-center text-xs font-semibold text-purple-600 dark:text-purple-400 hover:underline">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                        Pitch Deck
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400 italic">No Deck</span>
                                @endif
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('startup.pitches.edit', $pitch) }}" class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/20 dark:hover:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-md text-xs font-medium transition">
                                    Edit
                                </a>
                                <form action="{{ route('startup.pitches.destroy', $pitch) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this pitch idea?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 dark:bg-red-900/20 dark:hover:bg-red-900/40 text-red-600 dark:text-red-400 rounded-md text-xs font-medium transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 p-12 text-center rounded-2xl">
                        <div class="w-16 h-16 mx-auto rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">No pitches created yet</h3>
                        <p class="text-gray-500 dark:text-gray-400 mb-6">Create your first pitch to display your innovations to corporate matchmakers!</p>
                        <a href="{{ route('startup.pitches.create') }}" class="px-5 py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white font-semibold rounded-lg shadow-lg shadow-purple-500/25 transition">
                            Create First Pitch
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
