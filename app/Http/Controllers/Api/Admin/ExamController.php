<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Question;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    /**
     * Display a listing of all exams.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $exams = Exam::with('course')->get();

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
        $exam->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Exam deleted successfully.',
        ], 200);
    }
}
