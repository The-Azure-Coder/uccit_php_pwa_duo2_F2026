<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');
        $search = is_string($search) ? trim($search) : '';
        $staff = Staff::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($matchingStaff) use ($search) {
                    $matchingStaff->where('name', 'like', "%{$search}%")
                        ->orWhere('position', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->get();

        return view('staff.index', compact('staff', 'search'));
    }
}
