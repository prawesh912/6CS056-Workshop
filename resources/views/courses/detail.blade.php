<x-layouts.app title="Course Details">
    <div class="card">
        <h1>{{ $course->name }}</h1>
        <p><strong>ID:</strong> {{ $course->id }}</p>
        <p><strong>Description:</strong> {{ $course->description ?? 'Not available' }}</p>
        <p><strong>Duration:</strong> {{ $course->duration }} weeks</p>
        <p><strong>Fee:</strong> Rs. {{ number_format((float) $course->fee, 2) }}</p>
        <p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>
        <p><strong>Active:</strong> {{ $course->is_active ? 'Yes' : 'No' }}</p>
        <p><strong>Owner:</strong> {{ $course->user?->name ?? 'System' }}</p>
        @can('manage-course', $course)
            <a href="{{ route('courses.edit', $course) }}" class="btn">Edit</a>
        @endcan
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to Courses</a>
    </div>
</x-layouts.app>
