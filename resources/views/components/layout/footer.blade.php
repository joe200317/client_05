<footer class="site-footer">
    <div class="section-container">
        <div class="footer-main">
            <div class="footer-brand-block">
                <a href="{{ route('home') }}" class="footer-brand" aria-label="Dr. Anubha Patel home">
                    <img class="footer-brand-icon" src="{{ asset('images/mind-training-lotus-mark.png') }}" alt="" width="40" height="37">
                    <span>Dr. Anubha Patel<small>Transform Your Life. Redefine Your Success.</small></span>
                </a>
                <p>Empowering individuals through mindfulness, holistic wellness, self-awareness and conscious living.</p>
            </div>

            <div class="footer-links-grid">
                <div class="footer-column">
                    <h2>Quick Links</h2>
                    <nav aria-label="Footer navigation">
                        <a href="{{ route('home') }}">Home</a>
                        <a href="{{ route('about') }}">About Us</a>
                        <a href="{{ route('programs') }}">Programs</a>
                        <a href="{{ route('testimonials') }}">Testimonials</a>
                        <a href="{{ route('blogs') }}">Blogs</a>
                        <a href="{{ route('gallery') }}">Gallery</a>
                        <a href="{{ route('contact') }}">Contact Us</a>
                    </nav>
                </div>

                <div class="footer-column">
                    <h2>Our Expertise</h2>
                    <nav aria-label="Expertise areas">
                        <a href="{{ route('programs') }}">Mindfulness</a>
                        <a href="{{ route('programs') }}">Mind and Memory Training</a>
                        <a href="{{ route('programs') }}">Holistic Wellness</a>
                        <a href="{{ route('programs') }}">Life Transformation</a>
                        <a href="{{ route('programs') }}">Occult Guidance</a>
                        <a href="{{ route('programs') }}">Corporate Training</a>
                    </nav>
                </div>
            </div>
        </div>

        <div class="footer-disclaimer">
            <p><strong>Important Disclaimer:</strong> Our consultations and programs are intended for educational purposes, personal development and general wellness. They are not a substitute for professional medical treatment, psychological therapy, legal advice or financial advice. Individual experiences and outcomes may vary.</p>
        </div>

        <div class="footer-bottom">
            <p>© {{ date('Y') }} Dr. Anubha Patel. All Rights Reserved.</p>
            <p>Privacy Policy · Terms and Conditions · Cancellation and Refund Policy</p>
        </div>
    </div>
</footer>
