<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Course</title>
</head>
<body>
    <h1>Edit Course</h1>
    @if($errors->any())
        <div style="color: red;">
            <h3>Please fix the following errors:</h3>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="/courses/{{ $course->id }}" method="POST">
        @csrf
        @method('PUT')
        <div><label for="name">Name</label><br><input type="text" id="name" name="name" value="{{ old('name', $course->name) }}"></div><br>
        <div><label for="description">Description</label><br><textarea id="description" name="description">{{ old('description', $course->description) }}</textarea></div><br>
        <div><label for="duration">Duration (weeks)</label><br><input type="number" id="duration" name="duration" value="{{ old('duration', $course->duration) }}"></div><br>
        <div><label for="fee">Fee (Rs.)</label><br><input type="number" step="0.01" id="fee" name="fee" value="{{ old('fee', $course->fee) }}"></div><br>
        <div>
            <label for="difficulty">Difficulty</label><br>
            <select id="difficulty" name="difficulty">
                @foreach(['Easy', 'Medium', 'Hard'] as $level)
                    <option value="{{ $level }}" {{ old('difficulty', $course->difficulty) === $level ? 'selected' : '' }}>{{ $level }}</option>
                @endforeach
            </select>
        </div><br>
        <div>
            <input type="hidden" name="is_active" value="0">
            <label><input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $course->is_active) ? 'checked' : '' }}> Active</label>
        </div><br>
        <button type="submit">Update Course</button>
    </form>
    <br><a href="/courses">Back to Courses</a>
</body>
</html>
