<x-layouts.app title="Add Student">
    <div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-xl shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-gray-900">Add Student</h1>
        <p class="mt-1 text-sm text-gray-500">Register a new student record for the training institute.</p>

        <form action="{{ route('students.store') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <x-form-input label="Name" name="name" />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input label="Email" name="email" type="email" />
                <x-form-input label="Phone" name="phone" />
            </div>
            <x-form-textarea label="Address" name="address" />
            <x-form-input label="Date of Birth" name="date_of_birth" type="date" />
            <div class="pt-2 flex flex-col sm:flex-row gap-3">
                <button type="submit" class="px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium cursor-pointer transition">Create Student</button>
                <a href="{{ route('students.index') }}" class="px-4 py-2 rounded-md bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium text-center transition">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
