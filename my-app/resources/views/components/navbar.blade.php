<nav class="app-navbar">
    <div class="app-navbar__inner">
        <a href="/" class="app-navbar__brand">Training Institute</a>

        <ul class="app-navbar__links">
            @guest
                <li>
                    <a href="/register" class="{{ request()->is('register') ? 'active' : '' }}">Register</a>
                </li>
                <li>
                    <a href="/login" class="{{ request()->is('login') ? 'active' : '' }}">Login</a>
                </li>
            @endguest

            @auth
                <li>
                    <a href="{{ route('students.index') }}"
                       class="{{ request()->routeIs('students.*') ? 'active' : '' }}">Students</a>
                </li>
                <li>
                    <a href="{{ route('courses.index') }}"
                       class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">Courses</a>
                </li>
                <li>
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit" class="app-navbar__logout">Log Out</button>
                    </form>
                </li>
            @endauth
        </ul>
    </div>
</nav>

<style>
    .app-navbar {
        background-color: #1f2937;
        padding: 0.9rem 0;
    }
    .app-navbar__inner {
        max-width: 1140px;
        margin: 0 auto;
        padding: 0 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .app-navbar__brand {
        color: #fff;
        font-weight: 700;
        font-size: 1.15rem;
        text-decoration: none;
    }
    .app-navbar__links {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }
    .app-navbar__links a,
    .app-navbar__logout {
        color: #fff;
        text-decoration: none;
        font-size: 1rem;
        background: none;
        border: 0;
        padding: 0;
        cursor: pointer;
        font-family: inherit;
    }
    .app-navbar__links a:hover,
    .app-navbar__logout:hover {
        text-decoration: underline;
    }
    .app-navbar__links a.active {
        text-decoration: underline;
        text-underline-offset: 4px;
    }
</style>