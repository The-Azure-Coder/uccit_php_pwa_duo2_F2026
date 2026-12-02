<?php
/* Author: Tyrese Morgan | Description: Protect admin routes behind authentication. */

use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\StaffController as AdminStaffController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StaffController;
use App\Models\Course;
use App\Models\Message;
use App\Models\Staff;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Show a custom 404 page when a requested course does not exist.
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])
    ->name('courses.show')
    ->missing(fn () => response()->view('courses.not-found', [], 404));

Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');

Route::view('/admissions', 'admissions')->name('admissions');

Route::view('/social-media', 'social-media')->name('social-media');

Route::view('/contact', 'contact')->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/dashboard', function () {
    return view('dashboard', [
        'totalCourses' => Course::count(),
        'totalStaff' => Staff::count(),
        'totalMessages' => Message::count(),
        'recentMessages' => Message::query()->latest('created_at')->limit(5)->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

// Require a signed-in user for course, staff, and message administration.
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('courses', AdminCourseController::class)->except('show');
    Route::resource('staff', AdminStaffController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::get('/messages', [ContactController::class, 'index'])->name('messages.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
