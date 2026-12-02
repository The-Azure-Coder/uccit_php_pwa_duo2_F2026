<x-app-layout>
    <section class="course-page-heading">
        <div class="home-shell">
            <p class="page-breadcrumb"><a href="{{ route('home') }}">Home</a> / Staff Directory</p>
            <h1>Meet our department</h1>
            <p>Connect with the lecturers and support staff who keep the IT Department running.</p>
        </div>
    </section>
    <section class="public-staff">
        <div class="staff-directory-content">
            <div class="home-shell">
                <div class="staff-directory-toolbar">
                    <form class="staff-search" action="{{ route('staff.index') }}" method="GET" role="search">
                        <label class="visually-hidden" for="staff-search">Search staff directory</label>
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        <input type="search" id="staff-search" name="search" placeholder="Search name or position..." value="{{ $search }}">
                    </form>
                    <div class="staff-directory-meta" aria-live="polite">
                        {{ $staff->count() }} {{ $staff->count() === 1 ? 'staff member' : 'staff members' }}
                    </div>
                </div>
                <div class="cardCon">
                    @forelse ($staff as $member)
                        @php
                            $photo = basename(str_replace('\\', '/', $member->photo ?? ''));
                            $storedPhoto = preg_match('~^staff/[A-Za-z0-9_-]+\.(jpg|jpeg|png)$~i', $member->photo ?? '') && \Illuminate\Support\Facades\Storage::disk('public')->exists($member->photo);
                            $photoUrl = $storedPhoto ? asset('storage/'.$member->photo) : ($photo !== '' && is_file(public_path('uploads/'.$photo)) ? asset('uploads/'.rawurlencode($photo)) : null);
                            $nameParts = collect(preg_split('/\s+/u', trim($member->name)) ?: [])
                                ->filter(fn ($part) => !in_array(mb_strtolower(rtrim($part, '.')), ['dr', 'prof', 'mr', 'mrs', 'ms', 'miss'], true))
                                ->values();
                            $initials = $nameParts->isEmpty() ? '' : mb_strtoupper(mb_substr($nameParts->first(), 0, 1).($nameParts->count() > 1 ? mb_substr($nameParts->last(), 0, 1) : ''));
                        @endphp
                        <article class="staffCard">
                            <div class="top">
                                @if ($photoUrl)
                                    <img class="staff-photo" src="{{ $photoUrl }}" alt="Photo of {{ $member->name }}">
                                @else
                                    <div class="staff-avatar" aria-hidden="true">{{ $initials }}</div>
                                @endif
                                <div class="staffDetail"><h2>{{ $member->name }}</h2><p class="link">{{ $member->position }}</p></div>
                            </div>
                            <hr>
                            <div class="bottom">
                                <p><i class="fa-solid fa-phone" aria-hidden="true"></i> <a href="tel:{{ preg_replace('/[^0-9+]/', '', $member->phone) }}">{{ $member->phone }}</a></p>
                                <p><i class="fa-solid fa-envelope" aria-hidden="true"></i> <a href="mailto:{{ $member->email }}">{{ $member->email }}</a></p>
                            </div>
                        </article>
                    @empty
                        <div class="staff-search-empty">
                            @if ($search !== '')
                                No staff members matched your search. <a href="{{ route('staff.index') }}">View all staff</a>
                            @else
                                No staff members are listed yet.
                            @endif
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
