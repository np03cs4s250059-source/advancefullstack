<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Training Institute</title>
</head>
<body style="margin:0; font-family: sans-serif;">
    <x-navbar />

    <main style="max-width:1140px; margin:2rem auto; padding:0 1rem;">
        <h1>Training Institute</h1>

        @guest
            <p>Please <a href="/login">log in</a> or <a href="/register">register</a> to manage courses and students.</p>
        @endguest

        @auth
            <p>Welcome, {{ auth()->user()->name }}.</p>
            <p><a href="{{ route('courses.index') }}">Go to Courses</a> | <a href="{{ route('students.index') }}">Go to Students</a></p>
        @endauth
    </main>
</body>
</html>