<x-app-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-1">Welcome back, {{ auth()->user()->name }} 👋</h1>
            <p class="text-gray-500 dark:text-gray-400 mb-8">
                @if (auth()->user()->role === 'admin')
                    Here's an overview of your job board.
                @else
                    Here's your job search overview.
                @endif
            </p>

            @if (auth()->user()->role === 'admin')
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <p class="text-sm text-gray-500 mb-1">Total Jobs</p>
                        <p class="text-3xl font-bold text-gray-900">{{ \App\Models\Job::count() }}</p>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <p class="text-sm text-gray-500 mb-1">Total Candidates</p>
                        <p class="text-3xl font-bold text-gray-900">{{ \App\Models\User::where('role', 'candidate')->count() }}</p>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <p class="text-sm text-gray-500 mb-1">Total Applications</p>
                        <p class="text-3xl font-bold text-gray-900">{{ \App\Models\JobApplication::count() }}</p>
                    </div>
                </div>
            @else
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <p class="text-sm text-gray-500 mb-1">Jobs Available</p>
                        <p class="text-3xl font-bold text-gray-900">{{ \App\Models\Job::count() }}</p>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <p class="text-sm text-gray-500 mb-1">Your Applications</p>
                        <p class="text-3xl font-bold text-gray-900">{{ auth()->user()->jobApplications()->count() }}</p>
                    </div>
                </div>

                <div class="mt-6 bg-white rounded-xl shadow-sm p-6">
                    <p class="text-gray-700 mb-3">Need help finding the right job?</p>
                    <a href="{{ route('chatbot.index') }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium transition-colors">
                        Ask the Assistant →
                    </a>
                </div>

                @if (auth()->user()->skills || auth()->user()->job_title)
                    <div class="mt-6">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Recommended For You</h2>

                        @php
                            $user = auth()->user();
                            $userSkills = collect(explode(',', $user->skills ?? ''))->map(fn ($s) => trim(strtolower($s)))->filter();

                            $recommendedJobs = \App\Models\Job::all()->filter(function ($job) use ($userSkills, $user) {
                                $jobSkills = strtolower($job->required_skills);
                                $matchesSkill = $userSkills->contains(fn ($skill) => \Illuminate\Support\Str::contains($jobSkills, $skill));
                                $matchesTitle = $user->job_title && \Illuminate\Support\Str::contains(strtolower($job->title), strtolower($user->job_title));
                                return $matchesSkill || $matchesTitle;
                            })->take(3);
                        @endphp

                        @if ($recommendedJobs->isEmpty())
                            <div class="bg-white rounded-xl shadow-sm p-6 text-center text-gray-500 text-sm">
                                No matching jobs yet. Try updating your skills in your profile.
                            </div>
                        @else
                            <div class="grid gap-4 sm:grid-cols-3">
                                @foreach ($recommendedJobs as $job)
                                    <a href="{{ route('jobs.show', $job->id) }}" class="block bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow p-5 border border-gray-100">
                                        <h3 class="font-semibold text-gray-900 mb-1">{{ $job->title }}</h3>
                                        <p class="text-xs text-gray-500 mb-2">{{ $job->category->name ?? 'General' }} · {{ $job->location }}</p>
                                        <span class="text-xs bg-indigo-50 text-indigo-700 px-2 py-1 rounded-full">Match</span>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <div class="mt-6 bg-white rounded-xl shadow-sm p-6 text-center">
                        <p class="text-gray-600 text-sm mb-3">Complete your profile (skills & job title) to get personalized job recommendations!</p>
                        <a href="{{ route('profile.edit') }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                            Complete Profile
                        </a>
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>