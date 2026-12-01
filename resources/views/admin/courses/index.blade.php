<x-admin-layout>
    <div class="dashboard-heading">
        <div>
            <h1>Manage courses</h1>
            <p>View, edit or remove department course records.</p>
        </div>
        <a href="{{ route('admin.courses.create') }}" class="dashboard-btn">
            <i class="fa-solid fa-plus" aria-hidden="true"></i> Add course
        </a>
    </div>

    @if (session('status'))
        <div class="flash-success" role="status">{{ session('status') }}</div>
    @endif

    <div class="dashboard-panel course-toolbar">
        <form action="{{ route('admin.courses.index') }}" method="GET" role="search">
            <input type="search" name="search" class="course-search" placeholder="Search courses..."
                aria-label="Search courses" value="{{ $search }}">
        </form>
        <span>{{ $courses->count() }} {{ $courses->count() === 1 ? 'course' : 'courses' }}</span>
    </div>

    <div class="dashboard-panel course-table table-style">
        <table aria-label="Department courses">
            <thead>
                <tr>
                    <th scope="col">Code</th>
                    <th scope="col">Course name</th>
                    <th scope="col">Credits</th>
                    <th scope="col">Prerequisites</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courses as $course)
                    <tr>
                        <td><strong>{{ $course->code }}</strong></td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->credits }}</td>
                        <td>{{ $course->prerequisites ?: 'None' }}</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.courses.edit', $course) }}" aria-label="Edit {{ $course->code }}">Edit</a>
                                <form action="{{ route('admin.courses.destroy', $course) }}" method="POST"
                                    x-data x-on:submit="window.confirm('Delete this course?') || $event.preventDefault()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-btn" aria-label="Delete {{ $course->code }}">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No courses found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin-layout>
