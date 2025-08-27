<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrainingCourse;
use App\Http\Requests\CreateTrainingCourseRequest;
use App\Http\Requests\UpdateTrainingCourseRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrainingCourseController extends Controller
{
    /**
     * Display a listing of all training courses.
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
     * Store a newly created training course in storage.
     *
     * @param CreateTrainingCourseRequest $request
     * @return JsonResponse
     */
    public function store(CreateTrainingCourseRequest $request): JsonResponse
    {
        $course = TrainingCourse::create($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Training course created successfully.',
            'data' => $course,
        ], 201);
    }

    /**
     * Display the specified training course.
     *
     * @param TrainingCourse $trainingCourse
     * @return JsonResponse
     */
    public function show(TrainingCourse $trainingCourse): JsonResponse
    {
        $trainingCourse->load(['category', 'trainingLessons', 'trainingExams']);

        return response()->json([
            'status' => 'success',
            'message' => 'Training course retrieved successfully.',
            'data' => $trainingCourse,
        ]);
    }

    /**
     * Update the specified training course in storage.
     *
     * @param UpdateTrainingCourseRequest $request
     * @param TrainingCourse $trainingCourse
     * @return JsonResponse
     */
    public function update(UpdateTrainingCourseRequest $request, TrainingCourse $trainingCourse): JsonResponse
    {
        $trainingCourse->update($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Training course updated successfully.',
            'data' => $trainingCourse,
        ]);
    }

    /**
     * Remove the specified training course from storage.
     *
     * @param TrainingCourse $trainingCourse
     * @return JsonResponse
     */
    public function destroy(TrainingCourse $trainingCourse): JsonResponse
    {
        $trainingCourse->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Training course deleted successfully.',
        ], 200);
    }
}
