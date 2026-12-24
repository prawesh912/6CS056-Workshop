<nav class="bg-gray-900 text-white shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-6">
            <a href="{{ route('home') }}" class="text-lg font-bold tracking-tight text-white hover:text-blue-300">
                Training Institute
            </a>
            @auth
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('courses.index') }}"
                       class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        Courses
                    </a>
                    <a href="{{ route('students.index') }}"
                       class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        Students
                    </a>
                </div>
            @endauth
        </div>

        <div class="flex flex-wrap items-center gap-3">
            @auth
                <span class="text-sm text-gray-300">
                    {{ auth()->user()->name }}
                    <span class="ml-1 inline-flex items-center rounded-full bg-gray-700 px-2 py-0.5 text-xs font-medium text-gray-200">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                </span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-md text-sm font-medium bg-gray-700 hover:bg-gray-600 text-white cursor-pointer transition">
                        Log out
                    </button>
                </form>
            @endauth
            @guest
                <a href="{{ route('login') }}"
                   class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="px-3 py-1.5 rounded-md text-sm font-medium bg-blue-600 hover:bg-blue-700 text-white transition">
                    Register
                </a>
            @endguest
        </div>
    </div>
</nav>
