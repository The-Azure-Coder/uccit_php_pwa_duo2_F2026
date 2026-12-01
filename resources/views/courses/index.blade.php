<x-app-layout>
    <section class="course-page-heading">
        <div class="home-shell">
            <p class="page-breadcrumb"><a href="{{ route('home') }}">Home</a> / Courses</p>
            <h1>Explore IT courses</h1>
            <p>View our course catalogue, credit values, and prerequisite information.</p>
        </div>
    </section>

    <section class="course-page-content">
        <div class="home-shell">
            <div class="course-list-toolbar">
                <form action="{{ route('courses.index') }}" method="GET" role="search">
                    <label class="visually-hidden" for="course-search">Search courses</label>
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" id="course-search" name="search" placeholder="Search by course or code..." value="{{ $search }}">
                    <button type="submit" aria-label="Search courses"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
                </form>
                <span>Showing {{ $courses->count() }} {{ $courses->count() === 1 ? 'course' : 'courses' }}</span>
            </div>

            @if ($courses->isEmpty())
                <div class="course-empty">
                    No courses matched your search.
                    <a href="{{ route('courses.index') }}">View all courses</a>
                </div>
            @else
                <div class="card-container course-list-grid">
                    @foreach ($courses as $course)
                        <article class="home-course-card">
                            <span class="home-course-code">{{ $course->code }}</span>
                            <h2>{{ $course->name }}</h2>
                            <p>{{ $course->description }}</p>
                            <div class="home-course-footer">
                                <span>{{ $course->credits }} {{ (int) $course->credits === 1 ? 'credit' : 'credits' }}</span>
                                <a href="{{ route('courses.show', $course) }}">View course <i class="fa-solid fa-arrow-right home-arrow" aria-hidden="true"></i></a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
