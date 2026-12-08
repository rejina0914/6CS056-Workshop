<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">
        Create Course
    </a>

    <div class="form-group" style="margin-top: 20px; margin-bottom: 20px;">
        <label for="course-search" style="display: block; margin-bottom: 8px;">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>Rs. {{ number_format((float) $course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}">
                            View
                        </a>

                        <a href="{{ route('courses.edit', $course) }}">
                            Edit
                        </a>

                        <x-delete-form
                            :action="route('courses.destroy', $course)"
                        />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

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
                            <td colspan="7">No courses found.</td>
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
                        <td colspan="7">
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

            row.innerHTML = `
                <td>${course.id}</td>
                <td>${course.name}</td>
                <td>${course.duration} weeks</td>
                <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                <td>${course.difficulty}</td>
                <td>${course.is_active ? 'Yes' : 'No'}</td>

                <td>
                    <a href="/courses/${course.id}">View</a>

                    <a href="/courses/${course.id}/edit">Edit</a>

                    <form action="/courses/${course.id}"
                          method="POST"
                          class="inline-form"
                          onsubmit="return confirm('Are you sure you want to delete this record?')">

                        <input type="hidden" name="_token"
                               value="${csrfToken || ''}">

                        <input type="hidden" name="_method"
                               value="DELETE">

                        <button type="submit" class="btn">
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
