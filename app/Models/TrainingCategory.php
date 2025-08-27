<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    /**
     * Get the training courses for the category.
     */
    public function trainingCourses(): HasMany
    {
        return $this->hasMany(TrainingCourse::class, 'category_id');
    }
}