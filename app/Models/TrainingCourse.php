<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingCourse extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'category_id',
        'certificate_type',
    ];

    /**
     * Get the category that the training course belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(TrainingCategory::class, 'category_id');
    }

    /**
     * Get the lessons for the training course.
     */
    public function trainingLessons(): HasMany
    {
        return $this->hasMany(TrainingLesson::class);
    }

    /**
     * Get the exams for the training course.
     */
    public function trainingExams(): HasMany
    {
        return $this->hasMany(TrainingExam::class);
    }

    /**
     * Get the enrollments for the training course.
     */
    public function trainingEnrollments(): HasMany
    {
        return $this->hasMany(TrainingEnrollment::class);
    }

    /**
     * Get the certificates for the training course.
     */
    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }
}