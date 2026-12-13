<x-layouts.app title="Students">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <h1 class="text-3xl font-bold text-gray-800">
            Students
        </h1>

        <a href="{{ route('students.create') }}"
           class="inline-block rounded-md bg-blue-600 px-5 py-2 text-center font-medium text-white hover:bg-blue-700 transition">
            Create Student
        </a>

    </div>

    <!-- Student Search -->
    <div class="mb-6">

        <label for="student-search"
               class="mb-2 block text-sm font-medium text-gray-700">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by student name..."
            class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
        >

    </div>

    <!-- Student Table -->
    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">

        <table class="w-full min-w-[650px] text-left text-sm text-gray-700">

            <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody id="student-results" class="divide-y divide-gray-200">

                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                        Loading students...
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    <div class="mt-6 flex flex-wrap items-center justify-center gap-4">

        <button
            type="button"
            id="previous-page"
            disabled
            class="rounded-md bg-gray-200 px-4 py-2 text-gray-700 hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50"
        >
            Previous
        </button>

        <span id="page-info" class="text-sm font-medium text-gray-700">
            Page 1
        </span>

        <button
            type="button"
            id="next-page"
            disabled
            class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
        >
            Next
        </button>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.querySelector('#student-search');
            const studentResults = document.querySelector('#student-results');

            const previousButton = document.querySelector('#previous-page');
            const nextButton = document.querySelector('#next-page');
            const pageInfo = document.querySelector('#page-info');

            let currentPage = 1;
            let lastPage = 1;
            let searchTimeout;
            let studentController = null;

            // Load students
            async function loadStudents(page = 1) {

                if (studentController) {
                    studentController.abort();
                }

                studentController = new AbortController();

                currentPage = page;

                try {

                    const params = new URLSearchParams({
                        search: searchInput.value,
                        page: page
                    });

                    const response = await fetch(
                        `{{ route('students.data') }}?${params.toString()}`,
                        {
                            headers: {
                                'Accept': 'application/json'
                            },
                            signal: studentController.signal
                        }
                    );

                    if (!response.ok) {
                        throw new Error('Failed to load students.');
                    }

                    const data = await response.json();

                    displayStudents(data.students);

                    currentPage = data.current_page;
                    lastPage = data.last_page;

                    updatePagination();

                } catch (error) {

                    if (error.name === 'AbortError') {
                        return;
                    }

                    console.error('Student loading error:', error);

                    studentResults.innerHTML = `
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-red-600">
                                Unable to load students. Please try again.
                            </td>
                        </tr>
                    `;
                }
            }

            // Display students
            function displayStudents(students) {

                studentResults.innerHTML = '';

                if (students.length === 0) {

                    studentResults.innerHTML = `
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                No students found.
                            </td>
                        </tr>
                    `;

                    return;
                }

                students.forEach(student => {

                    studentResults.appendChild(buildStudentRow(student));

                });
            }

            // Build student table row
            function buildStudentRow(student) {

                const row = document.createElement('tr');

                row.className = 'hover:bg-gray-50';

                const csrfToken = document.querySelector(
                    'meta[name="csrf-token"]'
                )?.getAttribute('content');

                row.innerHTML = `
                    <td class="px-4 py-3">${student.id}</td>

                    <td class="px-4 py-3 font-medium text-gray-900"></td>

                    <td class="px-4 py-3"></td>

                    <td class="px-4 py-3"></td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        <a href="/students/${student.id}"
                           class="mr-2 text-blue-600 hover:underline">
                            View
                        </a>

                        <a href="/students/${student.id}/edit"
                           class="mr-2 text-green-600 hover:underline">
                            Edit
                        </a>

                        <form action="/students/${student.id}"
                              method="POST"
                              class="inline-block"
                              onsubmit="return confirm('Are you sure you want to delete this student?')">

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

                // Safely display student information
                row.children[1].textContent = student.name;
                row.children[2].textContent = student.email;
                row.children[3].textContent = student.phone;

                return row;
            }

            // Update pagination buttons
            function updatePagination() {

                pageInfo.textContent =
                    `Page ${currentPage} of ${lastPage}`;

                previousButton.disabled = currentPage <= 1;

                nextButton.disabled = currentPage >= lastPage;
            }

            // Search students with debounce
            searchInput.addEventListener('input', function () {

                clearTimeout(searchTimeout);

                searchTimeout = setTimeout(function () {

                    loadStudents(1);

                }, 300);

            });

            // Previous page
            previousButton.addEventListener('click', function () {

                if (currentPage > 1) {
                    loadStudents(currentPage - 1);
                }

            });

            // Next page
            nextButton.addEventListener('click', function () {

                if (currentPage < lastPage) {
                    loadStudents(currentPage + 1);
                }

            });

            // Load students when page opens
            loadStudents();

        });
    </script>

</x-layouts.app>
