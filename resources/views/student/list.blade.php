<x-layouts.app title="Students">
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4 sm:p-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
            <div>
                <div class="text-2xl font-bold text-gray-900">
                    <h1>Student List</h1>
                </div>
                <p class="mt-1 text-sm text-gray-500">
                    Browse, search, and manage registered students.
                </p>
            </div>

            <a href="{{ route('students.create') }}"
               class="inline-flex justify-center items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 whitespace-nowrap transition">
                Create Student
            </a>
        </div>

        <div class="mb-5">
            <label for="student-search" class="block text-sm font-medium text-gray-700 mb-1">
                Search Students
            </label>
            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="block w-full md:max-w-sm rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
        </div>

        <p id="student-error" role="alert" class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" hidden></p>

        <div class="overflow-x-auto border border-gray-200 rounded-lg">
            <table class="w-full min-w-[700px] border-collapse text-left text-sm">
                <thead class="bg-gray-50 border-b border-gray-200 text-xs font-semibold uppercase tracking-wider text-gray-600">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Age</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200 bg-white">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-6 pt-4 border-t border-gray-200">
            <button
                type="button"
                id="student-previous"
                disabled
                class="w-full sm:w-auto inline-flex justify-center items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-100 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed transition"
            >
                Previous
            </button>

            <span id="student-page" class="text-sm font-medium text-gray-600">
                Page 1
            </span>

            <button
                type="button"
                id="student-next"
                disabled
                class="w-full sm:w-auto inline-flex justify-center items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-100 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed transition"
            >
                Next
            </button>
        </div>
    </div>

    <script>
        const studentSearchInput = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const studentError = document.querySelector('#student-error');
        const studentsDataUrl = @json(route('students.data'));

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function renderStudents(data) {
            let studentTableRows = '';

            if (!Array.isArray(data.students) || data.students.length === 0) {
                studentTableRows = `
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">No students found.</td>
                    </tr>
                `;
                return studentTableRows;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

            data.students.forEach(student => {
                const ageDisplay = student.age ?? 'Not available';

                studentTableRows += `
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${escapeHtml(student.id)}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3 text-gray-600">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3 text-gray-600 whitespace-nowrap">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-3 text-gray-600 whitespace-nowrap">${escapeHtml(ageDisplay)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="inline-flex items-center gap-3">
                                <a href="/students/${encodeURIComponent(student.id)}" class="text-sm font-medium text-blue-600 hover:text-blue-800">View</a>
                                <a href="/students/${encodeURIComponent(student.id)}/edit" class="text-sm font-medium text-amber-600 hover:text-amber-800">Edit</a>
                                <form action="/students/${encodeURIComponent(student.id)}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-800 cursor-pointer">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentPage, lastPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            // Disable Previous on the first page.
            previousButton.disabled = currentPage <= 1;

            // Disable Next on the last page.
            nextButton.disabled = currentPage >= lastPage;

            // Display the current page.
            pageLabel.textContent = `Page ${currentPage}`;
        }

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();
            studentError.hidden = true;
            studentError.textContent = '';

            try {
                const search = studentSearchInput.value.trim();
                const params = new URLSearchParams();

                if (search !== '') {
                    params.set('search', search);
                }
                params.set('page', String(page));

                const url = `${studentsDataUrl}?${params.toString()}`;

                const response = await fetch(url, {
                    signal: studentController.signal,
                    headers: {
                        'Accept': 'application/json',
                    },
                });

                if (!response.ok) {
                    throw new Error(`Failed to load students (HTTP ${response.status}).`);
                }

                const data = await response.json();

                studentTableBody.innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                studentError.textContent = error.message || 'An error occurred while loading students.';
                studentError.hidden = false;
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document
            .querySelector('#student-next')
            .addEventListener('click', function () {
                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });

        document
            .querySelector('#student-previous')
            .addEventListener('click', function () {
                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

        studentSearchInput.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>
</x-layouts.app>
