<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>StartupBridge - Connect, Innovate, Grow</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; }
        .glass {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .text-gradient {
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-image: linear-gradient(to right, #60a5fa, #c084fc);
        }
    </style>
</head>
<body class="antialiased bg-gray-900 text-gray-100 min-h-screen flex flex-col selection:bg-purple-500 selection:text-white">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 glass border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <div class="w-8 h-8 rounded bg-gradient-to-tr from-blue-500 to-purple-600 flex items-center justify-center font-bold text-white">S</div>
                    <span class="font-bold text-xl tracking-tight text-white">StartupBridge</span>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="#features" class="text-gray-300 hover:text-white transition font-medium">Features</a>
                    <a href="#pitches" class="text-gray-300 hover:text-white transition font-medium">Startups</a>
                    <a href="#challenges" class="text-gray-300 hover:text-white transition font-medium">Corporates</a>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-gray-300 hover:text-white transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-300 hover:text-white transition">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="text-sm font-semibold bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white px-5 py-2.5 rounded-lg transition shadow-lg shadow-purple-500/25">Get Started</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative pt-32 pb-20 sm:pt-40 sm:pb-24 overflow-hidden flex-grow flex items-center">
        <!-- Abstract Background Shapes -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[1000px] h-[500px] opacity-30 pointer-events-none">
            <div class="absolute top-0 right-1/4 w-96 h-96 bg-purple-600 rounded-full mix-blend-screen filter blur-[120px]"></div>
            <div class="absolute bottom-0 left-1/4 w-96 h-96 bg-blue-600 rounded-full mix-blend-screen filter blur-[120px]"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full glass mb-8 border-purple-500/30 text-purple-300 text-sm font-medium">
                <span class="flex h-2 w-2 relative">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-purple-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-purple-500"></span>
                </span>
                Now officially in Beta
            </div>
            
            <h1 class="text-5xl sm:text-7xl font-extrabold tracking-tight mb-8">
                Where <span class="text-gradient">Innovation</span> <br/> Meets Opportunity
            </h1>
            
            <p class="mt-4 text-xl text-gray-400 max-w-2xl mx-auto mb-10 leading-relaxed">
                The premier ecosystem connecting forward-thinking startups with corporate giants. Find investments, solve innovation challenges, and build the future together.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-4 bg-white text-gray-900 rounded-lg font-semibold hover:bg-gray-100 transition shadow-[0_0_40px_rgba(255,255,255,0.2)]">
                    Join as Startup
                </a>
                <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-4 glass text-white rounded-lg font-semibold hover:bg-gray-800 transition border border-gray-700">
                    Post a Challenge
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics Section -->
    <div class="border-y border-gray-800 bg-gray-900/50 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-4xl font-bold text-white mb-2">500+</div>
                    <div class="text-sm text-gray-400 uppercase tracking-wider font-semibold">Startups</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-white mb-2">₹500Cr+</div>
                    <div class="text-sm text-gray-400 uppercase tracking-wider font-semibold">Invested</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-white mb-2">120</div>
                    <div class="text-sm text-gray-400 uppercase tracking-wider font-semibold">Corporates</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-white mb-2">10k+</div>
                    <div class="text-sm text-gray-400 uppercase tracking-wider font-semibold">Connections</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div id="features" class="py-24 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-white">Everything you need to scale</h2>
                <p class="mt-4 text-gray-400">Purpose-built tools for modern ecosystem growth.</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="glass p-8 rounded-2xl hover:-translate-y-1 transition duration-300">
                    <div class="w-12 h-12 rounded-lg bg-blue-500/20 flex items-center justify-center mb-6 border border-blue-500/30">
                        <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Innovation Challenges</h3>
                    <p class="text-gray-400">Corporates can post specific problems and fund startups that provide the best technological solutions.</p>
                </div>
                
                <!-- Feature 2 -->
                <div class="glass p-8 rounded-2xl hover:-translate-y-1 transition duration-300">
                    <div class="w-12 h-12 rounded-lg bg-purple-500/20 flex items-center justify-center mb-6 border border-purple-500/30">
                        <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Smart Matchmaking</h3>
                    <p class="text-gray-400">Advanced filtering based on industry, funding stage, and tech stack to find the perfect synergistic partners.</p>
                </div>
                
                <!-- Feature 3 -->
                <div class="glass p-8 rounded-2xl hover:-translate-y-1 transition duration-300">
                    <div class="w-12 h-12 rounded-lg bg-emerald-500/20 flex items-center justify-center mb-6 border border-emerald-500/30">
                        <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Direct Communication</h3>
                    <p class="text-gray-400">Built-in messaging system to negotiate terms, share pitch decks securely, and collaborate effortlessly.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Innovative Pitches Section -->
    <div id="pitches" class="py-24 relative z-10 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl font-bold text-white">Featured Innovative Pitches</h2>
                    <p class="mt-4 text-gray-400">Discover pioneering technologies and investment opportunities created by our startup members.</p>
                </div>
                <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center text-purple-400 hover:text-purple-300 font-medium">
                    View All Pitches &rarr;
                </a>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($pitches as $pitch)
                    <div class="glass p-6 rounded-2xl flex flex-col h-full hover:border-purple-500/30 transition duration-300 group">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-lg bg-gradient-to-tr from-blue-500/20 to-purple-600/20 border border-purple-500/30 flex items-center justify-center font-bold text-purple-400">
                                {{ substr($pitch->startupProfile->startup_name ?? 'S', 0, 1) }}
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-400">
                                    {{ $pitch->startupProfile->startup_name ?? 'Startup Member' }}
                                </h4>
                                <span class="text-xs text-purple-400">{{ $pitch->industry }}</span>
                            </div>
                        </div>
                        
                        <h3 class="text-xl font-bold text-white mb-3 group-hover:text-purple-300 transition">{{ $pitch->title }}</h3>
                        
                        <p class="text-gray-400 text-sm line-clamp-3 mb-6 flex-grow">
                            {{ $pitch->description }}
                        </p>
                        
                        @if($pitch->funding_needed)
                            <div class="mb-4 inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-green-500/10 text-green-400 border border-green-500/20 w-fit">
                                Target: {{ $pitch->funding_needed }}
                            </div>
                        @endif

                        <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-800">
                            <div class="text-xs text-gray-500 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $pitch->created_at->diffForHumans() }}
                            </div>
                            @auth
                                <a href="{{ route('dashboard') }}" class="text-sm font-semibold bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white px-4 py-2 rounded-lg transition shadow shadow-purple-500/25">
                                    Express Interest &rarr;
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-semibold bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white px-4 py-2 rounded-lg transition shadow shadow-purple-500/25">
                                    Express Interest &rarr;
                                </a>
                            @endauth
                        </div>
                    </div>
                @empty
                    <div class="col-span-full glass p-12 text-center rounded-2xl">
                        <div class="w-16 h-16 mx-auto rounded-full bg-gray-800 flex items-center justify-center mb-4 border border-gray-700">
                            <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-lg font-medium text-white mb-2">No active pitches</h3>
                        <p class="text-gray-400">Our startups are currently preparing their pitches. Check back soon!</p>
                    </div>
                @endforelse
            </div>
            
            <div class="mt-8 text-center sm:hidden">
                <a href="{{ route('login') }}" class="inline-flex items-center text-purple-400 hover:text-purple-300 font-medium">
                    View All Pitches &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Latest Challenges Section -->
    <div id="challenges" class="py-24 relative z-10 bg-gray-900/50 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl font-bold text-white">Latest Innovation Challenges</h2>
                    <p class="mt-4 text-gray-400">Discover active opportunities posted by leading corporate partners.</p>
                </div>
                <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center text-purple-400 hover:text-purple-300 font-medium">
                    View All Challenges &rarr;
                </a>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($opportunities as $opportunity)
                    <div class="glass p-6 rounded-2xl flex flex-col h-full hover:border-purple-500/30 transition duration-300 group">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-lg bg-gradient-to-tr from-gray-700 to-gray-600 flex items-center justify-center font-bold text-gray-400">
                                {{ substr($opportunity->corporateProfile->company_name ?? 'C', 0, 1) }}
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-400">
                                    {{ $opportunity->corporateProfile->company_name ?? 'Corporate Partner' }}
                                </h4>
                                <span class="text-xs text-purple-400">{{ $opportunity->industry }}</span>
                            </div>
                        </div>
                        
                        <h3 class="text-xl font-bold text-white mb-3 group-hover:text-purple-300 transition">{{ $opportunity->title }}</h3>
                        
                        <p class="text-gray-400 text-sm line-clamp-3 mb-6 flex-grow">
                            {{ $opportunity->description }}
                        </p>
                        
                        <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-800">
                            <div class="text-xs text-gray-500 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ \Carbon\Carbon::parse($opportunity->deadline)->format('M d') }}
                            </div>
                            <a href="{{ route('login') }}" class="text-sm font-medium text-white hover:text-purple-400 transition">
                                Apply Now &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full glass p-12 text-center rounded-2xl">
                        <div class="w-16 h-16 mx-auto rounded-full bg-gray-800 flex items-center justify-center mb-4 border border-gray-700">
                            <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-lg font-medium text-white mb-2">No active challenges</h3>
                        <p class="text-gray-400">Our corporate partners are currently crafting new opportunities. Check back soon!</p>
                    </div>
                @endforelse
            </div>
            
            <div class="mt-8 text-center sm:hidden">
                <a href="{{ route('login') }}" class="inline-flex items-center text-purple-400 hover:text-purple-300 font-medium">
                    View All Challenges &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="border-t border-gray-800 mt-auto py-8 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-gray-500 text-sm">
            <p>&copy; {{ date('Y') }} StartupBridge. Empowering the future.</p>
        </div>
    </footer>

</body>
</html>
