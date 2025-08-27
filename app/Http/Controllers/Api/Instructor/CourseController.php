<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Http\Requests\CreateCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of courses created by the authenticated instructor.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $courses = $request->user()->coursesAsInstructor()->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Courses retrieved successfully.',
            'data' => $courses
        ]);
    }

    /**
     * Store a newly created course in storage.
     *
     * @param CreateCourseRequest $request
     * @return JsonResponse
     */
    public function store(CreateCourseRequest $request): JsonResponse
    {
        $course = $request->user()->coursesAsInstructor()->create($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Course created successfully.',
            'data' => $course
        ], 201);
    }

    /**
     * Display the specified course.
     *
     * @param Course $course
     * @return JsonResponse
     */
    public function show(Course $course): JsonResponse
    {
        // Ensure the instructor can only view their own courses
        if ($course->instructor_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized.'
            ], 403);
        }
        
        $course->load(['lectures', 'videos', 'instructor', 'exams']);

        return response()->json([
            'status' => 'success',
            'message' => 'Course retrieved successfully.',
            'data' => $course
        ]);
    }

    /**
     * Update the specified course in storage.
     *
     * @param UpdateCourseRequest $request
     * @param Course $course
     * @return JsonResponse
     */
    public function update(UpdateCourseRequest $request, Course $course): JsonResponse
    {
        // Ensure the instructor can only update their own courses
        if ($course->instructor_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized.'
            ], 403);
        }

        $course->update($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Course updated successfully.',
            'data' => $course
        ]);
    }

    /**
     * Remove the specified course from storage.
     *
     * @param Course $course
     * @return JsonResponse
     */
    public function destroy(Course $course): JsonResponse
    {
        // Ensure the instructor can only delete their own courses
        if ($course->instructor_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized.'
            ], 403);
        }

        $course->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Course deleted successfully.'
        ]);
    }
}