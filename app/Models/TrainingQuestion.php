<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'training_exam_id',
        'question',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_answer',
    ];

    /**
     * Get the training exam that the question belongs to.
     */
    public function trainingExam(): BelongsTo
    {
        return $this->belongsTo(TrainingExam::class);
    }
}