<x-app-layout>
    <div class="py-12">
        <div class="max-w-lg mx-auto sm:px-6 lg:px-8">
            <div class="panel p-8">
                <h1 class="font-display text-2xl font-semibold text-ink mb-6">Add Category</h1>
                <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-ink-soft mb-1">Name</label>
                        <input type="text" name="name" class="w-full border border-[#D9DAD0] rounded-lg p-2.5 focus:ring-2 focus:ring-forest-500 focus:border-forest-500" required>
                    </div>
                    <button type="submit" class="bg-forest-600 hover:bg-forest-700 text-white px-6 py-2.5 rounded-lg font-medium transition-colors">Save</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>