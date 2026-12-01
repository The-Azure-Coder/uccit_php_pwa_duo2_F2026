<?php

use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProfileController;
use App\Models\Course;
use App\Models\Message;
use App\Models\Staff;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Keep the course catalogue in Laravel while the other public feature routes are scaffolded.
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])
    ->name('courses.show')
    ->missing(fn () => response()->view('courses.not-found', [], 404));

Route::view('/staff', 'features.placeholder', [
    'title' => 'Staff Directory',
    'description' => 'Meet the Information Technology faculty and staff.',
])->name('staff.index');

Route::view('/admissions', 'features.placeholder', [
    'title' => 'Admissions',
    'description' => 'Find admissions information and application guidance.',
])->name('admissions');

Route::view('/social-media', 'features.placeholder', [
    'title' => 'Social Media',
    'description' => 'Connect with UCC through its social media channels.',
])->name('social-media');

Route::view('/contact', 'features.placeholder', [
    'title' => 'Contact the HOD',
    'description' => 'Contact the Head of Department with a question or enquiry.',
])->name('contact');

Route::get('/dashboard', function () {
    return view('dashboard', [
        'totalCourses' => Course::count(),
        'totalStaff' => Staff::count(),
        'totalMessages' => Message::count(),
        'recentMessages' => Message::query()->latest('created_at')->limit(5)->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('courses', AdminCourseController::class)->except('show');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
