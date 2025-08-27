<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lecture;
use App\Models\Course;
use App\Http\Requests\CreateLectureRequest;
use App\Http\Requests\UpdateLectureRequest;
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
        $lectures = $course->lectures;

        return response()->json([
            'status' => 'success',
            'message' => 'Lectures for this course retrieved successfully.',
            'data' => $lectures,
        ]);
    }

    /**
     * Store a newly created lecture in storage.
     *
     * @param CreateLectureRequest $request
     * @param Course $course
     * @return JsonResponse
     */
    public function store(CreateLectureRequest $request, Course $course): JsonResponse
    {
        $lecture = $course->lectures()->create($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Lecture created successfully.',
            'data' => $lecture,
        ], 201);
    }

    /**
     * Display the specified lecture.
     *
     * @param Lecture $lecture
     * @return JsonResponse
     */
    public function show(Lecture $lecture): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Lecture retrieved successfully.',
            'data' => $lecture,
        ]);
    }

    /**
     * Update the specified lecture in storage.
     *
     * @param UpdateLectureRequest $request
     * @param Lecture $lecture
     * @return JsonResponse
     */
    public function update(UpdateLectureRequest $request, Lecture $lecture): JsonResponse
    {
        $lecture->update($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Lecture updated successfully.',
            'data' => $lecture,
        ]);
    }

    /**
     * Remove the specified lecture from storage.
     *
     * @param Lecture $lecture
     * @return JsonResponse
     */
    public function destroy(Lecture $lecture): JsonResponse
    {
        $lecture->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Lecture deleted successfully.',
        ], 200);
    }
}
