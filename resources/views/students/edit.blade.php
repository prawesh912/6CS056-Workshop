<x-layouts.app title="Edit Student">
    <div class="card" style="max-width:600px;">
        <h1>Edit Student</h1>
        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')
            <x-form-input label="Name" name="name" :value="$student->name" />
            <x-form-input label="Email" name="email" type="email" :value="$student->email" />
            <x-form-input label="Phone" name="phone" :value="$student->phone" />
            <x-form-textarea label="Address" name="address" :value="$student->address" />
            <x-form-input label="Date of Birth" name="date_of_birth" type="date" :value="$student->date_of_birth?->format('Y-m-d')" />
            <button type="submit" class="btn">Update Student</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</x-layouts.app>
