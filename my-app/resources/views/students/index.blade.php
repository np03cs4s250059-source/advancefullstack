<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Search and manage all students enrolled at the institute.</p>
        </div>
        <a href="{{ route('students.create') }}"
           class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 sm:w-auto">
            + Create Student
        </a>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 md:max-w-sm"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="bg-gray-100 text-xs uppercase tracking-wide text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200 text-gray-700">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex flex-col items-center gap-3 border-t border-gray-200 p-4 sm:flex-row sm:justify-between">
            <button
                type="button"
                id="student-previous"
                class="inline-flex w-full cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
                disabled
            >
                Previous
            </button>

            <span id="student-page" class="text-sm font-medium text-gray-600">
                Page 1
            </span>

            <button
                type="button"
                id="student-next"
                class="inline-flex w-full cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
            >
                Next
            </button>
        </div>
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
                        <td colspan="5" class="px-4 py-6 text-center text-red-600">Failed to load students. Please try again.</td>
                    </tr>
                `;
            }
        }

        function renderStudents(data) {
            let studentTableRows = '';

            if (data.students.length === 0) {
                studentTableRows = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td>
                    </tr>
                `;

                return studentTableRows;
            }

            data.students.forEach(student => {
                studentTableRows += `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-500">${student.id}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">${student.name}</td>
                        <td class="px-4 py-3">${student.email}</td>
                        <td class="whitespace-nowrap px-4 py-3">${student.phone}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <div class="flex items-center gap-2">
                                <a href="/students/${student.id}" class="rounded-md border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100">View</a>
                                <a href="/students/${student.id}/edit" class="rounded-md bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700">Edit</a>
                            </div>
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
