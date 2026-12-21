@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
<div class="w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6 mx-auto">
    <h1 class="mb-6 text-2xl font-bold text-gray-900 sm:text-3xl">Edit Course</h1>
    @include('partials.errors')
    <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-semibold text-gray-700" for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $course->name) }}" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" >
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700" for="description">Description</label>
            <textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">{{ old('description', $course->description) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700" for="duration">Duration</label>
            <input type="number" id="duration" name="duration" value="{{ old('duration', $course->duration) }}" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" >
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700" for="fee">Fee</label>
            <input type="number" id="fee" name="fee" value="{{ old('fee', $course->fee) }}" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" step="0.01">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700" for="difficulty">Difficulty</label>
            <select id="difficulty" name="difficulty" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                @foreach(['Easy', 'Medium', 'Hard'] as $level)
                    <option value="{{ $level }}" {{ old('difficulty', $course->difficulty) === $level ? 'selected' : '' }}>{{ $level }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-2">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" id="is_active" name="is_active" value="1" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" {{ old('is_active', $course->is_active) ? 'checked' : '' }}>
            <label for="is_active" class="text-sm font-medium text-gray-700">Active</label>
        </div>
        <div class="flex flex-col gap-3 pt-2 sm:flex-row">
            <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Update Course</button>
            <a href="{{ route('courses.index') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-300">Back to Courses</a>
        </div>
    </form>
</div>
@endsection
