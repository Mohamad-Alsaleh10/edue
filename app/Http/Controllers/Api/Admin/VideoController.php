<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    /**
     * Display a listing of all videos.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        // Get all videos with their associated user
        $videos = Video::with('user')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Videos retrieved successfully.',
            'data' => $videos,
        ]);
    }

    /**
     * Display the specified video.
     *
     * @param Video $video
     * @return JsonResponse
     */
    public function show(Video $video): JsonResponse
    {
        // Load the associated user for the video
        $video->load('user');

        return response()->json([
            'status' => 'success',
            'message' => 'Video retrieved successfully.',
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
