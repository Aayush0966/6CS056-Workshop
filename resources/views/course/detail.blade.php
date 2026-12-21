@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <h1 class="mb-6 text-2xl font-bold text-gray-900 sm:text-3xl">Course Details</h1>
    <div class="w-full rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div><dt class="text-sm font-medium text-gray-500">ID</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->id }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Name</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->name }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Description</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->description }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Duration</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->duration }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Fee</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->fee }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Difficulty</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->difficulty }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Active</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd></div>
        </dl>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('courses.edit', $course) }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Edit</a>
            <a href="{{ route('courses.index') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-300">Back</a>
        </div>
    </div>
@endsection
