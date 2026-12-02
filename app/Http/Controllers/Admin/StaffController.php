<?php
/* Author: Nicolos Smith | Description: Validate staff photo uploads and clean up deleted files. */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StaffRequest;
use App\Models\Staff;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class StaffController extends Controller
{
    public function index(): View
    {
        return view('admin.staff.index', ['staff' => Staff::orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('admin.staff.create');
    }

    public function store(StaffRequest $request): RedirectResponse
    {
        $form_data = $request->safe()->except('photo');
        $photo = $request->file('photo')->store('staff', 'public');
        if ($photo === false) {
            throw new RuntimeException('Unable to save the staff photo.');
        }

        // Remove the uploaded photo if saving the staff record fails.
        try {
            Staff::create($form_data + ['photo' => $photo]);
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($photo);
            throw $exception;
        }

        return to_route('admin.staff.index')->with('status', 'Staff member added successfully.');
    }

    public function destroy(Staff $staff): RedirectResponse
    {
        $photo = $staff->photo;
        // Keep a shared photo until its last staff record has been removed.
        $shared = Staff::where('photo', $photo)->whereKeyNot($staff->getKey())->exists();
        $staff->delete();

        // Only delete files whose paths match the expected upload locations.
        if (! $shared && preg_match('~^staff/[A-Za-z0-9_-]+\.(jpg|jpeg|png)$~i', $photo)) {
            if (Storage::disk('public')->exists($photo) && ! Storage::disk('public')->delete($photo)) {
                return to_route('admin.staff.index')->with('status', 'Staff member deleted, but the photo could not be removed.');
            }
        } elseif (! $shared && preg_match('/^[A-Za-z0-9_-]+\.(jpg|jpeg|png)$/i', $photo)) {
            $legacyPhoto = public_path('uploads/'.$photo);
            if (is_file($legacyPhoto) && ! unlink($legacyPhoto)) {
                return to_route('admin.staff.index')->with('status', 'Staff member deleted, but the photo could not be removed.');
            }
        }

        return to_route('admin.staff.index')->with('status', 'Staff member deleted.');
    }
}
