<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateAnnouncementRequest;
use App\Http\Requests\UpdateAnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    /**
     * Display a listing of all announcements.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $announcements = Announcement::with(['user', 'course'])->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Announcements retrieved successfully.',
            'data' => $announcements,
        ]);
    }

    /**
     * Store a newly created announcement in storage.
     *
     * @param CreateAnnouncementRequest $request
     * @return JsonResponse
     */
    public function store(CreateAnnouncementRequest $request): JsonResponse
    {
        // The user ID is added automatically via the request.
        $announcement = Announcement::create(array_merge($request->validated(), ['user_id' => $request->user()->id]));

        return response()->json([
            'status' => 'success',
            'message' => 'Announcement created successfully.',
            'data' => $announcement,
        ], 201);
    }

    /**
     * Display the specified announcement.
     *
     * @param Announcement $announcement
     * @return JsonResponse
     */
    public function show(Announcement $announcement): JsonResponse
    {
        $announcement->load(['user', 'course']);

        return response()->json([
            'status' => 'success',
            'message' => 'Announcement retrieved successfully.',
            'data' => $announcement,
        ]);
    }

    /**
     * Update the specified announcement in storage.
     *
     * @param UpdateAnnouncementRequest $request
     * @param Announcement $announcement
     * @return JsonResponse
     */
    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): JsonResponse
    {
        $announcement->update($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Announcement updated successfully.',
            'data' => $announcement,
        ]);
    }

    /**
     * Remove the specified announcement from storage.
     *
     * @param Announcement $announcement
     * @return JsonResponse
     */
    public function destroy(Announcement $announcement): JsonResponse
    {
        $announcement->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Announcement deleted successfully.',
        ], 200);
    }
}
