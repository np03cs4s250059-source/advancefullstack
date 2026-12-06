<x-layouts.app title="Students">
    <h1>Students</h1>
    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <input
        type="search"
        id="student-search"
        placeholder="Search students..."
    >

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
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination">
        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
        >
            Next
        </button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        const studentTableBody = document.querySelector('#student-table-body');

        async function loadStudents(page = 1) {
            // Get the current search value.
            const search = document.querySelector('#student-search').value;

            // Build the URL containing search and page.
            const params = new URLSearchParams();
            if (search) {
                params.append('search', search);
            }
            params.append('page', page);
            const url = `/students/data?${params}`;

            // Abort the previous request.
            if (studentController) {
                studentController.abort();
            }

            // Create a new AbortController.
            studentController = new AbortController();

            try {
                // Send the Fetch request.
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal,
                });

                // Check whether the response was successful.
                if (!response.ok) {
                    throw new Error(`Server responded with status ${response.status}`);
                }

                // Convert the response to JSON.
                const data = await response.json();

                // Render the students.
                studentTableBody.innerHTML = renderStudents(data);

                // Update the pagination state variables.
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                // Update the pagination information.
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === "AbortError") {
                    return;
                }

                // Handle a genuine request error.
                console.error(error);
                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5">Failed to load students. Please try again.</td>
                    </tr>
                `;
            }
        }

        function renderStudents(data) {
            let studentTableRows = '';

            if (data.students.length === 0) {
                studentTableRows = `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;

                return;
            }

            data.students.forEach(student => {
                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${student.name}</td>
                        <td>${student.email}</td>
                        <td>${student.phone}</td>
                        <td>
                            <a href="/students/${student.id}">View</a>
                            <a href="/students/${student.id}/edit">Edit</a>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton =
                document.querySelector("#student-previous");

            const nextButton =
                document.querySelector("#student-next");

            const pageLabel =
                document.querySelector("#student-page");

            // Disable Previous on the first page.
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on the last page.
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display the current page.
            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        document.addEventListener("DOMContentLoaded", function () {
            // Load the first page of students.
            loadStudents(1);
        });

        document
            .querySelector("#student-next")
            .addEventListener("click", function () {
                // Make sure the current page is not already the last page.
                if (currentStudentPage >= lastStudentPage) {
                    return;
                }

                // Load the next page.
                loadStudents(currentStudentPage + 1);
            });

        document
            .querySelector("#student-previous")
            .addEventListener("click", function () {
                // Make sure the current page is not page 1.
                if (currentStudentPage <= 1) {
                    return;
                }

                // Load the previous page.
                loadStudents(currentStudentPage - 1);
            });

        document
            .querySelector("#student-search")
            .addEventListener("input", function () {
                // Cancel the previous timeout.
                clearTimeout(studentSearchTimeout);

                // Start a new timeout and load page 1 after it.
                studentSearchTimeout = setTimeout(() => {
                    loadStudents(1);
                }, 300);
            });
    </script>
</x-layouts.app>
