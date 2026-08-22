<x-app-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="font-display text-3xl font-semibold text-ink">Open Positions</h1>
                    <p class="text-sm text-ink-soft mt-1">Every listing below is a live seat &mdash; apply while it's open.</p>
                </div>
                <span class="stamp text-forest-700">{{ $jobs->count() }} on board</span>
            </div>

            @if (session('success'))
                <div class="bg-forest-50 border border-forest-200 text-forest-800 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if ($jobs->isEmpty())
                <div class="ticket p-12 text-center">
                    <p class="text-ink-soft">No jobs available right now &mdash; check back soon.</p>
                </div>
            @else
                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach ($jobs as $job)
                        <a href="{{ route('jobs.show', $job->id) }}" class="ticket hover:shadow-md transition-shadow block">
                            <div class="p-6">
                                <div class="flex items-start justify-between gap-3 mb-3">
                                    <h2 class="font-display font-display text-lg font-semibold text-ink">{{ $job->title }}</h2>
                                    <span @class([
                                        'stamp shrink-0',
                                        'text-forest-700' => $job->work_type === 'remote',
                                        'text-ink-soft' => $job->work_type === 'on-site',
                                        'text-amber-600' => $job->work_type === 'hybrid',
                                    ])>
                                        {{ ucfirst($job->work_type) }}
                                    </span>
                                </div>
                                <p class="text-sm text-ink-soft">{{ $job->category->name ?? 'General' }}</p>
                            </div>
                            <div class="ticket-seam mx-6"></div>
                            <div class="px-6 py-4 flex items-center gap-4 text-sm text-ink-soft font-mono">
                                <span>📍 {{ $job->location }}</span>
                                @if ($job->salary)
                                    <span>{{ number_format($job->salary) }}</span>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
