<x-layouts.app title="Welcome">
    <div class="space-y-6">
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
                Training Institute Management System
            </h1>
            <p class="mt-2 text-sm sm:text-base text-gray-600 max-w-3xl">
                Manage students and courses securely with role-based access control, course ownership, and Laravel Gates.
            </p>

            @auth
                <div class="mt-6 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('courses.index') }}" class="inline-flex justify-center items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition">
                        Manage Courses
                    </a>
                    <a href="{{ route('students.index') }}" class="inline-flex justify-center items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-100 transition">
                        Manage Students
                    </a>
                </div>
            @endauth

            @guest
                <div class="mt-6 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('login') }}" class="inline-flex justify-center items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex justify-center items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-100 transition">
                        Register
                    </a>
                </div>
            @endguest
        </div>

        @auth
            @php
                $user = auth()->user();
                $studentCount = \App\Models\Student::count();
                $courseQuery = $user->role === 'admin' ? \App\Models\Course::query() : $user->courses();
                $courseCount = (clone $courseQuery)->count();
                $latestStudents = \App\Models\Student::latest()->take(3)->get();
                $latestCourses = $courseQuery->latest()->take(3)->get();
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-5">
                    <p class="text-sm font-medium text-gray-500">Students</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900">{{ $studentCount }}</p>
                </div>

                <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-5">
                    <p class="text-sm font-medium text-gray-500">{{ $user->role === 'admin' ? 'All Courses' : 'My Courses' }}</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900">{{ $courseCount }}</p>
                </div>

                <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-5">
                    <p class="text-sm font-medium text-gray-500">Signed In As</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900">{{ ucfirst($user->role) }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Latest Students</h3>
                    @if ($latestStudents->isEmpty())
                        <p class="text-sm text-gray-500">No students available yet.</p>
                    @else
                        <ul class="divide-y divide-gray-200 text-sm">
                            @foreach ($latestStudents as $student)
                                <li class="py-2.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                                    <span class="font-medium text-gray-900">{{ $student->name }}</span>
                                    <span class="text-gray-500">{{ $student->email }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Latest Courses</h3>
                    @if ($latestCourses->isEmpty())
                        <p class="text-sm text-gray-500">No courses available yet.</p>
                    @else
                        <ul class="divide-y divide-gray-200 text-sm">
                            @foreach ($latestCourses as $course)
                                <li class="py-2.5 flex items-center justify-between gap-2">
                                    <span class="font-medium text-gray-900">{{ $course->name }}</span>
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700">{{ $course->difficulty }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        @endauth
    </div>
</x-layouts.app>
