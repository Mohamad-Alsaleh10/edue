<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use App\Models\Blog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of blogs created by the authenticated instructor.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        // Get all blogs created by the authenticated user
        $blogs = $request->user()->blogs()->with('tags')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Blogs retrieved successfully.',
            'data' => $blogs,
        ]);
    }

    /**
     * Store a newly created blog in storage.
     *
     * @param CreateBlogRequest $request
     * @return JsonResponse
     */
    public function store(CreateBlogRequest $request): JsonResponse
    {
        // Create the blog record and associate it with the instructor
        $blog = $request->user()->blogs()->create($request->validated());

        // Attach tags if provided
        if ($request->has('tags')) {
            $blog->tags()->sync($request->tags);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Blog created successfully.',
            'data' => $blog,
        ], 201);
    }

    /**
     * Display the specified blog.
     *
     * @param Blog $blog
     * @return JsonResponse
     */
    public function show(Blog $blog): JsonResponse
    {
        // Ensure the instructor can only view their own blogs
        if ($blog->user_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized.',
            ], 403);
        }

        $blog->load('tags');

        return response()->json([
            'status' => 'success',
            'message' => 'Blog retrieved successfully.',
            'data' => $blog,
        ]);
    }

    /**
     * Update the specified blog in storage.
     *
     * @param UpdateBlogRequest $request
     * @param Blog $blog
     * @return JsonResponse
     */
    public function update(UpdateBlogRequest $request, Blog $blog): JsonResponse
    {
        // Ensure the instructor can only update their own blogs
        if ($blog->user_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized.',
            ], 403);
        }

        $blog->update($request->validated());

        // Update tags if provided
        if ($request->has('tags')) {
            $blog->tags()->sync($request->tags);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Blog updated successfully.',
            'data' => $blog,
        ]);
    }

    /**
     * Remove the specified blog from storage.
     *
     * @param Blog $blog
     * @return JsonResponse
     */
    public function destroy(Blog $blog): JsonResponse
    {
        // Ensure the instructor can only delete their own blogs
        if ($blog->user_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized.',
            ], 403);
        }

        $blog->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Blog deleted successfully.',
        ]);
    }
}
