<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="panel p-8">
                <h1 class="font-display text-2xl font-semibold text-ink mb-6">Edit Job</h1>
                <form action="{{ route('admin.jobs.update', $job->id) }}" method="POST" class="space-y-5">
                    @csrf @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-ink-soft mb-1">Title</label>
                        <input type="text" name="title" value="{{ $job->title }}" class="w-full border border-[#D9DAD0] rounded-lg p-2.5 focus:ring-2 focus:ring-forest-500 focus:border-forest-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink-soft mb-1">Description</label>
                        <textarea name="description" rows="4" class="w-full border border-[#D9DAD0] rounded-lg p-2.5 focus:ring-2 focus:ring-forest-500 focus:border-forest-500" required>{{ $job->description }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink-soft mb-1">Required Skills</label>
                        <input type="text" name="required_skills" value="{{ $job->required_skills }}" class="w-full border border-[#D9DAD0] rounded-lg p-2.5 focus:ring-2 focus:ring-forest-500 focus:border-forest-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink-soft mb-1">Category</label>
                        <select name="category_id" class="w-full border border-[#D9DAD0] rounded-lg p-2.5 focus:ring-2 focus:ring-forest-500 focus:border-forest-500">
                            <option value="">-- None --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected($job->category_id == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-ink-soft mb-1">Location</label>
                            <input type="text" name="location" value="{{ $job->location }}" class="w-full border border-[#D9DAD0] rounded-lg p-2.5 focus:ring-2 focus:ring-forest-500 focus:border-forest-500" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-ink-soft mb-1">Work Type</label>
                            <select name="work_type" class="w-full border border-[#D9DAD0] rounded-lg p-2.5 focus:ring-2 focus:ring-forest-500 focus:border-forest-500" required>
                                <option value="remote" @selected($job->work_type == 'remote')>Remote</option>
                                <option value="on-site" @selected($job->work_type == 'on-site')>On-site</option>
                                <option value="hybrid" @selected($job->work_type == 'hybrid')>Hybrid</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-ink-soft mb-1">Salary</label>
                            <input type="number" step="0.01" name="salary" value="{{ $job->salary }}" class="w-full border border-[#D9DAD0] rounded-lg p-2.5 focus:ring-2 focus:ring-forest-500 focus:border-forest-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-ink-soft mb-1">Application Deadline</label>
                            <input type="date" name="application_deadline" value="{{ $job->application_deadline }}" class="w-full border border-[#D9DAD0] rounded-lg p-2.5 focus:ring-2 focus:ring-forest-500 focus:border-forest-500" required>
                        </div>
                    </div>

                    <button type="submit" class="bg-forest-600 hover:bg-forest-700 text-white px-6 py-2.5 rounded-lg font-medium transition-colors">Update</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>