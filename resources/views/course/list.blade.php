<x-layouts.app title="Courses">
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4 sm:p-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
            <div>
                <div class="text-2xl font-bold text-gray-900">
                    <h1>Courses</h1>
                </div>
                <p class="mt-1 text-sm text-gray-500">
                    Browse, search, and manage institute courses.
                </p>
            </div>

            <a href="{{ route('courses.create') }}"
               class="inline-flex justify-center items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 whitespace-nowrap transition">
                Create Course
            </a>
        </div>

        <div class="mb-5">
            <label for="course-search" class="block text-sm font-medium text-gray-700 mb-1">
                Search Courses
            </label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="block w-full md:max-w-sm rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
        </div>

        <p id="course-error" role="alert" class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" hidden></p>

        <div class="overflow-x-auto border border-gray-200 rounded-lg">
            <table class="w-full min-w-[750px] border-collapse text-left text-sm">
                <thead class="bg-gray-50 border-b border-gray-200 text-xs font-semibold uppercase tracking-wider text-gray-600">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Owner</th>
                        <th class="px-4 py-3">Duration</th>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Difficulty</th>
                        <th class="px-4 py-3">Active</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200 bg-white">
                    @forelse ($courses as $course)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 text-gray-700 whitespace-nowrap">{{ $course->id }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $course->user?->name ?? 'Unknown' }}</td>
                            <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $course->duration }} weeks</td>
                            <td class="px-4 py-3 text-gray-700 whitespace-nowrap">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $course->is_active ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @can('manage-course', $course)
                                    <div class="inline-flex items-center gap-3">
                                        <a href="{{ route('courses.show', $course) }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">View</a>
                                        <a href="{{ route('courses.edit', $course) }}" class="text-sm font-medium text-amber-600 hover:text-amber-800">Edit</a>
                                        <x-delete-form :action="route('courses.destroy', $course)" />
                                    </div>
                                @else
                                    <em class="text-xs text-gray-400">No access</em>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseError = document.querySelector('#course-error');
        const coursesSearchUrl = @json(route('courses.search'));

        let searchTimeout = null;
        let courseController = null;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const ownerName = course.user?.name ?? 'Unknown';
            const isActiveLabel = course.is_active ? 'Yes' : 'No';
            const badgeClass = course.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700';

            return `
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${escapeHtml(course.id)}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3 text-gray-600">${escapeHtml(ownerName)}</td>
                    <td class="px-4 py-3 text-gray-600 whitespace-nowrap">${escapeHtml(course.duration)} weeks</td>
                    <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3 text-gray-600 whitespace-nowrap">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ${badgeClass}">
                            ${isActiveLabel}
                        </span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="inline-flex items-center gap-3">
                            <a href="/courses/${encodeURIComponent(course.id)}" class="text-sm font-medium text-blue-600 hover:text-blue-800">View</a>
                            <a href="/courses/${encodeURIComponent(course.id)}/edit" class="text-sm font-medium text-amber-600 hover:text-amber-800">Edit</a>
                            <form action="/courses/${encodeURIComponent(course.id)}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-800 cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();
            courseError.hidden = true;
            courseError.textContent = '';

            try {
                const params = new URLSearchParams();
                if (search.trim() !== '') {
                    params.set('search', search.trim());
                }

                const query = params.toString();
                const url = query ? `${coursesSearchUrl}?${query}` : coursesSearchUrl;

                const response = await fetch(url, {
                    signal: courseController.signal,
                    headers: {
                        'Accept': 'application/json',
                    },
                });

                if (!response.ok) {
                    throw new Error(`Failed to search courses (HTTP ${response.status}).`);
                }

                const courses = await response.json();

                if (!Array.isArray(courses) || courses.length === 0) {
                    courseResults.innerHTML = '<tr><td colspan="8" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseError.textContent = error.message || 'An error occurred while searching courses.';
                courseError.hidden = false;
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            const searchTerm = this.value;

            searchTimeout = setTimeout(() => {
                searchCourses(searchTerm);
            }, 300);
        });
    </script>
</x-layouts.app>
