<x-app-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <h1 class="font-display text-2xl font-semibold text-ink mb-6">All Job Applications</h1>

            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if ($applications->isEmpty())
                <div class="panel p-12 text-center">
                    <p class="text-ink-soft">No applications submitted yet.</p>
                </div>
            @else
                <div class="panel overflow-hidden">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-paper-dim text-left text-ink-soft">
                                <th class="px-6 py-3 font-medium">Candidate</th>
                                <th class="px-6 py-3 font-medium">Job</th>
                                <th class="px-6 py-3 font-medium">Status</th>
                                <th class="px-6 py-3 font-medium">Applied At</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4E4DA]">
                            @foreach ($applications as $application)
                                <tr class="hover:bg-paper-dim transition-colors">
                                    <td class="px-6 py-4 font-medium text-ink">{{ $application->user->name }}</td>
                                    <td class="px-6 py-4 text-ink-soft">{{ $application->job->title }}</td>
                                    <td class="px-6 py-4">
                                        <span @class([
                                            'text-xs font-medium px-2.5 py-1 rounded-full',
                                            'bg-yellow-100 text-yellow-700' => $application->status === 'pending',
                                            'bg-green-100 text-green-700' => $application->status === 'accepted',
                                            'bg-red-100 text-red-700' => $application->status === 'rejected',
                                        ])>
                                            {{ ucfirst($application->status) }}
                                        </span>

                                        @if ($application->status === 'pending')
                                            <div class="inline-flex gap-2 ml-2">
                                                <form action="{{ route('admin.applications.updateStatus', $application->id) }}" method="POST" class="inline">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="status" value="accepted">
                                                    <button type="submit" class="text-xs text-green-700 hover:underline font-medium">Accept</button>
                                                </form>
                                                <form action="{{ route('admin.applications.updateStatus', $application->id) }}" method="POST" class="inline">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="text-xs text-red-700 hover:underline font-medium">Reject</button>
                                                </form>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-ink-soft">{{ $application->created_at->format('Y-m-d H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>