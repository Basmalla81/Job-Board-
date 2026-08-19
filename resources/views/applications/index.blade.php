<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">My Applications</h1>

            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if ($applications->isEmpty())
                <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                    <p class="text-gray-500">You haven't applied to any jobs yet.</p>
                    <a href="{{ route('jobs.index') }}" class="inline-block mt-4 text-indigo-600 hover:underline text-sm">Browse available jobs →</a>
                </div>
            @else
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-left text-gray-600">
                                <th class="px-6 py-3 font-medium">Job Title</th>
                                <th class="px-6 py-3 font-medium">Status</th>
                                <th class="px-6 py-3 font-medium">Applied At</th>
                                <th class="px-6 py-3 font-medium text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($applications as $application)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ $application->job->title }}</td>
                                    <td class="px-6 py-4">
                                        <span @class([
                                            'text-xs font-medium px-2.5 py-1 rounded-full',
                                            'bg-yellow-100 text-yellow-700' => $application->status === 'pending',
                                            'bg-green-100 text-green-700' => $application->status === 'accepted',
                                            'bg-red-100 text-red-700' => $application->status === 'rejected',
                                        ])>
                                            {{ ucfirst($application->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-500">{{ $application->created_at->format('Y-m-d H:i') }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <form action="{{ route('applications.destroy', $application->id) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button onclick="return confirm('Cancel this application?')" class="text-red-600 hover:text-red-800 font-medium">Cancel</button>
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