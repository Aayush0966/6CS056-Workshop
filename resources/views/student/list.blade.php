@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Students</h1><p class="mt-1 text-sm text-gray-500">Browse and search registered students.</p></div>
        <a href="{{ route('students.create') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Create Student</a>
    </div>
    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">

    <div class="mb-4">
        <label for="student-search" class="block text-sm font-semibold text-gray-700">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students..." class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
    </div>

    <div class="overflow-x-auto"><table class="w-full min-w-[700px] text-left text-sm">
        <thead class="bg-gray-50 text-gray-500">
            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <th class="whitespace-nowrap px-4 py-3 font-semibold">ID</th>
                <th class="whitespace-nowrap px-4 py-3 font-semibold">Name</th>
                <th class="whitespace-nowrap px-4 py-3 font-semibold">Email</th>
                <th class="whitespace-nowrap px-4 py-3 font-semibold">Phone</th>
                <th class="whitespace-nowrap px-4 py-3 font-semibold">Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table></div>

    <div id="student-pagination" class="mt-4 flex items-center gap-3">
        <button type="button" id="student-previous" disabled class="inline-flex cursor-pointer items-center justify-center rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50">Previous</button>
        <span id="student-page" class="text-sm font-medium text-gray-700">Page 1</span>
        <button type="button" id="student-next" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
    </div>

    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        async function loadStudents(page = 1) {
            const search = document.querySelector('#student-search').value;

            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            const params = new URLSearchParams({ search: search, page: page });

            try {
                const response = await fetch(`/students/data?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const data = await response.json();

                document.querySelector('#student-table-body').innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                console.error('Student loading failed:', error);
                document.querySelector('#student-table-body').innerHTML =
                    '<tr class="border-b border-gray-200 hover:bg-gray-50"><td colspan="5" class="px-4 py-6 text-center text-gray-500">Something went wrong. Please try again.</td></tr>';
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr class="border-b border-gray-200 hover:bg-gray-50"><td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>';
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return data.students.map(student => `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3">${student.id}</td>
                    <td class="whitespace-nowrap px-4 py-3">${student.name}</td>
                    <td class="whitespace-nowrap px-4 py-3">${student.email}</td>
                    <td class="whitespace-nowrap px-4 py-3">${student.phone}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <a href="/students/${student.id}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-semibold text-gray-800 hover:bg-gray-100">View</a>
                        <a href="/students/${student.id}/edit" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-semibold text-gray-800 hover:bg-gray-100">Edit</a>
                        <form action="/students/${student.id}" method="POST" class="inline-flex" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-red-100 px-3 py-1.5 text-sm font-semibold text-red-700 hover:bg-red-200">Delete</button>
                        </form>
                    </td>
                </tr>
            `).join('');
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            pageLabel.textContent = `Page ${currentStudentPage}`;
            previousButton.disabled = currentStudentPage === 1;
            nextButton.disabled = currentStudentPage === lastStudentPage;
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 300);
        });
    </script>
@endsection
