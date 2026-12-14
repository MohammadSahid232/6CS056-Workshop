<x-layouts.app title="Access Denied">
    <div class="w-full max-w-lg mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-8 text-center">
        <h1 class="text-5xl font-bold text-red-600">403</h1>
        <h2 class="mt-2 text-xl font-semibold text-gray-900">Access Denied</h2>
        <p class="mt-3 text-sm text-gray-600">
            You do not have permission to access this resource. You can only view, edit, or delete courses that
            <strong class="text-gray-900">you created</strong>.
        </p>
        <div class="mt-6">
            <a href="{{ route('courses.index') }}" class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition">
                &larr; Back to My Courses
            </a>
        </div>
    </div>
</x-layouts.app>
