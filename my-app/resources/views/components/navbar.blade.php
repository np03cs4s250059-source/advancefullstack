@php
    $linkBase = 'block rounded-md px-3 py-2 text-sm font-medium transition-colors';
    $linkIdle = 'text-gray-300 hover:bg-gray-700 hover:text-white';
    $linkActive = 'bg-gray-700 text-white';
@endphp

<nav class="bg-gray-900 text-white shadow">
    <div class="mx-auto flex w-full flex-col gap-3 px-4 py-3 sm:px-6 md:flex-row md:items-center md:justify-between lg:max-w-6xl lg:px-8">
        <a href="/" class="text-lg font-bold tracking-tight text-white md:text-xl">Training Institute</a>

        <ul class="flex flex-wrap items-center gap-2">
            @guest
                <li>
                    <a href="/register" class="{{ $linkBase }} {{ request()->is('register') ? $linkActive : $linkIdle }}">Register</a>
                </li>
                <li>
                    <a href="/login" class="{{ $linkBase }} {{ request()->is('login') ? $linkActive : $linkIdle }}">Login</a>
                </li>
            @endguest

            @auth
                <li>
                    <a href="{{ route('students.index') }}"
                       class="{{ $linkBase }} {{ request()->routeIs('students.*') ? $linkActive : $linkIdle }}">Students</a>
                </li>
                <li>
                    <a href="{{ route('courses.index') }}"
                       class="{{ $linkBase }} {{ request()->routeIs('courses.*') ? $linkActive : $linkIdle }}">Courses</a>
                </li>
                <li>
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit" class="{{ $linkBase }} {{ $linkIdle }} cursor-pointer">Log Out</button>
                    </form>
                </li>
            @endauth
        </ul>
    </div>
</nav>
