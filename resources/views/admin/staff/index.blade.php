<x-admin-layout>
    <div class="dashboard-heading">
        <div><h1>Manage staff</h1><p>View the staff members listed in the department directory.</p></div>
        <a class="dashboard-btn" href="{{ route('admin.staff.create') }}"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add staff member</a>
    </div>
    @if (session('status')) <div class="flash-success" role="status">{{ session('status') }}</div> @endif
    <div class="dashboard-panel course-toolbar"><strong>Staff directory</strong><span>{{ $staff->count() }} staff members</span></div>
    <div class="dashboard-panel table-style course-table">
        <table aria-label="Staff directory">
            <thead><tr><th>Photo</th><th>Name</th><th>Position</th><th>Email</th><th>Phone</th><th>Action</th></tr></thead>
            <tbody>
                @forelse ($staff as $member)
                    @php
                        $photo = basename(str_replace('\\', '/', $member->photo ?? ''));
                        $storedPhoto = preg_match('~^staff/[A-Za-z0-9_-]+\.(jpg|jpeg|png)$~i', $member->photo ?? '') && \Illuminate\Support\Facades\Storage::disk('public')->exists($member->photo);
                        $photoUrl = $storedPhoto ? asset('storage/'.$member->photo) : ($photo !== '' && is_file(public_path('uploads/'.$photo)) ? asset('uploads/'.rawurlencode($photo)) : null);
                        $nameParts = collect(preg_split('/\s+/u', trim($member->name)) ?: [])->filter(fn ($part) => !in_array(mb_strtolower(rtrim($part, '.')), ['dr', 'prof', 'mr', 'mrs', 'ms', 'miss'], true))->values();
                        $initials = $nameParts->isEmpty() ? '' : mb_strtoupper(mb_substr($nameParts->first(), 0, 1).($nameParts->count() > 1 ? mb_substr($nameParts->last(), 0, 1) : ''));
                    @endphp
                    <tr>
                        <td>@if ($photoUrl)<img src="{{ $photoUrl }}" alt="" width="48" height="48" style="object-fit: cover; border-radius: 8px">@else<span class="staff-admin-avatar" aria-hidden="true">{{ $initials }}</span>@endif</td>
                        <td><strong>{{ $member->name }}</strong></td><td>{{ $member->position }}</td>
                        <td><a href="mailto:{{ $member->email }}">{{ $member->email }}</a></td><td>{{ $member->phone }}</td>
                        <td><form method="POST" action="{{ route('admin.staff.destroy', $member) }}" x-data x-on:submit="window.confirm('Delete this staff member and photo?') || $event.preventDefault()">
                            @csrf @method('DELETE')
                            <button type="submit" class="delete-btn" aria-label="Delete {{ $member->name }}">Delete</button>
                        </form></td>
                    </tr>
                @empty
                    <tr><td colspan="6">No staff members have been added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin-layout>
