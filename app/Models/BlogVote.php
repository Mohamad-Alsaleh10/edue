<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlogVote extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'blog_id',
        'vote_type',
    ];

    /**
     * Get the user who cast the vote.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the blog that was voted on.
     */
    public function blog(): BelongsTo
    {
        return $this->belongsTo(Blog::class);
    }
}