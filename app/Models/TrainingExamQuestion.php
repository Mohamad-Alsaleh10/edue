<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // استيراد SoftDeletes

class TrainingExamQuestion extends Model
{
    use HasFactory, SoftDeletes; // استخدام SoftDeletes

    protected $fillable = [
        'training_course_id',
        'question',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_answer'
    ];

    /**
     * Get the training course that owns the exam question.
     */
    public function course()
    {
        return $this->belongsTo(TrainingCourse::class, 'training_course_id');
    }
}
