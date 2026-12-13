<x-layouts.app title="Courses">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <h1 class="text-3xl font-bold text-gray-800">
            Courses
        </h1>

        <a href="{{ route('courses.create') }}"
           class="inline-block rounded-md bg-blue-600 px-5 py-2 text-center font-medium text-white hover:bg-blue-700 transition">
            Create Course
        </a>

    </div>

    <div class="mb-6">
        <label for="course-search"
               class="mb-2 block text-sm font-medium text-gray-700">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
        >
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">

        <table class="w-full min-w-[800px] text-left text-sm text-gray-700">

            <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Duration</th>
                    <th class="px-4 py-3">Fee</th>
                    <th class="px-4 py-3">Difficulty</th>
                    <th class="px-4 py-3">Active</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results" class="divide-y divide-gray-200">

                @forelse($courses as $course)

                    <tr class="hover:bg-gray-50">

                        <td class="px-4 py-3">{{ $course->id }}</td>

                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ $course->name }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $course->duration }} weeks
                        </td>

                        <td class="px-4 py-3">
                            Rs. {{ number_format((float) $course->fee, 2) }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $course->difficulty }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $course->is_active ? 'Yes' : 'No' }}
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap">

                            <a href="{{ route('courses.show', $course) }}"
                               class="mr-2 text-blue-600 hover:underline">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="mr-2 text-green-600 hover:underline">
                                Edit
                            </a>

                            <x-delete-form
                                :action="route('courses.destroy', $course)"
                            />

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

        // Search courses
        async function searchCourses(search) {

            // Cancel the previous request
            if (courseController) {
                courseController.abort();
            }

            // Create a new controller
            courseController = new AbortController();

            try {
                // Build the search URL
                const params = new URLSearchParams({
                    search: search
                });

                // Send Fetch request
                const response = await fetch(
                    `{{ route('courses.search') }}?${params.toString()}`,
                    {
                        headers: {
                            'Accept': 'application/json'
                        },
                        signal: courseController.signal
                    }
                );

                // Check response status
                if (!response.ok) {
                    throw new Error('Failed to search courses.');
                }

                // Convert response to JSON
                const courses = await response.json();

                // Clear existing rows
                courseResults.innerHTML = '';

                // Display message if no courses found
                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    `;
                    return;
                }

                // Display matching courses
                courses.forEach(course => {
                    courseResults.appendChild(buildTableRow(course));
                });

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Search error:', error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-red-600">
                            Unable to load courses. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Build a table row
        function buildTableRow(course) {

            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.getAttribute('content');

            const row = document.createElement('tr');

            row.className = 'hover:bg-gray-50';

            row.innerHTML = `
                <td class="px-4 py-3">${course.id}</td>

                <td class="px-4 py-3 font-medium text-gray-900">
                    ${course.name}
                </td>

                <td class="px-4 py-3">${course.duration} weeks</td>

                <td class="px-4 py-3">
                    Rs. ${Number(course.fee).toFixed(2)}
                </td>

                <td class="px-4 py-3">${course.difficulty}</td>

                <td class="px-4 py-3">
                    ${course.is_active ? 'Yes' : 'No'}
                </td>

                <td class="px-4 py-3 whitespace-nowrap">
                    <a href="/courses/${course.id}"
                       class="mr-2 text-blue-600 hover:underline">
                        View
                    </a>

                    <a href="/courses/${course.id}/edit"
                       class="mr-2 text-green-600 hover:underline">
                        Edit
                    </a>

                    <form action="/courses/${course.id}"
                          method="POST"
                          class="inline-block"
                          onsubmit="return confirm('Are you sure you want to delete this record?')">

                        <input type="hidden" name="_token"
                               value="${csrfToken || ''}">

                        <input type="hidden" name="_method"
                               value="DELETE">

                        <button type="submit"
                                class="text-red-600 hover:underline">
                            Delete
                        </button>
                    </form>
                </td>
            `;

            return row;
        }

        // Debounced search
        searchInput.addEventListener('input', function() {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);

        });
    </script>

</x-layouts.app>
