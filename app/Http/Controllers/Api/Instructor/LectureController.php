<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Lecture;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LectureController extends Controller
{
    /**
     * Display a listing of lectures for the authenticated instructor's courses.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $lectures = Lecture::whereIn('course_id', $request->user()->coursesAsInstructor()->pluck('id'))->get();
        return response()->json([
            'status' => 'success',
            'message' => 'Lectures retrieved successfully.',
            'data' => $lectures,
        ]);
    }

    /**
     * Store a newly created lecture in storage.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'is_published' => 'boolean',
        ]);
        
        // Check if the course belongs to the authenticated instructor
        if ($request->user()->coursesAsInstructor()->where('id', $request->course_id)->doesntExist()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized. The course does not belong to you.'
            ], 403);
        }

        $lecture = Lecture::create($request->validated());
        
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
        // Ensure the instructor can only view their own lectures
        if ($lecture->course->instructor_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized.'
            ], 403);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Lecture retrieved successfully.',
            'data' => $lecture,
        ]);
    }

    /**
     * Update the specified lecture in storage.
     *
     * @param Request $request
     * @param Lecture $lecture
     * @return JsonResponse
     */
    public function update(Request $request, Lecture $lecture): JsonResponse
    {
        // Ensure the instructor can only update their own lectures
        if ($lecture->course->instructor_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized.'
            ], 403);
        }

        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
            'is_published' => 'sometimes|boolean',
        ]);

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
        // Ensure the instructor can only delete their own lectures
        if ($lecture->course->instructor_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized.'
            ], 403);
        }
        
        $lecture->delete();
        
        return response()->json([
            'status' => 'success',
            'message' => 'Lecture deleted successfully.',
        ], 200);
    }
}