@php
    $nameParts = array_values(array_filter(explode(' ', trim(Auth::user()->name))));
    $userInitials = strtoupper(substr($nameParts[0] ?? 'A', 0, 1));
    if (count($nameParts) > 1) {
        $userInitials .= strtoupper(substr($nameParts[count($nameParts) - 1], 0, 1));
    }
@endphp
<header class="admin-header">
    <div class="crumbs">
        <p>Admin Portal&nbsp; / &nbsp;<strong>{{ request()->routeIs('dashboard') ? 'Dashboard' : ucfirst(request()->segment(2) ?? 'Dashboard') }}</strong></p>
    </div>
    <div class="profile">
        <div class="profile-initials" aria-hidden="true">{{ $userInitials }}</div>
        <p class="profile-name">{{ Auth::user()->name }}</p>
    </div>
</header>
