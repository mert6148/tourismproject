<footer class="site-footer">
    <div class="container footer-main">
        <div class="footer-brand">
            <a class="brand brand-light" href="{{ route('home') }}" aria-label="Elsewhere home">
                <span class="brand-mark" aria-hidden="true">e</span>
                <span>elsewhere<span class="brand-period">.</span></span>
            </a>
            <p>Go a little further.<br>Come back a little closer.</p>
        </div>

        <nav class="footer-links" aria-label="Footer navigation">
            <div>
                <span class="footer-label">Explore</span>
                <a href="{{ route('destinations.index') }}">Destinations</a>
                <a href="{{ route('trips.index') }}">Our trips</a>
            </div>
            <div>
                <span class="footer-label">Get to know us</span>
                <a href="{{ route('about') }}">Our story</a>
                <a href="{{ route('contact') }}">Contact</a>
            </div>
            <div>
                <span class="footer-label">Say hello</span>
                <a href="mailto:hello@elsewhere.travel">hello@elsewhere.travel</a>
                <span>Made for curious people.</span>
            </div>
        </nav>
    </div>

    <div class="container footer-bottom">
        <span>© {{ date('Y') }} Elsewhere Travel Co.</span>
        <span>Thoughtful travel, better stories.</span>
    </div>
</footer>
