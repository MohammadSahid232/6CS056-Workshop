<x-layouts.app title="Students">
    <h1>Student List</h1>
    <p><a href="{{ route('students.create') }}">Create Student</a></p>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <p id="student-error" role="alert" style="color: red;" hidden></p>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Age</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination" style="margin-top: 12px;">
        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
            disabled
        >
            Next
        </button>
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
                        <td colspan="6">No students found.</td>
                    </tr>
                `;
                return studentTableRows;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

            data.students.forEach(student => {
                const ageDisplay = student.age ?? 'Not available';

                studentTableRows += `
                    <tr>
                        <td>${escapeHtml(student.id)}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>${escapeHtml(ageDisplay)}</td>
                        <td>
                            <a href="/students/${encodeURIComponent(student.id)}">View</a>
                            <a href="/students/${encodeURIComponent(student.id)}/edit">Edit</a>
                            <form action="/students/${encodeURIComponent(student.id)}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit">Delete</button>
                            </form>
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
