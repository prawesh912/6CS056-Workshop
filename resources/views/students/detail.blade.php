<x-layouts.app title="Student Details">
    <div class="card">
        <h1>{{ $student->name }}</h1>
        <p><strong>ID:</strong> {{ $student->id }}</p>
        <p><strong>Email:</strong> {{ $student->email }}</p>
        <p><strong>Phone:</strong> {{ $student->phone }}</p>
        <p><strong>Address:</strong> {{ $student->address ?? 'Not available' }}</p>
        <p><strong>Date of Birth:</strong> {{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}</p>
        <p><strong>Age:</strong> {{ $student->age ?? 'Not available' }}</p>
        <a href="{{ route('students.edit', $student) }}" class="btn">Edit</a>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to Students</a>
    </div>
</x-layouts.app>
