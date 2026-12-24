<x-layouts.app title="Training Institute">
    <div class="card">
        <h1>Training Institute Management System</h1>
        <p>Manage courses (owner-scoped with admin override) and shared institute students securely with Laravel Authentication and Gates.</p>
        @auth
            <a href="{{ route('courses.index') }}" class="btn">View Courses</a>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">View Students</a>
        @else
            <a href="{{ route('login') }}" class="btn">Login</a>
            <a href="{{ route('register') }}" class="btn btn-secondary">Register</a>
        @endauth
    </div>
</x-layouts.app>
