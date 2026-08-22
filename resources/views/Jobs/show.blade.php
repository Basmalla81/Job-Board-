<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm p-8">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $job->title }}</h1>
                        <p class="text-sm text-gray-500 mt-1">{{ $job->category->name ?? 'General' }}</p>
                    </div>
                    <span @class([
                        'text-xs font-medium px-3 py-1 rounded-full whitespace-nowrap',
                        'bg-green-100 text-green-700' => $job->work_type === 'remote',
                        'bg-blue-100 text-blue-700' => $job->work_type === 'on-site',
                        'bg-purple-100 text-purple-700' => $job->work_type === 'hybrid',
                    ])>
                        {{ ucfirst($job->work_type) }}
                    </span>
                </div>

                <div class="flex items-center gap-6 text-sm text-gray-600 mb-6 pb-6 border-b">
                    <span>📍 {{ $job->location }}</span>
                    @if ($job->salary)
                        <span>💰 {{ number_format($job->salary) }}</span>
                    @endif
                    <span>⏳ Deadline: {{ $job->application_deadline }}</span>
                </div>

                <h3 class="font-semibold text-gray-900 mb-2">Description</h3>
                <p class="text-gray-700 mb-6">{{ $job->description }}</p>

                <h3 class="font-semibold text-gray-900 mb-2">Required Skills</h3>
                <div class="flex flex-wrap gap-2 mb-6">
                    @foreach (explode(',', $job->required_skills) as $skill)
                        <span class="bg-gray-100 text-gray-700 text-xs px-3 py-1 rounded-full">{{ trim($skill) }}</span>
                    @endforeach
                </div>

                @if (session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($hasApplied)
                    <p class="text-green-700 font-medium">✓ You have already applied for this job.</p>
                @elseif (empty(auth()->user()->skills) || empty(auth()->user()->resume))
                    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg text-sm">
                        Please <a href="{{ route('profile.edit') }}" class="underline font-medium">complete your profile</a> (add your skills and upload your resume/CV) before applying.
                    </div>
                @else
                    <form action="{{ route('jobs.apply', $job->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg font-medium transition-colors">
                        Apply Now
                        </button>
                    </form>
                @endif
                <a href="{{ route('jobs.index') }}" class="inline-block mt-6 text-sm text-indigo-600 hover:underline">← Back to jobs</a>
            </div>
        </div>
    </div>
</x-app-layout>