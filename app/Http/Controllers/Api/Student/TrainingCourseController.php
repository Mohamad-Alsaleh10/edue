<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Models\TrainingCourse;
use App\Models\TrainingEnrollment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrainingCourseController extends Controller
{
    /**
     * Display a listing of all training courses for students.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $courses = TrainingCourse::with('category')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Training courses retrieved successfully.',
            'data' => $courses,
        ]);
    }

    /**
     * Display the specified training course content for enrolled students.
     *
     * @param TrainingCourse $trainingCourse
     * @param Request $request
     * @return JsonResponse
     */
    public function show(TrainingCourse $trainingCourse, Request $request): JsonResponse
    {
        $user = $request->user();

        // Check if the student is enrolled in the training course
        $isEnrolled = TrainingEnrollment::where('user_id', $user->id)
                                        ->where('training_course_id', $trainingCourse->id)
                                        ->exists();

        if (!$isEnrolled) {
            return response()->json([
                'status' => 'error',
                'message' => 'You are not enrolled in this training course.',
            ], 403);
        }

        $trainingCourse->load(['category', 'trainingLessons', 'trainingExams.trainingQuestions']);

        return response()->json([
            'status' => 'success',
            'message' => 'Training course content retrieved successfully.',
            'data' => $trainingCourse,
        ]);
    }

    /**
     * Enroll a student in a training course.
     *
     * @param TrainingCourse $trainingCourse
     * @param Request $request
     * @return JsonResponse
     */
    public function enroll(TrainingCourse $trainingCourse, Request $request): JsonResponse
    {
        $user = $request->user();

        // Check if the student is already enrolled
        if (TrainingEnrollment::where('user_id', $user->id)->where('training_course_id', $trainingCourse->id)->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'You are already enrolled in this training course.',
            ], 400);
        }

        TrainingEnrollment::create([
            'user_id' => $user->id,
            'training_course_id' => $trainingCourse->id,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Successfully enrolled in the training course.',
        ], 201);
    }
}
