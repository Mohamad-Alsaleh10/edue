<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Http\Requests\CreateBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use Illuminate\Http\JsonResponse;

class BlogController extends Controller
{
    /**
     * Display a listing of all blogs for admin review.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $blogs = Blog::with(['user', 'tags'])->get();
        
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
        $blog = Blog::create($request->validated());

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
        $blog->load(['user', 'tags']);
        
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
        $blog->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Blog deleted successfully.',
        ], 200);
    }
}
