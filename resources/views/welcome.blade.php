<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Job Board</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fraunces:500,600,600i,700|inter:400,500,600,700|ibm-plex-mono:500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper text-ink antialiased">
    <div class="min-h-screen flex flex-col">

        {{-- Navigation --}}
        <nav class="bg-white border-b border-[#E4E4DA]">
            <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
                <span class="font-display font-semibold text-xl text-ink tracking-tight">AI Job Board</span>
                <div class="flex gap-2 sm:gap-4 items-center">
                    <a href="#features" class="hidden sm:inline text-sm font-medium text-ink-soft hover:text-forest-700">Features</a>
                    <a href="#about" class="hidden sm:inline text-sm font-medium text-ink-soft hover:text-forest-700">About</a>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-primary !py-2">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold text-forest-700 border border-forest-200 hover:bg-forest-50 transition-colors">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold text-white bg-forest-600 hover:bg-forest-700 shadow-sm transition-colors">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </nav>

        {{-- Hero --}}
        <section class="py-20 sm:py-28 px-6 relative overflow-hidden">
            <div class="max-w-3xl mx-auto text-center relative">
                <span class="stamp text-forest-700 mb-6">
                    ✦ Powered by AI &mdash; boarding now
                </span>
                <h1 class="font-display text-4xl sm:text-6xl font-semibold text-ink mb-6 leading-[1.08] tracking-tight">
                    Your next role is<br class="hidden sm:block"> already on the board.
                </h1>
                <p class="text-lg text-ink-soft mb-10 max-w-xl mx-auto">
                    Browse open positions, apply in seconds, and get matches picked for your skills &mdash; like a
                    departures board for your career.
                </p>
                <div class="flex gap-4 justify-center flex-wrap">
                    <a href="{{ route('register') }}" class="btn btn-primary !px-6 !py-3 text-base">
                        Get Started Free
                    </a>
                    <a href="#features" class="btn btn-secondary !px-6 !py-3 text-base">
                        Learn More
                    </a>
                </div>
            </div>
        </section>

        {{-- Stats --}}
        <section class="bg-white py-12 border-y border-[#E4E4DA]">
            <div class="max-w-4xl mx-auto px-6 grid grid-cols-3 gap-6 text-center">
                <div>
                    <p class="font-mono text-3xl font-semibold text-forest-700">{{ \App\Models\Job::count() }}+</p>
                    <p class="text-sm text-ink-soft mt-1">Open Positions</p>
                </div>
                <div>
                    <p class="font-mono text-3xl font-semibold text-forest-700">{{ \App\Models\User::where('role', 'candidate')->count() }}+</p>
                    <p class="text-sm text-ink-soft mt-1">Candidates</p>
                </div>
                <div>
                    <p class="font-mono text-3xl font-semibold text-forest-700">{{ \App\Models\Category::count() }}+</p>
                    <p class="text-sm text-ink-soft mt-1">Job Categories</p>
                </div>
            </div>
        </section>

        {{-- Features --}}
        <section id="features" class="py-20 px-6">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="font-display text-3xl font-semibold text-ink mb-3">Everything you need, one board</h2>
                    <p class="text-ink-soft">A complete platform for candidates and employers alike.</p>
                </div>

                <div class="grid gap-6 sm:grid-cols-3">
                    <div class="ticket p-6">
                        <div class="w-11 h-11 bg-forest-50 rounded-lg flex items-center justify-center mb-4 text-xl">
                            🔍
                        </div>
                        <h3 class="font-display font-semibold text-ink mb-2">Smart Job Search</h3>
                        <p class="ticket-seam mt-4 pt-4 text-sm text-ink-soft">Browse jobs by category, location, and work type &mdash; remote, hybrid, or on-site.</p>
                    </div>

                    <div class="ticket p-6">
                        <div class="w-11 h-11 bg-forest-50 rounded-lg flex items-center justify-center mb-4 text-xl">
                            🎯
                        </div>
                        <h3 class="font-display font-semibold text-ink mb-2">AI Recommendations</h3>
                        <p class="ticket-seam mt-4 pt-4 text-sm text-ink-soft">Complete your profile and get jobs matched to your skills automatically.</p>
                    </div>

                    <div class="ticket p-6">
                        <div class="w-11 h-11 bg-forest-50 rounded-lg flex items-center justify-center mb-4 text-xl">
                            🤖
                        </div>
                        <h3 class="font-display font-semibold text-ink mb-2">AI Assistant</h3>
                        <p class="ticket-seam mt-4 pt-4 text-sm text-ink-soft">Ask our chatbot anything about jobs, skills, or your applications &mdash; anytime.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- About --}}
        <section id="about" class="bg-white py-20 px-6 border-t border-[#E4E4DA]">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="font-display text-3xl font-semibold text-ink mb-4">About AI Job Board</h2>
                <p class="text-ink-soft leading-relaxed">
                    AI Job Board is a modern platform built to connect candidates with the right opportunities faster.
                    We combine simple, intuitive tools for job seekers and employers with intelligent, data-driven
                    recommendations &mdash; so you spend less time searching and more time growing your career.
                </p>
            </div>
        </section>

        {{-- CTA --}}
        <section class="py-16 px-6">
            <div class="max-w-3xl mx-auto bg-forest-800 rounded-2xl text-center py-12 px-6">
                <h2 class="font-display text-2xl sm:text-3xl font-semibold text-white mb-4">Ready to find your next opportunity?</h2>
                <a href="{{ route('register') }}" class="inline-block bg-white hover:bg-paper-dim text-forest-800 px-6 py-3 rounded-lg font-semibold transition-colors">
                    Create Your Free Account
                </a>
            </div>
        </section>

        {{-- Footer --}}
        <footer class="bg-white border-t border-[#E4E4DA] mt-auto">
            <div class="max-w-6xl mx-auto px-6 py-10 grid gap-8 sm:grid-cols-3">
                <div>
                    <span class="font-display font-display text-lg font-semibold text-ink">AI Job Board</span>
                    <p class="text-sm text-ink-soft mt-2">Connecting talent with opportunity, powered by AI.</p>
                </div>
                <div>
                    <p class="text-sm font-semibold text-ink mb-3">Quick Links</p>
                    <div class="space-y-2">
                        <a href="#features" class="block text-sm text-ink-soft hover:text-forest-700">Features</a>
                        <a href="#about" class="block text-sm text-ink-soft hover:text-forest-700">About</a>
                        <a href="{{ route('login') }}" class="block text-sm text-ink-soft hover:text-forest-700">Log In</a>
                    </div>
                </div>
                <div>
                    <p class="text-sm font-semibold text-ink mb-3">Get Started</p>
                    <a href="{{ route('register') }}" class="btn btn-primary !py-2">
                        Register Now
                    </a>
                </div>
            </div>
            <div class="border-t border-[#E4E4DA] py-4 text-center text-xs text-ink-soft/70">
                AI Job Board &mdash; Summer Training Project © 2026
            </div>
        </footer>
    </div>
</body>
</html>
