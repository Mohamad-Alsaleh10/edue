<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Question;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    /**
     * Display a listing of exams for the authenticated instructor's courses.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $exams = Exam::whereIn('course_id', $request->user()->coursesAsInstructor()->pluck('id'))->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Exams retrieved successfully.',
            'data' => $exams,
        ]);
    }

    /**
     * Store a newly created exam in storage.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'instructions' => 'nullable|string',
            'questions' => 'required|array|min:1',
            'questions.*.question' => 'required|string',
            'questions.*.choices' => 'required|array|min:2',
            'questions.*.correct_answer' => 'required|string',
        ]);
        
        // Check if the course belongs to the authenticated instructor
        if ($request->user()->coursesAsInstructor()->where('id', $request->course_id)->doesntExist()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized. The course does not belong to you.'
            ], 403);
        }

        $exam = Exam::create($request->only('course_id', 'title', 'instructions'));

        // Create questions for the exam
        foreach ($request->questions as $q) {
            $exam->questions()->create([
                'question' => $q['question'],
                'choices' => json_encode($q['choices']),
                'correct_answer' => $q['correct_answer'],
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Exam created successfully.',
            'data' => $exam->load('questions'),
        ], 201);
    }

    /**
     * Display the specified exam with its questions.
     *
     * @param Exam $exam
     * @return JsonResponse
     */
    public function show(Exam $exam): JsonResponse
    {
        // Ensure the instructor can only view their own exams
        if ($exam->course->instructor_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized.'
            ], 403);
        }

        $exam->load(['course', 'questions']);

        return response()->json([
            'status' => 'success',
            'message' => 'Exam retrieved successfully.',
            'data' => $exam,
        ]);
    }

    /**
     * Update the specified exam in storage.
     *
     * @param Request $request
     * @param Exam $exam
     * @return JsonResponse
     */
    public function update(Request $request, Exam $exam): JsonResponse
    {
        // Ensure the instructor can only update their own exams
        if ($exam->course->instructor_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized.'
            ], 403);
        }

        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'instructions' => 'nullable|string',
        ]);

        $exam->update($request->only('title', 'instructions'));

        return response()->json([
            'status' => 'success',
            'message' => 'Exam updated successfully.',
            'data' => $exam,
        ]);
    }

    /**
     * Remove the specified exam from storage.
     *
     * @param Exam $exam
     * @return JsonResponse
     */
    public function destroy(Exam $exam): JsonResponse
    {
        // Ensure the instructor can only delete their own exams
        if ($exam->course->instructor_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized.'
            ], 403);
        }

        $exam->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Exam deleted successfully.',
        ], 200);
    }
}