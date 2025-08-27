<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingCertificate extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'training_course_id', 'type', 'certificate_file', 'issued_at'];

    protected $casts = [
        'issued_at' => 'datetime',
    ];

    /**
     * Get the user who owns the certificate.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the training course the certificate belongs to.
     */
    public function trainingCourse()
    {
        return $this->belongsTo(TrainingCourse::class, 'training_course_id');
    }
}
