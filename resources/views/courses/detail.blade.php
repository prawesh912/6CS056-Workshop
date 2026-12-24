<x-layouts.app title="Course Details">
    <div class="w-full max-w-3xl mx-auto bg-white border border-gray-200 rounded-xl shadow-sm p-6 sm:p-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between pb-4 border-b border-gray-200">
            <h1 class="text-2xl font-bold text-gray-900">{{ $course->name }}</h1>
            <span class="inline-flex w-fit items-center rounded-full px-3 py-1 text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                {{ $course->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>

        <dl class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-3 rounded-lg bg-gray-50">
                <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Course ID</dt>
                <dd class="mt-1 text-sm font-semibold text-gray-900">{{ $course->id }}</dd>
            </div>
            <div class="p-3 rounded-lg bg-gray-50">
                <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Difficulty</dt>
                <dd class="mt-1 text-sm font-semibold text-gray-900">{{ $course->difficulty }}</dd>
            </div>
            <div class="p-3 rounded-lg bg-gray-50">
                <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Duration</dt>
                <dd class="mt-1 text-sm font-semibold text-gray-900">{{ $course->duration }} weeks</dd>
            </div>
            <div class="p-3 rounded-lg bg-gray-50">
                <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Fee</dt>
                <dd class="mt-1 text-sm font-semibold text-gray-900">Rs. {{ number_format((float) $course->fee, 2) }}</dd>
            </div>
            <div class="p-3 rounded-lg bg-gray-50 md:col-span-2">
                <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Description</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $course->description ?? 'Not available' }}</dd>
            </div>
            <div class="p-3 rounded-lg bg-gray-50 md:col-span-2">
                <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Owner</dt>
                <dd class="mt-1 text-sm font-semibold text-gray-900">{{ $course->user?->name ?? 'System' }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col sm:flex-row gap-3">
            @can('manage-course', $course)
                <a href="{{ route('courses.edit', $course) }}" class="px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium text-center transition">Edit Course</a>
            @endcan
            <a href="{{ route('courses.index') }}" class="px-4 py-2 rounded-md bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium text-center transition">Back to Courses</a>
        </div>
    </div>
</x-layouts.app>
