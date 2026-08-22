<x-app-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <h1 class="font-display text-2xl font-semibold text-ink dark:text-white mb-6">All Candidates</h1>

            @if ($candidates->isEmpty())
                <div class="panel p-12 text-center">
                    <p class="text-ink-soft">No candidates registered yet.</p>
                </div>
            @else
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($candidates as $candidate)
                        <div class="panel p-6">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 rounded-full bg-forest-100 text-forest-700 flex items-center justify-center font-semibold">
                                    {{ strtoupper(substr($candidate->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-ink">{{ $candidate->name }}</p>
                                    <p class="text-xs text-ink-soft">{{ $candidate->email }}</p>
                                </div>
                            </div>

                            <div class="text-sm text-ink-soft space-y-1">
                                <p><span class="text-ink-soft/70">Job Title:</span> {{ $candidate->job_title ?? '-' }}</p>
                                <p><span class="text-ink-soft/70">Phone:</span> {{ $candidate->phone ?? '-' }}</p>
                                <p><span class="text-ink-soft/70">Skills:</span> {{ $candidate->skills ?? '-' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>