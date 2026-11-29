<x-admin-layout>
    <div class="dashboard-heading">
        <div>
            <h1>Dashboard</h1>
            <p>Welcome back, {{ Auth::user()->name }}! Here's your department overview.</p>
        </div>
        <a href="{{ url('/admin/courses/create') }}" class="dashboard-btn">
            <i class="fa-solid fa-plus" aria-hidden="true"></i> Add course
        </a>
    </div>

    <section class="dashboard-stats" aria-label="Department statistics">
        <article class="stat-card">
            <div><h3>TOTAL COURSES</h3><p>{{ $totalCourses }}</p></div>
            <span class="stat-icon" aria-hidden="true"><i class="fa-solid fa-book-open"></i></span>
        </article>
        <article class="stat-card">
            <div><h3>STAFF MEMBERS</h3><p>{{ $totalStaff }}</p></div>
            <span class="stat-icon" aria-hidden="true"><i class="fa-solid fa-users"></i></span>
        </article>
        <article class="stat-card">
            <div><h3>HOD MESSAGES</h3><p>{{ $totalMessages }}</p></div>
            <span class="stat-icon" aria-hidden="true"><i class="fa-solid fa-envelope"></i></span>
        </article>
    </section>

    <section class="dashboard-panels">
        <div class="dashboard-panel table-style">
            <div class="panel-heading">
                <h2>Recent messages</h2>
                <a href="{{ url('/admin/messages') }}">View all <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <table>
                <thead><tr><th>FROM</th><th>SUBJECT</th><th>RECEIVED</th></tr></thead>
                <tbody>
                    @forelse ($recentMessages as $message)
                        <tr>
                            <td>{{ $message->name }}</td>
                            <td>{{ $message->subject }}</td>
                            <td>{{ $message->created_at }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3">No recent messages.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="dashboard-panel actions-panel">
            <div class="panel-heading"><h2>Quick actions</h2></div>
            <div class="action-item">
                <h3>Manage course catalogue</h3>
                <p>Add, edit or delete courses and prerequisites.</p>
                <a href="{{ url('/admin/courses') }}">Manage courses <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="action-item">
                <h3>Maintain staff directory</h3>
                <p>Add staff and manage directory information.</p>
                <a href="{{ url('/admin/staff') }}">Manage staff <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="action-item">
                <h3>Review enquiries</h3>
                <p>View messages sent through the public contact form.</p>
                <a href="{{ url('/admin/messages') }}">Read messages <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>
</x-admin-layout>
