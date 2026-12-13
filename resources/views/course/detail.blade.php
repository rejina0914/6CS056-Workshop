<x-layouts.app title="Course Details">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            Course Details
        </h1>

        <p class="mt-2 text-gray-500">
            View information about this course.
        </p>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            <div>
                <p class="text-sm font-medium text-gray-500">ID</p>
                <p class="mt-1 text-lg text-gray-900">{{ $course->id }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Name</p>
                <p class="mt-1 text-lg font-semibold text-gray-900">
                    {{ $course->name }}
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm font-medium text-gray-500">Description</p>
                <p class="mt-1 text-gray-900">
                    {{ $course->description }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Duration</p>
                <p class="mt-1 text-gray-900">
                    {{ $course->duration }} weeks
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Fee</p>
                <p class="mt-1 text-gray-900">
                    Rs. {{ number_format((float) $course->fee, 2) }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Difficulty</p>
                <p class="mt-1 text-gray-900">
                    {{ $course->difficulty }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Active</p>
                <p class="mt-1 text-gray-900">
                    {{ $course->is_active ? 'Yes' : 'No' }}
                </p>
            </div>

        </div>

        <div class="mt-6 flex flex-wrap gap-3 border-t border-gray-200 pt-5">

            <a href="{{ route('courses.edit', $course) }}"
               class="rounded-md bg-blue-600 px-5 py-2 font-medium text-white hover:bg-blue-700 transition">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="rounded-md bg-gray-200 px-5 py-2 font-medium text-gray-700 hover:bg-gray-300 transition">
                Back to Courses
            </a>

        </div>

    </div>

</x-layouts.app>
