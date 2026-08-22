<x-app-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6">
                <h1 class="font-display text-2xl font-semibold text-ink dark:text-white">Manage Jobs</h1>
                <a href="{{ route('admin.jobs.create') }}" class="bg-forest-600 hover:bg-forest-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    Add Job
                </a>
            </div>

            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if ($jobs->isEmpty())
                <div class="panel p-12 text-center">
                    <p class="text-ink-soft">No jobs yet. Add your first one!</p>
                </div>
            @else
                <div class="panel overflow-hidden">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-paper-dim text-left text-ink-soft">
                                <th class="px-6 py-3 font-medium">Title</th>
                                <th class="px-6 py-3 font-medium">Category</th>
                                <th class="px-6 py-3 font-medium">Location</th>
                                <th class="px-6 py-3 font-medium">Deadline</th>
                                <th class="px-6 py-3 font-medium text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4E4DA]">
                            @foreach ($jobs as $job)
                                <tr class="hover:bg-paper-dim transition-colors">
                                    <td class="px-6 py-4 font-medium text-ink">{{ $job->title }}</td>
                                    <td class="px-6 py-4 text-ink-soft">{{ $job->category->name ?? '-' }}</td>
                                    <td class="px-6 py-4 text-ink-soft">{{ $job->location }}</td>
                                    <td class="px-6 py-4 text-ink-soft">{{ $job->application_deadline }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('admin.jobs.edit', $job->id) }}" class="text-forest-600 hover:text-forest-800 font-medium mr-3">Edit</a>
                                        <form action="{{ route('admin.jobs.destroy', $job->id) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-800 font-medium">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>