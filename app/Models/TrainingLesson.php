<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingLesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'training_course_id',
        'title',
        'video_url',
        'duration',
    ];

    /**
     * Get the training course that the lesson belongs to.
     */
    public function trainingCourse(): BelongsTo
    {
        return $this->belongsTo(TrainingCourse::class);
    }
}