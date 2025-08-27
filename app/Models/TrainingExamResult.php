<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingExamResult extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'training_course_id', 'score', 'passed'];

    protected $casts = [
        'passed' => 'boolean',
    ];

    /**
     * Get the user who took the exam.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the training course the exam belongs to.
     */
    public function course()
    {
        return $this->belongsTo(TrainingCourse::class, 'training_course_id');
    }
}
