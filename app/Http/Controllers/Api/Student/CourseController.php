<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of all available courses for students.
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
     * Display the specified course with its content.
     *
     * @param Course $course
     * @param Request $request
     * @return JsonResponse
     */
    public function show(Course $course, Request $request): JsonResponse
    {
        $user = $request->user();

        // Check if the user is enrolled or if the course is free
        $isEnrolled = $user->courses->contains($course->id);
        $isFree = $course->is_free;

        if ($isEnrolled || $isFree) {
            // Load lectures and videos for the course
            $course->load(['lectures', 'videos', 'instructor']);
            return response()->json([
                'status' => 'success',
                'message' => 'Course content retrieved successfully.',
                'data' => $course
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'You are not enrolled in this course.'
        ], 403);
    }
}
