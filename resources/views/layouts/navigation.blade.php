<header x-data="{ open: false }" class="site-header">
    <div class="logo">
        <a href="{{ url('/') }}" aria-label="UCC IT Portal home">
            <img src="{{ asset('images/logo.png') }}" alt="University of the Commonwealth Caribbean logo">
        </a>
    </div>

    <button class="portal-menu-toggle" type="button" x-on:click="open = ! open" :aria-expanded="open.toString()" aria-controls="portal-navigation">
        <span class="sr-only">Toggle navigation</span>
        <i class="fa-solid" :class="open ? 'fa-xmark' : 'fa-bars'" aria-hidden="true"></i>
    </button>

    <nav id="portal-navigation" class="portal-navigation" :class="{ 'is-open': open }" aria-label="Portal pages">
        <ul>
            <li><a href="{{ url('/') }}" @class(['active' => request()->is('/')]) x-on:click="open = false">Home</a></li>
            <li><a href="{{ url('/staff') }}" @class(['active' => request()->is('staff*')]) x-on:click="open = false">Staff Directory</a></li>
            <li><a href="{{ url('/courses') }}" @class(['active' => request()->is('courses*')]) x-on:click="open = false">Courses</a></li>
            <li><a href="{{ url('/admissions') }}" @class(['active' => request()->is('admissions*')]) x-on:click="open = false">Admissions</a></li>
            <li><a href="{{ url('/social-media') }}" @class(['active' => request()->is('social-media*')]) x-on:click="open = false">Social Media</a></li>
            <li><a href="{{ url('/contact') }}" @class(['active' => request()->is('contact*')]) x-on:click="open = false">Contact HOD</a></li>
            <li><a class="admin-link" href="{{ Auth::check() ? route('dashboard') : route('login') }}" x-on:click="open = false">Admin Portal</a></li>
            @auth
                <li class="account-link"><a href="{{ route('profile.edit') }}" x-on:click="open = false">{{ Auth::user()->name }}</a></li>
                <li class="account-link">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Log Out</button>
                    </form>
                </li>
            @endauth
        </ul>
    </nav>
</header>
