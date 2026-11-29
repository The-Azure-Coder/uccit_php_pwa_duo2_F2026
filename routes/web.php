<?php

use App\Http\Controllers\ProfileController;
use App\Models\Course;
use App\Models\Message;
use App\Models\Staff;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// These route shells let the shared navigation work while feature tasks add their full pages.
Route::view('/courses', 'features.placeholder', [
    'title' => 'Courses',
    'description' => 'Explore Information Technology courses offered by UCC.',
])->name('courses.index');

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

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
