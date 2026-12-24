<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Course</title>
</head>
<body>
    <h1>Create Course</h1>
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
    <form action="/courses" method="POST">
        @csrf
        <div><label for="name">Name</label><br><input type="text" id="name" name="name" value="{{ old('name') }}"></div><br>
        <div><label for="description">Description</label><br><textarea id="description" name="description">{{ old('description') }}</textarea></div><br>
        <div><label for="duration">Duration (weeks)</label><br><input type="number" id="duration" name="duration" value="{{ old('duration') }}"></div><br>
        <div><label for="fee">Fee (Rs.)</label><br><input type="number" step="0.01" id="fee" name="fee" value="{{ old('fee') }}"></div><br>
        <div>
            <label for="difficulty">Difficulty</label><br>
            <select id="difficulty" name="difficulty">
                @foreach(['Easy', 'Medium', 'Hard'] as $level)
                    <option value="{{ $level }}" {{ old('difficulty', 'Easy') === $level ? 'selected' : '' }}>{{ $level }}</option>
                @endforeach
            </select>
        </div><br>
        <div>
            <input type="hidden" name="is_active" value="0">
            <label><input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}> Active</label>
        </div><br>
        <button type="submit">Create Course</button>
    </form>
    <br><a href="/courses">Back to Courses</a>
</body>
</html>
