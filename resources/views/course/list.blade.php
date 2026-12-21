@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Courses</h1><p class="mt-1 text-sm text-gray-500">Browse and search available courses.</p></div>
        <a href="{{ route('courses.create') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Create Course</a>
    </div>
    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">

    <div class="mb-4">
        <label for="course-search" class="block text-sm font-semibold text-gray-700">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..." class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
    </div>

    <div class="overflow-x-auto"><table class="w-full min-w-[700px] text-left text-sm">
        <thead class="bg-gray-50 text-gray-500">
            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <th class="whitespace-nowrap px-4 py-3 font-semibold">ID</th>
                <th class="whitespace-nowrap px-4 py-3 font-semibold">Name</th>
                <th class="whitespace-nowrap px-4 py-3 font-semibold">Duration</th>
                <th class="whitespace-nowrap px-4 py-3 font-semibold">Fee</th>
                <th class="whitespace-nowrap px-4 py-3 font-semibold">Difficulty</th>
                <th class="whitespace-nowrap px-4 py-3 font-semibold">Active</th>
                <th class="whitespace-nowrap px-4 py-3 font-semibold">Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
                    <td class="whitespace-nowrap px-4 py-3">{{ $course->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }}</td>
                    <td class="whitespace-nowrap px-4 py-3">{{ $course->fee }}</td>
                    <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>
                    <td class="whitespace-nowrap px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-semibold text-gray-800 hover:bg-gray-100">View</a>
                        <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-semibold text-gray-800 hover:bg-gray-100">Edit</a>

                        <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline-flex">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-red-100 px-3 py-1.5 text-sm font-semibold text-red-700 hover:bg-red-200">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table></div>

    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout;
        let searchController = null;

        async function searchCourses(search) {
            if (searchController) {
                searchController.abort();
            }
            searchController = new AbortController();

            const params = new URLSearchParams({ search: search });

            try {
                const response = await fetch(`/courses/search?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: searchController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = '<tr class="border-b border-gray-200 hover:bg-gray-50"><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                console.error('Course search failed:', error);
                courseResults.innerHTML = '<tr class="border-b border-gray-200 hover:bg-gray-50"><td colspan="7" class="px-4 py-6 text-center text-gray-500">Something went wrong. Please try again.</td></tr>';
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            const value = this.value;
            searchTimeout = setTimeout(function () {
                searchCourses(value);
            }, 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3">${course.id}</td>
                    <td class="whitespace-nowrap px-4 py-3">${course.name}</td>
                    <td class="whitespace-nowrap px-4 py-3">${course.duration}</td>
                    <td class="whitespace-nowrap px-4 py-3">${Number(course.fee).toFixed(2)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${course.difficulty}</td>
                    <td class="whitespace-nowrap px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <a href="/courses/${course.id}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-semibold text-gray-800 hover:bg-gray-100">View</a>
                        <a href="/courses/${course.id}/edit" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-semibold text-gray-800 hover:bg-gray-100">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline-flex" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-red-100 px-3 py-1.5 text-sm font-semibold text-red-700 hover:bg-red-200">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
@endsection
