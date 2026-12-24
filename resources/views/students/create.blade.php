<x-layouts.app title="Add Student">
    <div class="card" style="max-width:600px;">
        <h1>Add Student</h1>
        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            <x-form-input label="Name" name="name" />
            <x-form-input label="Email" name="email" type="email" />
            <x-form-input label="Phone" name="phone" />
            <x-form-textarea label="Address" name="address" />
            <x-form-input label="Date of Birth" name="date_of_birth" type="date" />
            <button type="submit" class="btn">Create Student</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</x-layouts.app>
