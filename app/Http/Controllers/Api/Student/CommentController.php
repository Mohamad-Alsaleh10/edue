<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Store a newly created comment in storage.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'post_id' => 'required|exists:posts,id',
            'content' => 'required|string',
        ]);

        $comment = Comment::create([
            'user_id' => $request->user()->id,
            'post_id' => $request->post_id,
            'content' => $request->content,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Comment added successfully.',
            'data' => $comment->load('user'),
        ], 201);
    }

    /**
     * Update the specified comment in storage.
     *
     * @param Request $request
     * @param Comment $comment
     * @return JsonResponse
     */
    public function update(Request $request, Comment $comment): JsonResponse
    {
        // Check if the authenticated user owns the comment
        if ($request->user()->id !== $comment->user_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'You do not have permission to update this comment.',
            ], 403);
        }

        $request->validate([
            'content' => 'required|string',
        ]);

        $comment->update($request->only('content'));

        return response()->json([
            'status' => 'success',
            'message' => 'Comment updated successfully.',
            'data' => $comment,
        ]);
    }

    /**
     * Remove the specified comment from storage.
     *
     * @param Request $request
     * @param Comment $comment
     * @return JsonResponse
     */
    public function destroy(Request $request, Comment $comment): JsonResponse
    {
        // Check if the authenticated user owns the comment
        if ($request->user()->id !== $comment->user_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'You do not have permission to delete this comment.',
            ], 403);
        }

        $comment->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Comment deleted successfully.',
        ]);
    }
}
