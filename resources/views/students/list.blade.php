<x-layouts.app title="Students">
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Students</h1>
                <p class="mt-1 text-sm text-gray-500">Search and paginate enrolled students across the institute.</p>
            </div>
            <a href="{{ route('students.create') }}" class="inline-flex justify-center items-center px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition">
                + Add Student
            </a>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 sm:p-6">
            <div class="mb-4">
                <label for="student-search" class="block text-sm font-medium text-gray-700 mb-1">Search Students</label>
                <input
                    type="search"
                    id="student-search"
                    placeholder="Search students by name, email, or phone..."
                    class="block w-full md:max-w-sm rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
                >
                <p id="student-status" class="mt-1 text-xs text-gray-500"></p>
            </div>

            <div class="overflow-x-auto rounded-lg border border-gray-200">
                <table class="w-full min-w-[640px] divide-y divide-gray-200 text-left text-sm">
                    <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-600">
                        <tr>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Phone</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="student-table-body" class="divide-y divide-gray-100 bg-white">
                        {{-- Students will be loaded using Fetch API --}}
                    </tbody>
                </table>
            </div>

            <div id="student-pagination" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <button type="button" id="student-previous" disabled
                    class="px-4 py-2 rounded-md border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer transition">
                    Previous
                </button>
                <span id="student-page" class="text-sm font-medium text-gray-600 text-center">Page 1 of 1</span>
                <button type="button" id="student-next" disabled
                    class="px-4 py-2 rounded-md border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer transition">
                    Next
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;

        const studentTableBody = document.querySelector('#student-table-body');
        const studentSearchInput = document.querySelector('#student-search');
        const studentStatus = document.querySelector('#student-status');

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function renderStudents(data) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            if (!data.students || data.students.length === 0) {
                studentTableBody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>';
                return;
            }

            studentTableBody.innerHTML = data.students.map(student => `
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 whitespace-nowrap text-gray-600">${student.id}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                    <td class="px-4 py-3 text-gray-600">${escapeHtml(student.email)}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-600">${escapeHtml(student.phone)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <a href="/students/${student.id}" class="px-2.5 py-1 rounded border border-gray-300 text-xs font-medium text-gray-700 hover:bg-gray-100">View</a>
                            <a href="/students/${student.id}/edit" class="px-2.5 py-1 rounded bg-blue-600 text-xs font-medium text-white hover:bg-blue-700">Edit</a>
                            <form action="/students/${student.id}" method="POST" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="px-2.5 py-1 rounded bg-red-600 text-xs font-medium text-white hover:bg-red-700 cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function updateStudentPagination(current, last) {
            document.querySelector('#student-previous').disabled = current <= 1;
            document.querySelector('#student-next').disabled = current >= last;
            document.querySelector('#student-page').textContent = `Page ${current} of ${last}`;
        }

        async function loadStudents(page = 1) {
            if (studentController) studentController.abort();
            studentController = new AbortController();

            const search = studentSearchInput.value.trim();
            const params = new URLSearchParams({ page: String(page) });
            if (search) params.set('search', search);
            studentStatus.textContent = 'Loading students...';

            try {
                const response = await fetch(`/students/data?${params.toString()}`, {
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    signal: studentController.signal,
                });
                if (!response.ok) throw new Error(`Server returned status ${response.status}`);
                const data = await response.json();
                renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
                studentStatus.textContent = `Showing ${data.students.length} of ${data.total} student(s).`;
            } catch (error) {
                if (error.name === 'AbortError') return;
                studentStatus.textContent = 'Unable to load students. Please try again.';
                studentTableBody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-red-600">Error loading students.</td></tr>';
            }
        }

        document.addEventListener('DOMContentLoaded', () => loadStudents(1));
        document.querySelector('#student-next').addEventListener('click', () => {
            if (currentStudentPage < lastStudentPage) loadStudents(currentStudentPage + 1);
        });
        document.querySelector('#student-previous').addEventListener('click', () => {
            if (currentStudentPage > 1) loadStudents(currentStudentPage - 1);
        });
        studentSearchInput.addEventListener('input', () => {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });
    </script>
    @endpush
</x-layouts.app>
