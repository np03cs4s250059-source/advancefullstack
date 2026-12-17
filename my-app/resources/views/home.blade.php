<x-layouts.app title="Home">
    <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm md:p-10">
        <h1 class="text-2xl font-bold text-gray-900 md:text-4xl">Training Institute</h1>

        @guest
            <p class="mt-3 text-gray-600">Please log in or register to manage courses and students.</p>
            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <a href="/login" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 sm:w-auto">Log In</a>
                <a href="/register" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 sm:w-auto">Register</a>
            </div>
        @endguest

        @auth
            <p class="mt-3 text-gray-600">Welcome, <span class="font-semibold text-gray-900">{{ auth()->user()->name }}</span>.</p>
            <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                <a href="{{ route('courses.index') }}" class="block rounded-lg border border-gray-200 p-5 hover:border-blue-300 hover:bg-blue-50">
                    <p class="text-lg font-semibold text-gray-900">Go to Courses</p>
                    <p class="mt-1 text-sm text-gray-500">View, create and manage courses.</p>
                </a>
                <a href="{{ route('students.index') }}" class="block rounded-lg border border-gray-200 p-5 hover:border-blue-300 hover:bg-blue-50">
                    <p class="text-lg font-semibold text-gray-900">Go to Students</p>
                    <p class="mt-1 text-sm text-gray-500">Search and manage enrolled students.</p>
                </a>
            </div>
        @endauth
    </section>
</x-layouts.app>
