<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Models\Lecture;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LectureController extends Controller
{
    /**
     * Display a listing of all lectures for a specific course.
     *
     * @param Course $course
     * @return JsonResponse
     */
    public function index(Course $course): JsonResponse
    {
        // تحقق مما إذا كان المستخدم مسجلًا في الدورة أو إذا كانت الدورة مجانية
        $user = auth()->user();
        if (!$user->courses->contains($course->id) && !$course->is_free) {
            return response()->json([
                'status' => 'error',
                'message' => 'You are not enrolled in this course.'
            ], 403);
        }

        $lectures = $course->lectures;

        return response()->json([
            'status' => 'success',
            'message' => 'Lectures retrieved successfully.',
            'data' => $lectures,
        ]);
    }

    /**
     * Display the specified lecture.
     *
     * @param Lecture $lecture
     * @return JsonResponse
     */
    public function show(Lecture $lecture): JsonResponse
    {
        // تحقق من إمكانية الوصول إلى المحاضرة (من خلال الدورة)
        $user = auth()->user();
        $course = $lecture->course;
        if (!$user->courses->contains($course->id) && !$course->is_free) {
            return response()->json([
                'status' => 'error',
                'message' => 'You do not have access to this lecture.'
            ], 403);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Lecture retrieved successfully.',
            'data' => $lecture,
        ]);
    }
}
