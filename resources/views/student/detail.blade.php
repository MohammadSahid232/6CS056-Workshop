<x-layouts.app title="Student Details">
    <div class="w-full max-w-3xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
        <div class="text-2xl font-bold text-gray-900 mb-6">
            <h1>Student Details</h1>
        </div>

        <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <dt class="text-sm font-medium text-gray-500">ID</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->id }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Name</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->name }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Email</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900 break-all">{{ $student->email }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Phone</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->phone }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Date of Birth</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Age</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
            </div>

            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Address</dt>
                <dd class="mt-1 text-sm text-gray-800 leading-relaxed">{{ $student->address }}</dd>
            </div>
        </dl>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 mt-8 pt-6 border-t border-gray-200">
            <a href="{{ route('students.edit', $student) }}" class="inline-flex justify-center items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition">
                Edit Student
            </a>
            <a href="{{ route('students.index') }}" class="inline-flex justify-center items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-100 transition">
                Back to Students
            </a>
        </div>
    </div>
</x-layouts.app>
