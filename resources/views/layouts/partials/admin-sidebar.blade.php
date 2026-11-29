<aside class="admin-sidebar">
    <div class="logo">
        <a href="{{ route('dashboard') }}" aria-label="UCC IT Portal admin dashboard">
            <img src="{{ asset('images/logo.png') }}" alt="University of the Commonwealth Caribbean logo">
        </a>
    </div>
    <p>IT DEPARTMENT · ADMIN</p>
    <div class="border"></div>
    <nav class="admin-nav" aria-label="Administration">
        <ul>
            <li><a @class(['active' => request()->routeIs('dashboard')]) href="{{ route('dashboard') }}"><i class="fa-solid fa-house" aria-hidden="true"></i>Dashboard</a></li>
            <li><a @class(['active' => request()->is('admin/courses*')]) href="{{ url('/admin/courses') }}"><i class="fa-solid fa-book-open" aria-hidden="true"></i>Courses</a></li>
            <li><a @class(['active' => request()->is('admin/staff*')]) href="{{ url('/admin/staff') }}"><i class="fa-solid fa-users" aria-hidden="true"></i>Staff directory</a></li>
            <li><a @class(['active' => request()->is('admin/messages*')]) href="{{ url('/admin/messages') }}"><i class="fa-solid fa-envelope" aria-hidden="true"></i>Messages</a></li>
            <li class="admin-nav-heading">Other</li>
            <li><a href="{{ url('/') }}"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>View public site</a></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>Log out</button>
                </form>
            </li>
        </ul>
    </nav>
</aside>
