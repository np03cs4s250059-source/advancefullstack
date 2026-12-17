@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
<div class="mx-auto w-full md:max-w-2xl">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">Edit Course</h1>
        <p class="mt-1 text-sm text-gray-500">Update the details of <span class="font-medium text-gray-700">{{ $course->name }}</span>.</p>
    </div>

    <form action="{{ route('courses.update', $course) }}" method="POST"
          class="space-y-5 rounded-lg border border-gray-200 bg-white p-5 shadow-sm md:p-8">
        @csrf
        @method('PUT')

        @include('course._form')

        <div class="flex flex-col gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('courses.show', $course) }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 sm:w-auto">Cancel</a>
            <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 sm:w-auto">Update Course</button>
        </div>
    </form>
</div>
@endsection
