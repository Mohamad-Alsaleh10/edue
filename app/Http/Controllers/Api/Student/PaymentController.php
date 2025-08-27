<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\SubmitPaymentRequest;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Submit a new payment request for a course.
     *
     * @param SubmitPaymentRequest $request
     * @return JsonResponse
     */
    public function store(SubmitPaymentRequest $request): JsonResponse
    {
        $user = $request->user();
        $course = Course::find($request->course_id);

        if (!$course) {
            return response()->json([
                'status' => 'error',
                'message' => 'Course not found.'
            ], 404);
        }

        // Check if the user is already enrolled
        if ($user->courses->contains($course->id)) {
            return response()->json([
                'status' => 'error',
                'message' => 'You are already enrolled in this course.'
            ], 400);
        }

        // Create the payment record
        $payment = Payment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'syriatel_cash_code' => $request->syriatel_cash_code,
            'amount' => $course->price,
            'status' => 'pending', // Status is pending by default
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Payment request submitted successfully. It will be reviewed by an admin.',
            'data' => $payment
        ], 201);
    }
}
