<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingExam extends Model
{
    use HasFactory;

    protected $fillable = [
        'training_course_id',
        'title',
    ];

    /**
     * Get the training course that the exam belongs to.
     */
    public function trainingCourse(): BelongsTo
    {
        return $this->belongsTo(TrainingCourse::class);
    }

    /**
     * Get the questions for the training exam.
     */
    public function trainingQuestions(): HasMany
    {
        return $this->hasMany(TrainingQuestion::class);
    }
}