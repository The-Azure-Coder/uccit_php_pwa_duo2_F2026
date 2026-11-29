<footer class="portal-footer">
    <div class="footer-container">
        <div class="footer-desc">
            <a href="{{ url('/') }}" aria-label="UCC IT Portal home"><img src="{{ asset('images/logo.png') }}" alt="University of the Commonwealth Caribbean logo"></a>
            <p>IT Portal provides students and staff with information about courses, faculty, admissions, and department services.</p>
        </div>
        <div class="footer-links">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="{{ url('/staff') }}">Staff Directory</a></li>
                <li><a href="{{ url('/courses') }}">Courses</a></li>
                <li><a href="{{ url('/admissions') }}">Admissions</a></li>
                <li><a href="{{ url('/social-media') }}">Social Media</a></li>
                <li><a href="{{ url('/contact') }}">Contact HOD</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-copy"><p>&copy; IT Portal {{ now()->year }}. All rights reserved.</p></div>
</footer>
