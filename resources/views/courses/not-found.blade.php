<x-app-layout>
    <section class="course-page-heading">
        <div class="home-shell">
            <p class="page-breadcrumb"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('courses.index') }}">Courses</a> / Not found</p>
            <h1>Course not found</h1>
            <p>We could not find the course you requested.</p>
        </div>
    </section>

    <section class="course-page-content">
        <div class="home-shell">
            <div class="course-detail-card">
                <p>Check the course link or return to the catalogue to browse available courses.</p>
                <a class="course-back-link" href="{{ route('courses.index') }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to courses</a>
            </div>
        </div>
    </section>
</x-app-layout>
