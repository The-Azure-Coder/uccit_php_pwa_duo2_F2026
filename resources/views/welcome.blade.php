<x-app-layout>
    <section class="hero-container">
        <div class="home-shell hero-grid">
            <div class="hero-wlc">
                <p class="home-eyebrow">UCC · DEPARTMENT OF INFORMATION TECHNOLOGY</p>
                <h1>Learn. Connect<br><span>Build your future</span></h1>
                <p class="home-hero-description">Everything IT that you need to succeed, right here in the IT Portal. Explore courses, meet faculty, and find the information you need to take your next step.</p>
                <div class="hero-btn">
                    <a class="explore-btn primary" href="{{ url('/courses') }}">Explore courses <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                    <a class="explore-btn secondary" href="{{ url('/contact') }}">Contact HOD</a>
                </div>
            </div>
            <div class="hero-art" aria-label="IT portal overview">
                <div class="display-card">
                    <p class="card-eyebrow">WELCOME TO THE IT DEPARTMENT</p>
                    <h2>Academic information, simplified.</h2>
                    <div class="code-window" aria-hidden="true">
                        <p><span>&lt;portal</span> department="IT"<span>&gt;</span></p>
                        <p class="indent">courses = explore()</p>
                        <p class="indent">faculty = connect()</p>
                        <p class="indent">future = build()</p>
                        <p><span>&lt;/portal&gt;</span></p>
                    </div>
                    <div class="hero-stats">
                        <div><strong>Courses</strong><span>Explore programmes</span></div>
                        <div><strong>Faculty</strong><span>Meet our team</span></div>
                        <div><strong>24/7</strong><span>Information access</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="summary-container">
        <div class="home-shell">
            <p class="home-eyebrow">YOUR DEPARTMENT PORTAL</p>
            <h2 class="home-section-title">What would you like to do?</h2>
            <p class="home-section-description">Quick access to the essential resources and services of the department.</p>
            <div class="card-container">
                <a class="home-service-card" href="{{ url('/staff') }}"><span class="home-service-icon"><i class="fa-solid fa-user-tie" aria-hidden="true"></i></span><h3>Staff Directory</h3><p>Get to know the faculty and staff team.</p><span class="home-card-link">Find staff <i class="fa-solid fa-arrow-right home-arrow" aria-hidden="true"></i></span></a>
                <a class="home-service-card" href="{{ url('/courses') }}"><span class="home-service-icon"><i class="fa-solid fa-list" aria-hidden="true"></i></span><h3>Browse Courses</h3><p>Explore course information and requirements.</p><span class="home-card-link">View courses <i class="fa-solid fa-arrow-right home-arrow" aria-hidden="true"></i></span></a>
                <a class="home-service-card" href="{{ url('/admissions') }}"><span class="home-service-icon"><i class="fa-solid fa-star" aria-hidden="true"></i></span><h3>Admissions</h3><p>Review admissions information and application steps.</p><span class="home-card-link">How to apply <i class="fa-solid fa-arrow-right home-arrow" aria-hidden="true"></i></span></a>
                <a class="home-service-card" href="{{ url('/social-media') }}"><span class="home-service-icon"><i class="fa-solid fa-share-nodes" aria-hidden="true"></i></span><h3>Social Media</h3><p>Find the department’s social media channels.</p><span class="home-card-link">Connect with us <i class="fa-solid fa-arrow-right home-arrow" aria-hidden="true"></i></span></a>
                <a class="home-service-card" href="{{ url('/contact') }}"><span class="home-service-icon"><i class="fa-regular fa-envelope" aria-hidden="true"></i></span><h3>Contact the HOD</h3><p>Send a question to the Head of Department.</p><span class="home-card-link">Send a message <i class="fa-solid fa-arrow-right home-arrow" aria-hidden="true"></i></span></a>
                <a class="home-service-card" href="{{ Auth::check() ? route('dashboard') : route('login') }}"><span class="home-service-icon"><i class="fa-solid fa-lock" aria-hidden="true"></i></span><h3>Admin Portal</h3><p>Sign in to access department administration.</p><span class="home-card-link">Open portal <i class="fa-solid fa-arrow-right home-arrow" aria-hidden="true"></i></span></a>
            </div>
        </div>
    </section>

    <section class="home-cta-section">
        <div class="home-shell">
            <div class="home-cta">
                <div><h2>Have a question about your studies?</h2><p>Contact the department and we’ll help you find the right information.</p></div>
                <a href="{{ url('/contact') }}">Contact the Department <i class="fa-solid fa-arrow-right home-arrow" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>
</x-app-layout>
