<x-layouts.app title="Training Institute">
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 sm:p-10 text-center max-w-3xl mx-auto">
        <h1 class="text-2xl sm:text-4xl font-bold tracking-tight text-gray-900">
            Training Institute Management System
        </h1>
        <p class="mt-4 text-sm sm:text-base text-gray-600">
            A modern, responsive Laravel application featuring MVC architecture, REST APIs, role-based authorization, asynchronous search &amp; pagination, and mobile-first Tailwind CSS styling.
        </p>
        <div class="mt-8 flex flex-col sm:flex-row justify-center gap-3">
            @auth
                <a href="{{ route('courses.index') }}" class="inline-flex justify-center items-center px-5 py-2.5 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition">
                    Manage Courses
                </a>
                <a href="{{ route('students.index') }}" class="inline-flex justify-center items-center px-5 py-2.5 rounded-md bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium transition">
                    Manage Students
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-flex justify-center items-center px-5 py-2.5 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition">
                    Sign In
                </a>
                <a href="{{ route('register') }}" class="inline-flex justify-center items-center px-5 py-2.5 rounded-md bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium transition">
                    Create Account
                </a>
            @endauth
        </div>
    </div>
</x-layouts.app>
