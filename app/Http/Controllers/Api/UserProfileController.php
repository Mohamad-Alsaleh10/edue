<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateProfileRequest;

class UserProfileController extends Controller
{
    /**
     * Get the authenticated user's profile.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        
        // Load relationships based on user type
        if ($user->type === 'student') {
            $user->load(['courses', 'studentExams']);
        } elseif ($user->type === 'instructor') {
            $user->load('coursesAsInstructor');
        }

        return response()->json([
            'status' => 'success',
            'message' => 'User profile retrieved successfully.',
            'data' => $user,
        ]);
    }

    /**
     * Update the authenticated user's profile.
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
            'message' => 'User profile updated successfully.',
            'data' => $user,
        ]);
    }
}
