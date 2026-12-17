@extends('layouts.app')

@section('title', 'Log In')

@section('content')
<div class="flex h-full items-center justify-center py-4 md:py-10">
    <div class="w-full max-w-md mx-auto rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-gray-900">Log In</h2>
            <p class="mt-1 text-sm text-gray-500">Welcome back. Sign in to manage courses and students.</p>
        </div>

        <form method="POST" action="/login" class="space-y-5">
            @csrf

            <x-form-input name="email" label="Email" type="email" required autofocus />

            <x-form-input name="password" label="Password" type="password" required />

            <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-blue-700">Log In</button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Don't have an account?
            <a href="/register" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">Register</a>
        </p>
    </div>
</div>
@endsection
