<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\InternshipController;
use App\Http\Controllers\CourseApplicationController;
use App\Http\Controllers\AdminApplicationController;


// --- Basic Public Pages ---
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// --- Feature Pages ---
Route::get('/career-counseling', function () {
    return view('career');
})->name('career');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/builder', [ResumeController::class, 'index'])->name('builder');
Route::post('/generate-pdf', [ResumeController::class, 'generate'])->name('generate.pdf');


// --- Student Authenticated Routes (Normal User Access) ---
Route::middleware(['auth'])->group(function () {

    // Student Courses Dashboard
    Route::get('/courses', [CourseController::class, 'studentIndex'])->name('student.courses');
    Route::get('/user-courses', [CourseController::class, 'studentIndex'])->name('user.courses.index');

    // Profile Page Route
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile.edit');

    // Course Learning Paths & Content Pages
    Route::get('/course-frontend', function () {
        return view('course-frontend');
    })->name('course.frontend');

    Route::get('/course-frontend-test', function () {
        $course = \App\Models\Course::where('title', 'Frontend Development')->first();
        return view('course-frontend-test', compact('course'));
    })->name('course.frontend.test');

    Route::get('/course-uiux-test', [CourseController::class, 'showUiuxTest'])->name('course.uiux.test');
    Route::get('/course-sql-test', [CourseController::class, 'showSqlTest'])->name('course.sql.test');
    Route::get('/course-marketing-test', [CourseController::class, 'showMarketingTest'])->name('course.marketing.test');
    Route::get('/course-github-test', [CourseController::class, 'showGithubTest'])->name('course.github.test');
    Route::get('/course-graphic-test', [CourseController::class, 'showGraphicTest'])->name('course.graphic.test');
    Route::get('/course-msoffice-test', [CourseController::class, 'showMsOfficeTest'])->name('course.msoffice.test');
    Route::get('/course-cyber-test', [CourseController::class, 'showCyberTest'])->name('course.cyber.test');

    // Purchase & My Courses
    Route::get('/purchase-course/{id}', [PurchaseController::class, 'purchaseCourse']);
    Route::get('/my-courses', [PurchaseController::class, 'myCourses'])->name('my.courses');

    // --- Credits & Course Locking Routes ---
    
    // 1. Course Unlock Route (Deducts 10 Credits)
    Route::post('/courses/{id}/unlock', [CourseController::class, 'unlockCourse'])->name('course.unlock');

    // 2. Test Pass & Course Completion Route (Adds 10 Credits & Locks Course)
    Route::post('/courses/{id}/complete-test', [CourseController::class, 'completeTest'])->name('course.completeTest');

    Route::post('/course/complete/{id}', [CourseController::class, 'completeCourse'])->name('course.complete');


    Route::get('/courses', [CourseController::class, 'index'])->name('courses');

    // --- Advanced Course Admission & Enrollment Workflow ---
    Route::get('/advanced-courses/{id}/apply', [CourseApplicationController::class, 'create'])->name('applications.create');
    Route::post('/advanced-courses/{id}/apply', [CourseApplicationController::class, 'store'])->name('applications.store');
    Route::get('/applications/{id}', [CourseApplicationController::class, 'status'])->name('applications.status');
    Route::post('/applications/{id}/proceed', [CourseApplicationController::class, 'proceed'])->name('applications.proceed');
    Route::get('/my-applications', [CourseApplicationController::class, 'index'])->name('applications.index');
});


// --- Admin Routes (Only Accessible to Admin) ---
Route::middleware(['auth', 'admin'])->group(function () {

    // Admin Dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // Admin Course Management
    Route::get('/admin/courses', [CourseController::class, 'index'])->name('admin.courses.index');
    Route::get('/admin/courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/admin/courses/store', [CourseController::class, 'store'])->name('courses.store');
    Route::put('/admin/courses/{id}', [CourseController::class, 'update'])->name('admin.courses.update');
    Route::delete('/admin/courses/{id}', [CourseController::class, 'destroy'])->name('admin.courses.destroy');

    // Admin Applications Management
    Route::get('/admin/applications', [AdminApplicationController::class, 'index'])->name('admin.applications.index');
    Route::get('/admin/applications/{id}', [AdminApplicationController::class, 'show'])->name('admin.applications.show');
    Route::post('/admin/applications/{id}/status', [AdminApplicationController::class, 'updateStatus'])->name('admin.applications.updateStatus');

});

// Course Dynamic Pages Routes
Route::get('/course/frontend', [CourseController::class, 'frontend'])->name('course.frontend');
Route::get('/course/msoffice', [CourseController::class, 'msoffice'])->name('course.msoffice');
Route::get('/course/uiux', [CourseController::class, 'uiux'])->name('course.uiux');
Route::get('/course/wordpress', [CourseController::class, 'wordpress'])->name('course.wordpress');
Route::get('/course/github', [CourseController::class, 'github'])->name('course.github');
Route::get('/course/marketing', [CourseController::class, 'marketing'])->name('course.marketing');
Route::get('/course/graphic', [CourseController::class, 'graphic'])->name('course.graphic');
Route::get('/course/sql', [CourseController::class, 'sql'])->name('course.sql');



Route::get('/courses', [CourseController::class, 'studentIndex'])->name('user.courses.index');
// Advanced Model courses (catalog + enrollment request only)
Route::get('/courses/advanced', [CourseController::class, 'advancedCourses'])->name('user.courses.advanced');
Route::get('/basic-courses', [CourseController::class, 'basicCourses'])->name('user.basic.courses');

Route::get('/course/frontend-owned', [CourseController::class, 'frontendOwned'])->name('course.frontend.owned');
Route::get('/course/msoffice-owned', [CourseController::class, 'msofficeOwned'])->name('course.msoffice.owned');
Route::get('/course/uiux-owned', [CourseController::class, 'uiuxOwned'])->name('course.uiux.owned');
Route::get('/course/marketing-owned', [CourseController::class, 'marketingOwned'])->name('course.marketing.owned');
Route::get('/course/github-owned', [CourseController::class, 'githubOwned'])->name('course.github.owned');
Route::get('/course/cybersecurity-owned', [CourseController::class, 'cybersecurityOwned'])->name('course.cybersecurity.owned');
Route::get('/course/graphic-owned', [CourseController::class, 'graphicOwned'])->name('course.graphic.owned');
Route::get('/course/sql-owned', [CourseController::class, 'sqlOwned'])->name('course.sql.owned');



Route::get('/internships', [InternshipController::class, 'index'])->name('internships.index');

Route::any('/test-dashboard', function () {
    return view('teacher-dashboard');
});