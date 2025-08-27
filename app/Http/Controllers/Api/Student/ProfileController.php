<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateProfileRequest;

class ProfileController extends Controller
{
    /**
     * Get the authenticated student's profile.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->load(['courses', 'studentExams']);

        return response()->json([
            'status' => 'success',
            'message' => 'Student profile retrieved successfully.',
            'data' => $user,
        ]);
    }

    /**
     * Update the authenticated student's profile.
     *
     * @param UpdateProfileRequest $request
     * @return JsonResponse
     */
    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();
        $user->update($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Student profile updated successfully.',
            'data' => $user,
        ]);
    }
}
