<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="ticket">
                <div class="p-8">
                    <div class="flex items-start justify-between gap-4 mb-4">
                        <div>
                            <h1 class="font-display text-2xl font-semibold text-ink">{{ $job->title }}</h1>
                            <p class="text-sm text-ink-soft mt-1">{{ $job->category->name ?? 'General' }}</p>
                        </div>
                        <span @class([
                            'stamp shrink-0',
                            'text-forest-700' => $job->work_type === 'remote',
                            'text-ink-soft' => $job->work_type === 'on-site',
                            'text-amber-600' => $job->work_type === 'hybrid',
                        ])>
                            {{ ucfirst($job->work_type) }}
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-x-6 gap-y-1 text-sm text-ink-soft font-mono mb-2">
                        <span>📍 {{ $job->location }}</span>
                        @if ($job->salary)
                            <span>{{ number_format($job->salary) }}</span>
                        @endif
                        <span>⏳ Deadline: {{ $job->application_deadline }}</span>
                    </div>
                </div>

                <div class="ticket-seam mx-8"></div>

                <div class="p-8 pt-6">
                    <h3 class="font-display font-semibold text-ink mb-2">Description</h3>
                    <p class="text-ink-soft mb-6 leading-relaxed">{{ $job->description }}</p>

                    <h3 class="font-display font-semibold text-ink mb-2">Required Skills</h3>
                    <div class="flex flex-wrap gap-2 mb-6">
                        @foreach (explode(',', $job->required_skills) as $skill)
                            <span class="bg-paper-dim text-ink-soft text-xs font-mono px-3 py-1 rounded-full">{{ trim($skill) }}</span>
                        @endforeach
                    </div>

                    @if (session('success'))
                        <div class="bg-forest-50 border border-forest-200 text-forest-800 px-4 py-3 rounded-lg mb-4">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="bg-brick-50 border border-brick-100 text-brick-700 px-4 py-3 rounded-lg mb-4">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($hasApplied)
                        <p class="text-forest-700 font-medium">✓ You have already applied for this job.</p>
                    @elseif (empty(auth()->user()->skills) || empty(auth()->user()->resume))
                        <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-lg text-sm">
                            Please <a href="{{ route('profile.edit') }}" class="underline font-medium">complete your profile</a> (add your skills and upload your resume/CV) before applying.
                        </div>
                    @else
                        <form action="{{ route('jobs.apply', $job->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary !px-6 !py-2.5">
                                Apply Now
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('jobs.index') }}" class="inline-block mt-6 text-sm text-forest-700 hover:underline">← Back to jobs</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
