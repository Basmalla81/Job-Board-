<x-app-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <h1 class="font-display text-2xl font-semibold text-ink mb-1">Welcome back, {{ auth()->user()->name }} 👋</h1>
            <p class="text-ink-soft mb-8">
                @if (auth()->user()->role === 'admin')
                    Here's an overview of your job board.
                @else
                    Here's your job search overview.
                @endif
            </p>

            @if (auth()->user()->role === 'admin')
                @php
                    $totalJobs = \App\Models\Job::count();
                    $totalCandidates = \App\Models\User::where('role', 'candidate')->count();
                    $totalApplications = \App\Models\JobApplication::count();
                    $totalCategories = \App\Models\Category::count();

                    $recentApplications = \App\Models\JobApplication::with(['user', 'job'])
                        ->latest()->take(5)->get();

                    $recentJobs = \App\Models\Job::withCount('applications')
                        ->with('category')->latest()->take(4)->get();

                    $statusCounts = \App\Models\JobApplication::selectRaw('status, count(*) as c')
                        ->groupBy('status')->pluck('c', 'status');
                    $statusOrder = ['pending', 'accepted', 'rejected'];
                    $statusMax = max($statusCounts->max() ?? 0, 1);
                @endphp

                <!-- Stat cards -->
                <div class="grid gap-4 sm:grid-cols-4">
                    <div class="panel p-6">
                        <p class="text-sm text-ink-soft mb-1">Total Jobs</p>
                        <p class="font-mono text-3xl font-semibold text-ink">{{ $totalJobs }}</p>
                    </div>
                    <div class="panel p-6">
                        <p class="text-sm text-ink-soft mb-1">Total Candidates</p>
                        <p class="font-mono text-3xl font-semibold text-ink">{{ $totalCandidates }}</p>
                    </div>
                    <div class="panel p-6">
                        <p class="text-sm text-ink-soft mb-1">Total Applications</p>
                        <p class="font-mono text-3xl font-semibold text-ink">{{ $totalApplications }}</p>
                    </div>
                    <div class="panel p-6">
                        <p class="text-sm text-ink-soft mb-1">Categories</p>
                        <p class="font-mono text-3xl font-semibold text-ink">{{ $totalCategories }}</p>
                    </div>
                </div>

                <!-- Quick actions -->
                <div class="mt-6 panel p-6">
                    <p class="font-display font-semibold text-ink mb-4">Quick actions</p>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('admin.jobs.create') }}" class="btn btn-primary !py-2">+ Post a job</a>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary !py-2">Manage categories</a>
                        <a href="{{ route('admin.applications') }}" class="btn btn-secondary !py-2">Review applications</a>
                        <a href="{{ route('admin.candidates') }}" class="btn btn-secondary !py-2">View candidates</a>
                    </div>
                </div>

                <div class="mt-6 grid gap-6 lg:grid-cols-3">
                    <!-- Recent applications -->
                    <div class="lg:col-span-2 panel">
                        <div class="p-6 pb-4 flex items-center justify-between">
                            <p class="font-display font-semibold text-ink">Recent applications</p>
                            <a href="{{ route('admin.applications') }}" class="text-sm text-forest-700 hover:underline">View all →</a>
                        </div>
                        <div class="ticket-seam mx-6"></div>
                        @if ($recentApplications->isEmpty())
                            <p class="p-6 text-sm text-ink-soft">No applications yet.</p>
                        @else
                            <div class="divide-y divide-[#E4E4DA]">
                                @foreach ($recentApplications as $app)
                                    <div class="px-6 py-3 flex items-center justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="text-sm font-medium text-ink truncate">{{ $app->user->name ?? 'Unknown' }}</p>
                                            <p class="text-xs text-ink-soft truncate">{{ $app->job->title ?? 'Deleted job' }}</p>
                                        </div>
                                        <span @class([
                                            'stamp shrink-0',
                                            'text-amber-600' => $app->status === 'pending',
                                            'text-forest-700' => $app->status === 'accepted',
                                            'text-brick-600' => $app->status === 'rejected',
                                        ])>
                                            {{ ucfirst($app->status) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Applications by status -->
                    <div class="panel p-6">
                        <p class="font-display font-semibold text-ink mb-4">Applications by status</p>
                        @if ($statusCounts->isEmpty())
                            <p class="text-sm text-ink-soft">No data yet.</p>
                        @else
                            <div class="space-y-3">
                                @foreach ($statusOrder as $status)
                                    @php $count = $statusCounts[$status] ?? 0; @endphp
                                    <div>
                                        <div class="flex items-center justify-between text-xs mb-1">
                                            <span class="text-ink-soft">{{ ucfirst($status) }}</span>
                                            <span class="font-mono text-ink">{{ $count }}</span>
                                        </div>
                                        <div class="h-2 rounded-full bg-paper-dim overflow-hidden">
                                            <div @class([
                                                'h-full rounded-full',
                                                'bg-amber-400' => $status === 'pending',
                                                'bg-forest-500' => $status === 'accepted',
                                                'bg-brick-500' => $status === 'rejected',
                                            ]) style="width: {{ $count / $statusMax * 100 }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Recent job postings -->
                <div class="mt-6">
                    <div class="flex items-center justify-between mb-3">
                        <p class="font-display font-semibold text-ink">Recent job postings</p>
                        <a href="{{ route('admin.jobs.index') }}" class="text-sm text-forest-700 hover:underline">Manage all →</a>
                    </div>
                    @if ($recentJobs->isEmpty())
                        <div class="panel p-6 text-center text-ink-soft text-sm">No jobs posted yet.</div>
                    @else
                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ($recentJobs as $job)
                                <a href="{{ route('admin.jobs.edit', $job->id) }}" class="ticket block p-5 hover:shadow-md transition-shadow">
                                    <h3 class="font-semibold text-ink mb-1 truncate">{{ $job->title }}</h3>
                                    <p class="text-xs text-ink-soft mb-3">{{ $job->category->name ?? 'General' }} · {{ $job->location }}</p>
                                    <span class="text-xs font-mono text-forest-700">{{ $job->applications_count }} {{ \Illuminate\Support\Str::plural('application', $job->applications_count) }}</span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="panel p-6">
                        <p class="text-sm text-ink-soft mb-1">Jobs Available</p>
                        <p class="font-mono text-3xl font-semibold text-ink">{{ \App\Models\Job::count() }}</p>
                    </div>
                    <div class="panel p-6">
                        <p class="text-sm text-ink-soft mb-1">Your Applications</p>
                        <p class="font-mono text-3xl font-semibold text-ink">{{ auth()->user()->jobApplications()->count() }}</p>
                    </div>
                </div>

                <div class="mt-6 panel p-6">
                    <p class="text-ink mb-3">Need help finding the right job?</p>
                    <a href="{{ route('chatbot.index') }}" class="btn btn-primary !py-2.5">
                        Ask the Assistant →
                    </a>
                </div>

                @if (auth()->user()->skills || auth()->user()->job_title)
                    <div class="mt-6">
                        <h2 class="font-display text-lg font-semibold text-ink mb-3">Recommended For You</h2>

                        @php
                            $user = auth()->user();
                            $userSkills = collect(explode(',', $user->skills ?? ''))->map(fn ($s) => trim(strtolower($s)))->filter();

                            $recommendedJobs = \App\Models\Job::all()->map(function ($job) use ($userSkills, $user) {
                                $jobSkills = collect(explode(',', $job->required_skills))->map(fn ($s) => trim(strtolower($s)))->filter();

                                $matchedSkills = $jobSkills->filter(fn ($jobSkill) => $userSkills->contains(
                                    fn ($userSkill) => $userSkill !== '' && (str_contains($jobSkill, $userSkill) || str_contains($userSkill, $jobSkill))
                                ));

                                $skillScore = $jobSkills->count() ? $matchedSkills->count() / $jobSkills->count() : 0;
                                $matchesTitle = $user->job_title && \Illuminate\Support\Str::contains(strtolower($job->title), strtolower($user->job_title));

                                $job->match_score = min(1, $skillScore + ($matchesTitle ? 0.15 : 0));
                                $job->matched_skills_count = $matchedSkills->count();
                                $job->required_skills_count = $jobSkills->count();

                                return $job;
                            })
                            ->filter(fn ($job) => $job->match_score > 0)
                            ->sortByDesc('match_score')
                            ->take(3);
                        @endphp

                        @if ($recommendedJobs->isEmpty())
                            <div class="panel p-6 text-center text-ink-soft text-sm">
                                No matching jobs yet. Try updating your skills in your profile.
                            </div>
                        @else
                            <div class="grid gap-4 sm:grid-cols-3">
                                @foreach ($recommendedJobs as $job)
                                    @php $matchPct = round($job->match_score * 100); @endphp
                                    <a href="{{ route('jobs.show', $job->id) }}" class="block panel hover:shadow-md transition-shadow p-5">
                                        <h3 class="font-semibold text-ink mb-1">{{ $job->title }}</h3>
                                        <p class="text-xs text-ink-soft mb-3">{{ $job->category->name ?? 'General' }} · {{ $job->location }}</p>
                                        <div class="flex items-center justify-between text-xs mb-1.5">
                                            <span class="font-mono font-semibold text-forest-700">{{ $matchPct }}% match</span>
                                            <span class="text-ink-soft/70">{{ $job->matched_skills_count }}/{{ $job->required_skills_count }} skills</span>
                                        </div>
                                        <div class="h-1.5 rounded-full bg-paper-dim overflow-hidden">
                                            <div class="h-full rounded-full bg-forest-500" style="width: {{ $matchPct }}%"></div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <div class="mt-6 panel p-6 text-center">
                        <p class="text-ink-soft text-sm mb-3">Complete your profile (skills & job title) to get personalized job recommendations!</p>
                        <a href="{{ route('profile.edit') }}" class="btn btn-primary !py-2">
                            Complete Profile
                        </a>
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
