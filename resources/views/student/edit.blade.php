@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
<div class="w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6 mx-auto">
    <h1 class="mb-6 text-2xl font-bold text-gray-900 sm:text-3xl">Edit Student</h1>
    @include('partials.errors')
    <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-semibold text-gray-700" for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $student.name) }}" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" >
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700" for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $student.email) }}" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" >
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700" for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $student.phone) }}" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" >
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700" for="address">Address</label>
            <textarea id="address" name="address" rows="3" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">{{ old('address', $student.address) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700" for="date_of_birth">Date of Birth</label>
            <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : '') }}" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" >
        </div>
        <div class="flex flex-col gap-3 pt-2 sm:flex-row">
            <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Update Student</button>
            <a href="{{ route('students.index') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-300">Back to Students</a>
        </div>
    </form>
</div>
@endsection
