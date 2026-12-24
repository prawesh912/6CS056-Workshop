<x-layouts.app title="Edit Course">
    <div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-xl shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-gray-900">Edit Course</h1>
        <p class="mt-1 text-sm text-gray-500">Update course details and save your changes.</p>

        <form action="{{ route('courses.update', $course) }}" method="POST" class="mt-6 space-y-4">
            @csrf
            @method('PUT')
            <x-form-input label="Name" name="name" :value="$course->name" />
            <x-form-textarea label="Description" name="description" :value="$course->description" />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input label="Duration (weeks)" name="duration" type="number" :value="$course->duration" />
                <x-form-input label="Fee (Rs.)" name="fee" type="number" step="0.01" :value="$course->fee" />
            </div>
            <x-form-select label="Difficulty" name="difficulty" :options="['Easy', 'Medium', 'Hard']" :selected="$course->difficulty" />
            <div>
                <input type="hidden" name="is_active" value="0">
                <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" {{ old('is_active', $course->is_active) ? 'checked' : '' }}>
                    Active course
                </label>
            </div>
            <div class="pt-2 flex flex-col sm:flex-row gap-3">
                <button type="submit" class="px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium cursor-pointer transition">Update Course</button>
                <a href="{{ route('courses.index') }}" class="px-4 py-2 rounded-md bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium text-center transition">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
