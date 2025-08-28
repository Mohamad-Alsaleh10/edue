<?php

use App\Http\Controllers\Api\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Api\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Api\Admin\ExamController as AdminExamController;
use App\Http\Controllers\Api\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Api\Admin\TrainingCourseController as AdminTrainingController;
use App\Http\Controllers\Api\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\Admin\VideoController as AdminVideoController;
use App\Http\Controllers\Api\Admin\AuthController as AdminAuthController;

use App\Http\Controllers\Api\Instructor\AuthController as InstructorAuthController;
use App\Http\Controllers\Api\Instructor\BlogController as InstructorBlogController;
use App\Http\Controllers\Api\Instructor\CourseController as InstructorCourseController;
use App\Http\Controllers\Api\Instructor\ExamController as InstructorExamController;
use App\Http\Controllers\Api\Instructor\LectureController as InstructorLectureController;
use App\Http\Controllers\Api\Instructor\ProfileController as InstructorProfileController;
use App\Http\Controllers\Api\Instructor\VideoController as InstructorVideoController;
use App\Http\Controllers\Api\Student\AuthController as StudentAuthController;
use App\Http\Controllers\Api\Student\BlogController as StudentBlogController;
use App\Http\Controllers\Api\Student\CommentController as StudentCommentController;
use App\Http\Controllers\Api\Student\CourseController as StudentCourseController;
use App\Http\Controllers\Api\Student\ExamController as StudentExamController;
use App\Http\Controllers\Api\Student\LectureController as StudentLectureController;
use App\Http\Controllers\Api\Student\PaymentController as StudentPaymentController;
use App\Http\Controllers\Api\Student\ProfileController as StudentProfileController;
use App\Http\Controllers\Api\Student\TrainingCourseController as StudentTrainingController;
use App\Http\Controllers\Api\Student\VideoController as StudentVideoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// المسارات الخاصة بالمستخدمين (Auth)
Route::group(['prefix' => 'auth'], function () {
    Route::post('/student/login', [StudentAuthController::class, 'login']);
    Route::post('/instructor/login', [InstructorAuthController::class, 'login']);
    Route::post('/admin/login', [AdminAuthController::class, 'login']);

});

// المسارات الخاصة بالطلاب
Route::middleware(['auth:sanctum','role:student'])->prefix('student')->group(function () {
    Route::get('/profile', [StudentProfileController::class, 'show']);
    Route::put('/profile', [StudentProfileController::class, 'update']);
    Route::post('/logout', [StudentAuthController::class, 'logout']);

    // الدورات
    Route::get('/courses', [StudentCourseController::class, 'index']);
    Route::get('/courses/{course}', [StudentCourseController::class, 'show']);
    // New route for all lectures
    Route::get('/lectures', [StudentLectureController::class, 'index']);
    Route::get('/courses/{course}/lectures', [StudentLectureController::class, 'index']);
    Route::get('/courses/{course}/videos', [StudentVideoController::class, 'index']);

    // الامتحانات
    Route::get('/exams/{exam}', [StudentExamController::class, 'show']);
    Route::post('/exams/{exam}/submit', [StudentExamController::class, 'submit']);

    // المدونة
    Route::get('/blogs', [StudentBlogController::class, 'index']);
    Route::get('/blogs/{blog}', [StudentBlogController::class, 'show']);
    Route::post('/blogs/{blog}/comments', [StudentCommentController::class, 'store']);

    // التدريب
    Route::get('/training-courses', [StudentTrainingController::class, 'index']);
    Route::get('/training-courses/{trainingCourse}', [StudentTrainingController::class, 'show']);
    Route::post('/training-courses/{trainingCourse}/enroll', [StudentTrainingController::class, 'enroll']);

    // المدفوعات
    Route::post('/payments', [StudentPaymentController::class, 'store']);
});

// المسارات الخاصة بالمحاضرين
Route::middleware(['auth:sanctum', 'role:instructor'])->prefix('instructor')->group(function () {
    Route::get('/profile', [InstructorProfileController::class, 'show']);
    Route::put('/profile', [InstructorProfileController::class, 'update']);
    Route::post('/logout', [InstructorAuthController::class, 'logout']);

    // الدورات
    Route::get('/courses', [InstructorCourseController::class, 'index']);
    Route::post('/courses', [InstructorCourseController::class, 'store']);
    Route::get('/courses/{course}', [InstructorCourseController::class, 'show']);
    Route::put('/courses/{course}', [InstructorCourseController::class, 'update']);
    Route::delete('/courses/{course}', [InstructorCourseController::class, 'destroy']);

    // المحاضرات
    Route::get('/lectures', [InstructorLectureController::class, 'index']);
    Route::post('/lectures', [InstructorLectureController::class, 'store']);
    Route::get('/lectures/{lecture}', [InstructorLectureController::class, 'show']);
    Route::put('/lectures/{lecture}', [InstructorLectureController::class, 'update']);
    Route::delete('/lectures/{lecture}', [InstructorLectureController::class, 'destroy']);

    // الفيديوهات
    Route::apiResource('videos', InstructorVideoController::class);

    // الامتحانات
    Route::apiResource('exams', InstructorExamController::class);

    // المدونة
    Route::apiResource('blogs', InstructorBlogController::class);
});

// المسارات الخاصة بالمسؤولين (Admin)
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    // إدارة المستخدمين
    Route::apiResource('users', AdminUserController::class)->only(['index', 'show', 'destroy']);

    // إدارة الدورات التدريبية
    Route::apiResource('training-courses', AdminTrainingController::class);

    // إدارة المدفوعات
    Route::get('payments', [AdminPaymentController::class, 'index']);
    Route::get('payments/{payment}', [AdminPaymentController::class, 'show']);
    Route::post('payments/{payment}/approve', [AdminPaymentController::class, 'approve']);
    Route::post('payments/{payment}/reject', [AdminPaymentController::class, 'reject']);

    // إدارة الإعلانات
    Route::apiResource('announcements', AdminAnnouncementController::class);

    // إدارة الفيديوهات
    Route::apiResource('videos', AdminVideoController::class)->only(['index', 'show', 'destroy']);

    // إدارة المدونات
    Route::apiResource('blogs', AdminBlogController::class)->only(['index', 'show', 'destroy']);
    Route::put('blogs/{blog}/approve', [AdminBlogController::class, 'approve']);
    Route::put('blogs/{blog}/reject', [AdminBlogController::class, 'reject']);

    // إدارة الامتحانات
    Route::apiResource('exams', AdminExamController::class);
});
