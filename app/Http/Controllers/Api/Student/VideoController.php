<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    /**
     * Display the specified video.
     *
     * @param Video $video
     * @return JsonResponse
     */
    public function show(Video $video): JsonResponse
    {
        // Here you would add logic to track video views or progress if needed
        return response()->json([
            'status' => 'success',
            'message' => 'Video retrieved successfully.',
            'data' => $video,
        ]);
    }
}
