<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Display a listing of all payments.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $payments = Payment::with(['user', 'course'])->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Payments retrieved successfully.',
            'data' => $payments
        ]);
    }

    /**
     * Show a specific payment.
     *
     * @param Payment $payment
     * @return JsonResponse
     */
    public function show(Payment $payment): JsonResponse
    {
        $payment->load(['user', 'course']);

        return response()->json([
            'status' => 'success',
            'message' => 'Payment retrieved successfully.',
            'data' => $payment
        ]);
    }

    /**
     * Approve a pending payment and enroll the user in the course.
     *
     * @param Request $request
     * @param Payment $payment
     * @return JsonResponse
     */
    public function approve(Request $request, Payment $payment): JsonResponse
    {
        // Check if the payment is already approved or rejected
        if ($payment->status !== 'pending') {
            return response()->json([
                'status' => 'error',
                'message' => 'Payment has already been processed.'
            ], 400);
        }

        $payment->update([
            'status' => 'approved',
            'admin_notes' => $request->input('admin_notes', 'Payment approved automatically.'),
            'processed_at' => now(),
        ]);

        // Enroll the user in the course
        $user = User::find($payment->user_id);
        $course = Course::find($payment->course_id);

        if ($user && $course) {
            $user->courses()->syncWithoutDetaching([$course->id]);
            // You might want to increment enrollment_count on the course model
            $course->increment('enrollment_count');
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Payment approved and user enrolled successfully.',
            'data' => $payment
        ]);
    }

    /**
     * Reject a pending payment.
     *
     * @param Request $request
     * @param Payment $payment
     * @return JsonResponse
     */
    public function reject(Request $request, Payment $payment): JsonResponse
    {
        if ($payment->status !== 'pending') {
            return response()->json([
                'status' => 'error',
                'message' => 'Payment has already been processed.'
            ], 400);
        }

        $payment->update([
            'status' => 'rejected',
            'admin_notes' => $request->input('admin_notes', 'Payment rejected by admin.'),
            'processed_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Payment rejected successfully.',
            'data' => $payment
        ]);
    }
}
