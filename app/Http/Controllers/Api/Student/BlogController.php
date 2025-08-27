<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of all blog posts.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $posts = Post::with('user')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Blog posts retrieved successfully.',
            'data' => $posts,
        ]);
    }

    /**
     * Display the specified blog post with its comments.
     *
     * @param Post $post
     * @return JsonResponse
     */
    public function show(Post $post): JsonResponse
    {
        $post->load(['user', 'comments.user']);

        return response()->json([
            'status' => 'success',
            'message' => 'Blog post retrieved successfully.',
            'data' => $post,
        ]);
    }
}
