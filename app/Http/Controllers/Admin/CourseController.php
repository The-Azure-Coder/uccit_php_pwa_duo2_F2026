<?php
/* Author: Tyrese Morgan | Description: Handle course search and administrator updates. */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use App\Models\Course;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');
        $search = is_string($search) ? trim($search) : '';
        // Apply the search only when a course code or name was entered.
        $courses = Course::query()
            ->when($search !== '', fn ($query) => $query->where(function ($matchingCourse) use ($search) {
                $matchingCourse->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            }))
            ->orderBy('code')
            ->get();

        return view('admin.courses.index', compact('courses', 'search'));
    }

    public function create(): View
    {
        return view('admin.courses.form', ['course' => new Course]);
    }

    public function store(CourseRequest $request): RedirectResponse
    {
        return $this->save($request, new Course);
    }

    public function edit(Course $course): View
    {
        return view('admin.courses.form', compact('course'));
    }

    public function update(CourseRequest $request, Course $course): RedirectResponse
    {
        return $this->save($request, $course);
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return to_route('admin.courses.index')->with('status', 'Course deleted.');
    }

    private function save(CourseRequest $request, Course $course): RedirectResponse
    {
        // The same save method handles both new and existing courses.
        $status = $course->exists ? 'Course updated.' : 'Course added.';

        try {
            $course->fill($request->validated())->save();
        } catch (UniqueConstraintViolationException) {
            // Another request may have claimed this code after validation.
            throw ValidationException::withMessages(['code' => $request->messages()['code.unique']]);
        }

        return to_route('admin.courses.index')->with('status', $status);
    }
}
