<x-layouts.app title="Create Course">
    <div class="card" style="max-width:600px;">
        <h1>Create Course</h1>
        <form action="{{ route('courses.store') }}" method="POST">
            @csrf
            <x-form-input label="Name" name="name" />
            <x-form-textarea label="Description" name="description" />
            <x-form-input label="Duration (weeks)" name="duration" type="number" />
            <x-form-input label="Fee (Rs.)" name="fee" type="number" step="0.01" />
            <x-form-select label="Difficulty" name="difficulty" :options="['Easy', 'Medium', 'Hard']" selected="Easy" />
            <div class="form-group">
                <input type="hidden" name="is_active" value="0">
                <label style="font-weight:normal;">
                    <input type="checkbox" name="is_active" value="1" style="width:auto;" {{ old('is_active', true) ? 'checked' : '' }}> Active
                </label>
            </div>
            <button type="submit" class="btn">Create Course</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</x-layouts.app>
