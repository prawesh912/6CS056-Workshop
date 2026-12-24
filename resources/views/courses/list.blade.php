<x-layouts.app title="Courses">
    <div class="card">
        <h1>Courses</h1>
        <p><a href="{{ route('courses.create') }}" class="btn">Create Course</a></p>
        <table>
            <thead>
                <tr><th>ID</th><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->duration }} weeks</td>
                        <td>Rs. {{ number_format((float) $course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>
                            <a href="{{ route('courses.show', $course) }}">View</a>
                            @can('manage-course', $course)
                                <a href="{{ route('courses.edit', $course) }}">Edit</a>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No courses found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
