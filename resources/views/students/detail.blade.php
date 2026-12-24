<x-layouts.app title="Student Details">
    <div class="w-full max-w-3xl mx-auto bg-white border border-gray-200 rounded-xl shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-gray-900 pb-4 border-b border-gray-200">{{ $student->name }}</h1>

        <dl class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-3 rounded-lg bg-gray-50">
                <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Student ID</dt>
                <dd class="mt-1 text-sm font-semibold text-gray-900">{{ $student->id }}</dd>
            </div>
            <div class="p-3 rounded-lg bg-gray-50">
                <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Email</dt>
                <dd class="mt-1 text-sm font-semibold text-gray-900 break-all">{{ $student->email }}</dd>
            </div>
            <div class="p-3 rounded-lg bg-gray-50">
                <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Phone</dt>
                <dd class="mt-1 text-sm font-semibold text-gray-900">{{ $student->phone }}</dd>
            </div>
            <div class="p-3 rounded-lg bg-gray-50">
                <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Age</dt>
                <dd class="mt-1 text-sm font-semibold text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
            </div>
            <div class="p-3 rounded-lg bg-gray-50">
                <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Date of Birth</dt>
                <dd class="mt-1 text-sm font-semibold text-gray-900">{{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}</dd>
            </div>
            <div class="p-3 rounded-lg bg-gray-50">
                <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Address</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $student->address ?? 'Not available' }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col sm:flex-row gap-3">
            <a href="{{ route('students.edit', $student) }}" class="px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium text-center transition">Edit Student</a>
            <a href="{{ route('students.index') }}" class="px-4 py-2 rounded-md bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium text-center transition">Back to Students</a>
        </div>
    </div>
</x-layouts.app>
