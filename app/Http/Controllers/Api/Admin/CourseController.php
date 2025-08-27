<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Http\Requests\CreateCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of all courses for admin.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $courses = Course::with('instructor')->get();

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
        $course = Course::create($request->validated());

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
        $course->load(['instructor', 'lectures', 'videos', 'exams']);
        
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
        $course->delete();
        
        return response()->json([
            'status' => 'success',
            'message' => 'Course deleted successfully.'
        ], 200);
    }
}
