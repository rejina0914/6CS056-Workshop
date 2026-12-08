<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    <!-- Student Search -->
    <div class="form-group" style="margin-top: 20px; margin-bottom: 20px;">

        <label for="student-search" style="display: block; margin-bottom: 8px;">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by student name..."
        >

    </div>

    <!-- Student Table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-results">
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <!-- Pagination -->
    <div style="margin-top: 20px;">

        <button type="button" id="previous-page" disabled>
            Previous
        </button>

        <span id="page-info" style="margin: 0 10px;">
            Page 1
        </span>

        <button type="button" id="next-page" disabled>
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
                            <td colspan="5">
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
                            <td colspan="5">No students found.</td>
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

                const csrfToken = document.querySelector(
                    'meta[name="csrf-token"]'
                )?.getAttribute('content');

                row.innerHTML = `
                    <td>${student.id}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>
                        <a href="/students/${student.id}">View</a>

                        <a href="/students/${student.id}/edit">Edit</a>

                        <form action="/students/${student.id}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this student?')">

                            <input type="hidden" name="_token"
                                   value="${csrfToken || ''}">

                            <input type="hidden" name="_method"
                                   value="DELETE">

                            <button type="submit">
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
