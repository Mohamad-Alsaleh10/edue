<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Comment;
use App\Models\SavedBlog;
use App\Models\BlogVote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the blogs.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $blogs = Blog::with(['user', 'tags'])->paginate(15);
        
        return response()->json([
            'status' => 'success',
            'message' => 'Blogs retrieved successfully.',
            'data' => $blogs,
        ]);
    }

    /**
     * Display the specified blog with comments and user-specific data.
     *
     * @param Blog $blog
     * @param Request $request
     * @return JsonResponse
     */
    public function show(Blog $blog, Request $request): JsonResponse
    {
        $blog->load(['user', 'tags', 'comments.user']);
        
        // Check if the authenticated user has saved or voted on this blog
        $isSaved = false;
        $userVote = null;
        if ($request->user()) {
            $isSaved = SavedBlog::where('user_id', $request->user()->id)->where('blog_id', $blog->id)->exists();
            $userVote = BlogVote::where('user_id', $request->user()->id)->where('blog_id', $blog->id)->first();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Blog retrieved successfully.',
            'data' => array_merge(
                $blog->toArray(), 
                [
                    'is_saved' => $isSaved,
                    'user_vote' => $userVote ? $userVote->vote_type : null,
                ]
            ),
        ]);
    }

    /**
     * Add a comment to a specific blog.
     *
     * @param Blog $blog
     * @param Request $request
     * @return JsonResponse
     */
    public function addComment(Blog $blog, Request $request): JsonResponse
    {
        $request->validate(['content' => 'required|string']);
        
        $comment = $blog->comments()->create([
            'user_id' => $request->user()->id,
            'content' => $request->content,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Comment added successfully.',
            'data' => $comment,
        ], 201);
    }
    
    /**
     * Save a blog for the authenticated user.
     *
     * @param Blog $blog
     * @param Request $request
     * @return JsonResponse
     */
    public function saveBlog(Blog $blog, Request $request): JsonResponse
    {
        $savedBlog = SavedBlog::firstOrCreate([
            'user_id' => $request->user()->id,
            'blog_id' => $blog->id,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Blog saved successfully.',
            'data' => $savedBlog,
        ]);
    }

    /**
     * Remove a saved blog for the authenticated user.
     *
     * @param Blog $blog
     * @param Request $request
     * @return JsonResponse
     */
    public function unsaveBlog(Blog $blog, Request $request): JsonResponse
    {
        SavedBlog::where('user_id', $request->user()->id)->where('blog_id', $blog->id)->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Blog unsaved successfully.',
        ]);
    }

    /**
     * Like or dislike a blog.
     *
     * @param Blog $blog
     * @param Request $request
     * @return JsonResponse
     */
    public function vote(Blog $blog, Request $request): JsonResponse
    {
        $request->validate([
            'vote_type' => ['required', 'in:like,dislike,null'],
        ]);

        $userVote = BlogVote::firstOrNew([
            'user_id' => $request->user()->id,
            'blog_id' => $blog->id,
        ]);

        // Remove the existing vote
        if ($userVote->exists) {
            if ($userVote->vote_type === 'like') {
                $blog->decrement('likes');
            } else {
                $blog->decrement('dislikes');
            }
        }

        // Add the new vote
        if ($request->vote_type !== 'null') {
            $userVote->vote_type = $request->vote_type;
            $userVote->save();
            if ($request->vote_type === 'like') {
                $blog->increment('likes');
            } else {
                $blog->increment('dislikes');
            }
        } else {
            $userVote->delete();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Vote updated successfully.',
            'data' => $blog->fresh(),
        ]);
    }
}
