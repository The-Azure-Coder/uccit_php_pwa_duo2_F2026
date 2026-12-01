<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');
        $search = is_string($search) ? trim($search) : '';

        $courses = Course::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($matchingCourse) use ($search) {
                    $matchingCourse->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->orderBy('code')
            ->get();

        return view('courses.index', compact('courses', 'search'));
    }

    public function show(Course $course): View
    {
        return view('courses.show', compact('course'));
    }
}
