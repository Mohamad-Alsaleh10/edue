<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\StudentExam;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    /**
     * Display the specified exam for a student.
     *
     * @param Exam $exam
     * @return JsonResponse
     */
    public function show(Exam $exam): JsonResponse
    {
        // Only return the exam with questions without correct answers
        $exam->load(['questions' => function($query) {
            $query->select('id', 'exam_id', 'question', 'choices');
        }]);

        return response()->json([
            'status' => 'success',
            'message' => 'Exam retrieved successfully.',
            'data' => $exam,
        ]);
    }

    /**
     * Submit a student's answers to an exam.
     *
     * @param Exam $exam
     * @param Request $request
     * @return JsonResponse
     */
    public function submit(Exam $exam, Request $request): JsonResponse
    {
        $user = $request->user();
        $request->validate([
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|exists:questions,id',
            'answers.*.user_answer' => 'required|string',
        ]);
        
        // Check if the student has already submitted this exam
        if (StudentExam::where('user_id', $user->id)->where('exam_id', $exam->id)->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'You have already submitted this exam.',
            ], 400);
        }

        $score = 0;
        $totalQuestions = $exam->questions->count();
        $results = [];

        foreach ($request->answers as $submittedAnswer) {
            $question = $exam->questions->find($submittedAnswer['question_id']);
            if ($question && $question->correct_answer === $submittedAnswer['user_answer']) {
                $score++;
            }
            $results[] = [
                'question_id' => $question->id,
                'user_answer' => $submittedAnswer['user_answer'],
                'correct_answer' => $question->correct_answer,
                'is_correct' => $question->correct_answer === $submittedAnswer['user_answer'],
            ];
        }

        // Save the result
        StudentExam::create([
            'user_id' => $user->id,
            'exam_id' => $exam->id,
            'score' => $score,
            'corrected' => true, // Assuming instant correction
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Exam submitted successfully.',
            'data' => [
                'score' => $score,
                'total_questions' => $totalQuestions,
                'results' => $results,
            ],
        ]);
    }
}
