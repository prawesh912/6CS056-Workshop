<x-layouts.app title="Courses">
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
                <p class="mt-1 text-sm text-gray-500">Browse, search, and manage institute courses.</p>
            </div>
            <a href="{{ route('courses.create') }}" class="inline-flex justify-center items-center px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition">
                + Add Course
            </a>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 sm:p-6">
            <div class="mb-4">
                <label for="course-search" class="block text-sm font-medium text-gray-700 mb-1">Search Courses</label>
                <input
                    type="search"
                    id="course-search"
                    placeholder="Search by course name..."
                    class="block w-full md:max-w-sm rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
                >
                <p id="course-status" class="mt-1 text-xs text-gray-500"></p>
            </div>

            <div class="overflow-x-auto rounded-lg border border-gray-200">
                <table class="w-full min-w-[640px] divide-y divide-gray-200 text-left text-sm">
                    <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-600">
                        <tr>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Duration</th>
                            <th class="px-4 py-3">Fee</th>
                            <th class="px-4 py-3">Difficulty</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="course-results" class="divide-y divide-gray-100 bg-white">
                        @forelse($courses as $course)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 whitespace-nowrap text-gray-600">{{ $course->id }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-600">{{ $course->duration }} weeks</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-600">Rs. {{ number_format((float) $course->fee, 2) }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium bg-blue-50 text-blue-700">
                                        {{ $course->difficulty }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('courses.show', $course) }}" class="px-2.5 py-1 rounded border border-gray-300 text-xs font-medium text-gray-700 hover:bg-gray-100">View</a>
                                        @can('manage-course', $course)
                                            <a href="{{ route('courses.edit', $course) }}" class="px-2.5 py-1 rounded bg-blue-600 text-xs font-medium text-white hover:bg-blue-700">Edit</a>
                                            <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1 rounded bg-red-600 text-xs font-medium text-white hover:bg-red-700 cursor-pointer">Delete</button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseStatus = document.querySelector('#course-status');
        let searchTimeout = null;
        let courseAbortController = null;

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            return `
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 whitespace-nowrap text-gray-600">${course.id}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-600">${course.duration} weeks</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-600">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium bg-blue-50 text-blue-700">${escapeHtml(course.difficulty)}</span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <a href="/courses/${course.id}" class="px-2.5 py-1 rounded border border-gray-300 text-xs font-medium text-gray-700 hover:bg-gray-100">View</a>
                            <a href="/courses/${course.id}/edit" class="px-2.5 py-1 rounded bg-blue-600 text-xs font-medium text-white hover:bg-blue-700">Edit</a>
                            <form action="/courses/${course.id}" method="POST" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="px-2.5 py-1 rounded bg-red-600 text-xs font-medium text-white hover:bg-red-700 cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            if (courseAbortController) courseAbortController.abort();
            courseAbortController = new AbortController();
            const params = new URLSearchParams({ search });
            courseStatus.textContent = 'Searching...';

            try {
                const response = await fetch(`/courses/search?${params.toString()}`, {
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    signal: courseAbortController.signal,
                });
                if (!response.ok) throw new Error(`Server returned status ${response.status}`);
                const courses = await response.json();
                courseStatus.textContent = `${courses.length} course(s) found.`;
                courseResults.innerHTML = courses.length === 0
                    ? '<tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>'
                    : courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') return;
                courseStatus.textContent = 'Failed to load courses. Please try again.';
                courseResults.innerHTML = '<tr><td colspan="6" class="px-4 py-6 text-center text-red-600">Error loading courses.</td></tr>';
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            const value = this.value;
            searchTimeout = setTimeout(() => searchCourses(value), 300);
        });
    </script>
    @endpush
</x-layouts.app>
