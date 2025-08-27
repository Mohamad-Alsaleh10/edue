<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateVideoRequest;
use App\Http\Requests\UpdateVideoRequest;
use App\Models\Video;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    /**
     * Display a listing of videos created by the authenticated instructor.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        // Get all videos created by the authenticated user
        $videos = $request->user()->videos()->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Videos retrieved successfully.',
            'data' => $videos,
        ]);
    }

    /**
     * Store a newly created video in storage.
     *
     * @param CreateVideoRequest $request
     * @return JsonResponse
     */
    public function store(CreateVideoRequest $request): JsonResponse
    {
        // Handle file upload
        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('videos', 'public');
        }

        // Create the video record associated with the instructor
        $video = $request->user()->videos()->create(array_merge($request->validated(), [
            'file_path' => $filePath,
        ]));

        return response()->json([
            'status' => 'success',
            'message' => 'Video created successfully.',
            'data' => $video,
        ], 201);
    }

    /**
     * Display the specified video.
     *
     * @param Video $video
     * @return JsonResponse
     */
    public function show(Video $video): JsonResponse
    {
        // Ensure the instructor can only view their own videos
        if ($video->user_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized.',
            ], 403);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Video retrieved successfully.',
            'data' => $video,
        ]);
    }

    /**
     * Update the specified video in storage.
     *
     * @param UpdateVideoRequest $request
     * @param Video $video
     * @return JsonResponse
     */
    public function update(UpdateVideoRequest $request, Video $video): JsonResponse
    {
        // Ensure the instructor can only update their own videos
        if ($video->user_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized.',
            ], 403);
        }

        // Handle new file upload
        if ($request->hasFile('file')) {
            // Delete old file if it exists
            if ($video->file_path) {
                Storage::disk('public')->delete($video->file_path);
            }
            $filePath = $request->file('file')->store('videos', 'public');
            $video->update(array_merge($request->validated(), ['file_path' => $filePath]));
        } else {
            $video->update($request->validated());
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Video updated successfully.',
            'data' => $video,
        ]);
    }

    /**
     * Remove the specified video from storage.
     *
     * @param Video $video
     * @return JsonResponse
     */
    public function destroy(Video $video): JsonResponse
    {
        // Ensure the instructor can only delete their own videos
        if ($video->user_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized.',
            ], 403);
        }

        // Delete the file from storage
        if ($video->file_path) {
            Storage::disk('public')->delete($video->file_path);
        }

        $video->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Video deleted successfully.',
        ]);
    }
}
