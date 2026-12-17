<x-layouts.app title="Student Details">
    <div class="mx-auto w-full md:max-w-3xl">
        <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">Student Details</h1>
                <p class="mt-1 text-sm text-gray-500">Full information about this student.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('students.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 sm:w-auto">Back to Students</a>
                <a href="{{ route('students.edit', $student) }}" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 sm:w-auto">Edit Student</a>
            </div>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm md:p-8">
            <div class="mb-6 border-b border-gray-100 pb-4">
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Student Name</p>
                <p class="mt-1 text-xl font-bold text-gray-900">{{ $student->name }}</p>
            </div>

            <dl class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">ID</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->id }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Email</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900 break-all">{{ $student->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Phone</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->phone }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Date of Birth</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Age</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Address</dt>
                    <dd class="mt-1 text-sm leading-relaxed text-gray-700">{{ $student->address }}</dd>
                </div>
            </dl>
        </div>
    </div>
</x-layouts.app>
