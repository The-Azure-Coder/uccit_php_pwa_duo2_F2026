<x-app-layout>
    <section class="course-page-heading">
        <div class="home-shell">
            <p class="page-breadcrumb"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('courses.index') }}">Courses</a> / {{ $course->code }}</p>
            <h1>{{ $course->name }}</h1>
            <p>Course information and requirements.</p>
        </div>
    </section>

    <section class="course-page-content">
        <div class="home-shell">
            <article class="course-detail-card">
                <span class="home-course-code">{{ $course->code }}</span>
                <h2>About this course</h2>
                <p class="course-detail-description">{{ $course->description }}</p>
                <div class="course-detail-facts">
                    <div><span>Credits</span><strong>{{ $course->credits }}</strong></div>
                    <div><span>Prerequisites</span><strong>{{ $course->prerequisites ?: 'None' }}</strong></div>
                </div>
                <a class="course-back-link" href="{{ route('courses.index') }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to courses</a>
            </article>
        </div>
    </section>
</x-app-layout>
