<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(): Collection
    {
        return Course::all();
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration' => ['required', 'integer', 'min:1'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $course = Course::create($validated);

        return response()->json($course, 201);
    }

    public function show(Course $course): Course
    {
        return $course;
    }

    public function update(Request $request, Course $course): Course
    {
        $required = $request->isMethod('put')
            ? ['required']
            : ['sometimes', 'required'];

        $validated = $request->validate([
            'name' => [...$required, 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'duration' => [...$required, 'integer', 'min:1'],
            'fee' => [...$required, 'numeric', 'min:0'],
            'difficulty' => [...$required, Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $course->update($validated);

        return $course->refresh();
    }

    public function destroy(Course $course): JsonResponse
    {
        $course->delete();

        return response()->json(null, 204);
    }
}
