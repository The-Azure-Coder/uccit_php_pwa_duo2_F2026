<x-app-layout>
    <section class="course-page-heading">
        <div class="home-shell">
            <p class="page-breadcrumb"><a href="{{ route('home') }}">Home</a> / {{ $title }}</p>
            <h1>{{ $title }}</h1>
            <p>{{ $description }}</p>
        </div>
    </section>

    <section class="summary-container">
        <div class="home-shell">
            <article class="dashboard-panel feature-page-placeholder">
                <span class="home-service-icon"><i class="fa-solid fa-layer-group" aria-hidden="true"></i></span>
                <h2>{{ $title }} page scaffold</h2>
                <p>This route is connected to the shared portal layout. The feature-specific content will be added in its Phase 2 implementation task.</p>
                <a class="home-card-link" href="{{ route('home') }}">Return home <i class="fa-solid fa-arrow-right home-arrow" aria-hidden="true"></i></a>
            </article>
        </div>
    </section>
</x-app-layout>
