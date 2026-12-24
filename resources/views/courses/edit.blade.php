<x-layouts.app title="Edit Course">
    <div class="card" style="max-width:600px;">
        <h1>Edit Course</h1>
        <form action="{{ route('courses.update', $course) }}" method="POST">
            @csrf
            @method('PUT')
            <x-form-input label="Name" name="name" :value="$course->name" />
            <x-form-textarea label="Description" name="description" :value="$course->description" />
            <x-form-input label="Duration (weeks)" name="duration" type="number" :value="$course->duration" />
            <x-form-input label="Fee (Rs.)" name="fee" type="number" step="0.01" :value="$course->fee" />
            <x-form-select label="Difficulty" name="difficulty" :options="['Easy', 'Medium', 'Hard']" :selected="$course->difficulty" />
            <div class="form-group">
                <input type="hidden" name="is_active" value="0">
                <label style="font-weight:normal;">
                    <input type="checkbox" name="is_active" value="1" style="width:auto;" {{ old('is_active', $course->is_active) ? 'checked' : '' }}> Active
                </label>
            </div>
            <button type="submit" class="btn">Update Course</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</x-layouts.app>
