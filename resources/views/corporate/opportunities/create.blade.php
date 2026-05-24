<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Post a New Challenge') }}
            </h2>
            <a href="{{ route('corporate.dashboard') }}" class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition">
                &larr; Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-8">
                    
                    <form method="POST" action="{{ route('corporate.opportunities.store') }}" class="space-y-6">
                        @csrf

                        <!-- Title -->
                        <div>
                            <x-input-label for="title" :value="__('Challenge Title')" class="text-gray-700 dark:text-gray-300 font-semibold" />
                            <x-text-input id="title" class="block mt-1 w-full bg-gray-50 dark:bg-gray-900 border-gray-300 dark:border-gray-700" type="text" name="title" :value="old('title')" required autofocus placeholder="e.g. AI-driven Supply Chain Optimization" />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Industry -->
                            <div>
                                <x-input-label for="industry" :value="__('Target Industry')" class="text-gray-700 dark:text-gray-300 font-semibold" />
                                <x-text-input id="industry" class="block mt-1 w-full bg-gray-50 dark:bg-gray-900 border-gray-300 dark:border-gray-700" type="text" name="industry" :value="old('industry')" required placeholder="e.g. Logistics" />
                                <x-input-error :messages="$errors->get('industry')" class="mt-2" />
                            </div>

                            <!-- Budget -->
                            <div>
                                <x-input-label for="budget" :value="__('Budget / Funding (Optional)')" class="text-gray-700 dark:text-gray-300 font-semibold" />
                                <x-text-input id="budget" class="block mt-1 w-full bg-gray-50 dark:bg-gray-900 border-gray-300 dark:border-gray-700" type="text" name="budget" :value="old('budget')" placeholder="e.g. ₹5,00,000 - ₹10,00,000" />
                                <x-input-error :messages="$errors->get('budget')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Deadline -->
                        <div>
                            <x-input-label for="deadline" :value="__('Submission Deadline')" class="text-gray-700 dark:text-gray-300 font-semibold" />
                            <x-text-input id="deadline" class="block mt-1 w-full md:w-1/2 bg-gray-50 dark:bg-gray-900 border-gray-300 dark:border-gray-700" type="date" name="deadline" :value="old('deadline')" required />
                            <x-input-error :messages="$errors->get('deadline')" class="mt-2" />
                        </div>

                        <!-- Description -->
                        <div>
                            <x-input-label for="description" :value="__('Detailed Description')" class="text-gray-700 dark:text-gray-300 font-semibold" />
                            <textarea id="description" name="description" rows="5" class="block mt-1 w-full rounded-md shadow-sm bg-gray-50 dark:bg-gray-900 border-gray-300 dark:border-gray-700 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 text-gray-900 dark:text-gray-300" required placeholder="Explain the problem you're trying to solve..."></textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <!-- Requirements -->
                        <div>
                            <x-input-label for="requirements" :value="__('Technical Requirements (Optional)')" class="text-gray-700 dark:text-gray-300 font-semibold" />
                            <textarea id="requirements" name="requirements" rows="3" class="block mt-1 w-full rounded-md shadow-sm bg-gray-50 dark:bg-gray-900 border-gray-300 dark:border-gray-700 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 text-gray-900 dark:text-gray-300" placeholder="e.g. Must use Python, AWS, and be SOC2 compliant..."></textarea>
                            <x-input-error :messages="$errors->get('requirements')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-8 border-t border-gray-100 dark:border-gray-700 pt-6">
                            <a href="{{ route('corporate.dashboard') }}" class="px-6 py-2.5 mr-4 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                Cancel
                            </a>
                            <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white rounded-lg font-semibold transition shadow-lg shadow-purple-500/25">
                                {{ __('Publish Challenge') }}
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
