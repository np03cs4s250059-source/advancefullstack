@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="flex h-full items-center justify-center py-4 md:py-10">
    <div class="w-full max-w-md mx-auto rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-gray-900">Register</h2>
            <p class="mt-1 text-sm text-gray-500">Create an account to get started.</p>
        </div>

        <form method="POST" action="/register" class="space-y-5">
            @csrf

            <x-form-input name="name" label="Name" required autofocus />

            <x-form-input name="email" label="Email" type="email" required />

            <x-form-input name="password" label="Password" type="password" required />

            <x-form-input name="password_confirmation" label="Confirm Password" type="password" required />

            <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-blue-700">Register</button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Already have an account?
            <a href="/login" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">Log in</a>
        </p>
    </div>
</div>
@endsection
