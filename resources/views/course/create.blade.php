<x-layouts.app title="Create Course">
    <div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
        <div class="text-2xl font-bold text-gray-900 mb-6">
            <h1>Create Course</h1>
        </div>

        <form action="{{ route('courses.store') }}" method="POST" class="space-y-5">
            @csrf
            @include('course._form', ['course' => new \App\Models\Course(['is_active' => true])])

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
                <button type="submit" class="inline-flex justify-center items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 cursor-pointer transition">
                    Create Course
                </button>
                <a href="{{ route('courses.index') }}" class="inline-flex justify-center items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-100 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>
