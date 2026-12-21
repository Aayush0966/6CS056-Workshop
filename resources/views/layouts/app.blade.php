<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-gray-50 font-sans text-gray-900">
    <nav class="bg-gray-900 text-white">
        <div class="mx-auto flex w-full max-w-6xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <a href="{{ route('courses.index') }}" class="text-lg font-bold">Training Institute</a>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('students.index') }}" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}">Students</a>
                <a href="{{ route('courses.index') }}" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}">Courses</a>
            </div>
        </div>
    </nav>
    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6 sm:px-6 md:py-8 lg:px-8">
        @if(session('success'))
            <div class="mb-6 rounded-md border border-green-300 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
    <footer class="border-t border-gray-200 bg-white px-4 py-4 text-center text-sm text-gray-500">Training Institute Management System</footer>
</body>
</html>
