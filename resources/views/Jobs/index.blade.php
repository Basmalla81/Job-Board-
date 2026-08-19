<x-app-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Available Jobs</h1>
                <span class="text-sm text-gray-500 dark:text-gray-400">{{ $jobs->count() }} jobs found</span>
            </div>

            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if ($jobs->isEmpty())
                <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                    <p class="text-gray-500">No jobs available right now.</p>
                </div>
            @else
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($jobs as $job)
                        <a href="{{ route('jobs.show', $job->id) }}" class="block bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow p-6 border border-gray-100">
                            <div class="flex items-start justify-between mb-3">
                                <h2 class="text-lg font-semibold text-gray-900">{{ $job->title }}</h2>
                                <span @class([
                                    'text-xs font-medium px-2.5 py-1 rounded-full whitespace-nowrap',
                                    'bg-green-100 text-green-700' => $job->work_type === 'remote',
                                    'bg-blue-100 text-blue-700' => $job->work_type === 'on-site',
                                    'bg-purple-100 text-purple-700' => $job->work_type === 'hybrid',
                                ])>
                                    {{ ucfirst($job->work_type) }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-500 mb-4">{{ $job->category->name ?? 'General' }}</p>
                            <div class="flex items-center gap-4 text-sm text-gray-600">
                                <span>📍 {{ $job->location }}</span>
                                @if ($job->salary)
                                    <span>💰 {{ number_format($job->salary) }}</span>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>