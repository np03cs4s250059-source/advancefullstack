@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">Courses</h1>
        <p class="mt-1 text-sm text-gray-500">Browse, search and manage the courses offered by the institute.</p>
    </div>
    <a href="{{ route('courses.create') }}"
       class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 sm:w-auto">
        + Create Course
    </a>
</div>

<div class="rounded-lg border border-gray-200 bg-white shadow-sm">
    <div class="border-b border-gray-200 p-4">
        <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 md:max-w-sm"
        >
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[720px] text-left text-sm">
            <thead class="bg-gray-100 text-xs uppercase tracking-wide text-gray-600">
                <tr>
                    <th class="px-4 py-3 font-semibold">ID</th>
                    <th class="px-4 py-3 font-semibold">Name</th>
                    <th class="px-4 py-3 font-semibold">Duration</th>
                    <th class="px-4 py-3 font-semibold">Fee</th>
                    <th class="px-4 py-3 font-semibold">Difficulty</th>
                    <th class="px-4 py-3 font-semibold">Active</th>
                    <th class="px-4 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody id="course-results" class="divide-y divide-gray-200 text-gray-700">
                @forelse($courses as $course)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-500">{{ $course->id }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} weeks</td>
                        <td class="whitespace-nowrap px-4 py-3">{{ number_format($course->fee, 2) }}</td>
                        <td class="px-4 py-3">{{ $course->difficulty }}</td>
                        <td class="px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('courses.show', $course) }}" class="rounded-md border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100">View</a>
                                <a href="{{ route('courses.edit', $course) }}" class="rounded-md bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700">Edit</a>
                                <x-delete-form :action="route('courses.destroy', $course)" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');

    let searchTimeout;
    let courseController = null;

    async function searchCourses(search) {
        // Abort the previous request before sending a new one.
        if (courseController) {
            courseController.abort();
        }
        courseController = new AbortController();

        // Build URLSearchParams with the search term.
        const params = new URLSearchParams({ search: search });

        try {
            // Send a fetch request to the /courses/search route.
            const response = await fetch(`/courses/search?${params}`, {
                headers: { 'Accept': 'application/json' },
                signal: courseController.signal,
            });

            // Handle server error responses.
            if (!response.ok) {
                throw new Error(`Server responded with status ${response.status}`);
            }

            const courses = await response.json();

            // Update the table with the returned data.
            if (courses.length === 0) {
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                    </tr>
                `;
                return;
            }

            // Use buildTableRow to build a <tr> element for each course.
            courseResults.innerHTML = courses.map(buildTableRow).join('');
        } catch (error) {
            // A cancelled request is not an error.
            if (error.name === 'AbortError') {
                return;
            }

            // Handle network failures and server errors.
            console.error(error);
            courseResults.innerHTML = `
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-red-600">Failed to load courses. Please try again.</td>
                </tr>
            `;
        }
    }

    searchInput.addEventListener('input', function () {
        // Clear a previous timeout.
        clearTimeout(searchTimeout);

        // Create a new timeout and assign it to the searchTimeout variable.
        searchTimeout = setTimeout(() => {
            searchCourses(this.value);
        }, 300);
    });

    function buildTableRow(course) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        return `
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 text-gray-500">${course.id}</td>
                <td class="px-4 py-3 font-medium text-gray-900">${course.name}</td>
                <td class="whitespace-nowrap px-4 py-3">${course.duration} weeks</td>
                <td class="whitespace-nowrap px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>
                <td class="px-4 py-3">${course.difficulty}</td>
                <td class="px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>
                <td class="whitespace-nowrap px-4 py-3">
                    <div class="flex items-center gap-2">
                        <a href="/courses/${course.id}" class="rounded-md border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100">View</a>
                        <a href="/courses/${course.id}/edit" class="rounded-md bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="inline-flex cursor-pointer items-center rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        `;
    }
</script>
@endsection
