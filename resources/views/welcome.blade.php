<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Job Board</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 antialiased">
    <div class="min-h-screen flex flex-col">

        {{-- Navigation --}}
        <nav class="bg-white border-b border-gray-100">
            <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
                <span class="text-xl font-bold text-gray-900">AI Job Board</span>
                <div class="flex gap-3 items-center">
                    <a href="#features" class="hidden sm:inline text-sm font-medium text-gray-600 hover:text-indigo-600">Features</a>
                    <a href="#about" class="hidden sm:inline text-sm font-medium text-gray-600 hover:text-indigo-600">About</a>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </nav>

        {{-- Hero --}}
        <section class="py-20 px-6">
            <div class="max-w-3xl mx-auto text-center">
                <span class="inline-block bg-indigo-50 text-indigo-700 text-xs font-semibold px-3 py-1 rounded-full mb-4">
                    Powered by AI
                </span>
                <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 mb-6 leading-tight">
                    Find Your Next Job with AI-Powered Matching
                </h1>
                <p class="text-lg text-gray-600 mb-8">
                    Browse jobs, apply in seconds, and get personalized recommendations based on your skills — all in one place.
                </p>
                <div class="flex gap-4 justify-center">
                    <a href="{{ route('register') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                        Get Started Free
                    </a>
                    <a href="#features" class="bg-white hover:bg-gray-50 text-gray-700 px-6 py-3 rounded-lg font-medium border border-gray-300 transition-colors">
                        Learn More
                    </a>
                </div>
            </div>
        </section>

        {{-- Stats --}}
        <section class="bg-white py-12 border-y border-gray-100">
            <div class="max-w-4xl mx-auto px-6 grid grid-cols-3 gap-6 text-center">
                <div>
                    <p class="text-3xl font-bold text-indigo-600">{{ \App\Models\Job::count() }}+</p>
                    <p class="text-sm text-gray-500 mt-1">Open Positions</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-indigo-600">{{ \App\Models\User::where('role', 'candidate')->count() }}+</p>
                    <p class="text-sm text-gray-500 mt-1">Candidates</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-indigo-600">{{ \App\Models\Category::count() }}+</p>
                    <p class="text-sm text-gray-500 mt-1">Job Categories</p>
                </div>
            </div>
        </section>

        {{-- Features --}}
        <section id="features" class="py-20 px-6">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-3">Everything You Need</h2>
                    <p class="text-gray-600">A complete platform for candidates and employers alike.</p>
                </div>

                <div class="grid gap-6 sm:grid-cols-3">
                    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                        <div class="w-12 h-12 bg-indigo-50 rounded-lg flex items-center justify-center mb-4 text-2xl">
                            🔍
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-2">Smart Job Search</h3>
                        <p class="text-sm text-gray-600">Browse jobs by category, location, and work type — remote, hybrid, or on-site.</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                        <div class="w-12 h-12 bg-indigo-50 rounded-lg flex items-center justify-center mb-4 text-2xl">
                            🎯
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-2">AI Recommendations</h3>
                        <p class="text-sm text-gray-600">Complete your profile and get jobs matched to your skills automatically.</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                        <div class="w-12 h-12 bg-indigo-50 rounded-lg flex items-center justify-center mb-4 text-2xl">
                            🤖
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-2">AI Assistant</h3>
                        <p class="text-sm text-gray-600">Ask our chatbot anything about jobs, skills, or your applications — anytime.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- About --}}
        <section id="about" class="bg-white py-20 px-6 border-t border-gray-100">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">About AI Job Board</h2>
                <p class="text-gray-600 leading-relaxed">
                    AI Job Board is a modern platform built to connect candidates with the right opportunities faster.
                    We combine simple, intuitive tools for job seekers and employers with intelligent, data-driven
                    recommendations — so you spend less time searching and more time growing your career.
                </p>
            </div>
        </section>

        {{-- CTA --}}
        <section class="py-16 px-6">
            <div class="max-w-3xl mx-auto bg-indigo-600 rounded-2xl text-center py-12 px-6">
                <h2 class="text-2xl sm:text-3xl font-bold text-white mb-4">Ready to find your next opportunity?</h2>
                <a href="{{ route('register') }}" class="inline-block bg-white hover:bg-gray-50 text-indigo-600 px-6 py-3 rounded-lg font-medium transition-colors">
                    Create Your Free Account
                </a>
            </div>
        </section>

        {{-- Footer --}}
        <footer class="bg-white border-t border-gray-100 mt-auto">
            <div class="max-w-6xl mx-auto px-6 py-10 grid gap-8 sm:grid-cols-3">
                <div>
                    <span class="text-lg font-bold text-gray-900">AI Job Board</span>
                    <p class="text-sm text-gray-500 mt-2">Connecting talent with opportunity, powered by AI.</p>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900 mb-3">Quick Links</p>
                    <div class="space-y-2">
                        <a href="#features" class="block text-sm text-gray-500 hover:text-indigo-600">Features</a>
                        <a href="#about" class="block text-sm text-gray-500 hover:text-indigo-600">About</a>
                        <a href="{{ route('login') }}" class="block text-sm text-gray-500 hover:text-indigo-600">Log In</a>
                    </div>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900 mb-3">Get Started</p>
                    <a href="{{ route('register') }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        Register Now
                    </a>
                </div>
            </div>
            <div class="border-t border-gray-100 py-4 text-center text-xs text-gray-400">
                AI Job Board — Summer Training Project © 2026
            </div>
        </footer>
    </div>
</body>
</html>