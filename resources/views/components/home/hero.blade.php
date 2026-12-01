

<section class="hero-section" aria-labelledby="hero-title">
    <x-home.leaf class="botanical-leaf--hero" />
    <div class="hero-container">

        <div class="hero-content">
            <p class="hero-eyebrow"><span class="hero-eyebrow-mark" aria-hidden="true"></span> Awaken Your Inner Potential</p>

            <h1 id="hero-title">
                Discover Your Inner Power<br>
                <span class="hero-title-accent">Transform Your Mind. Transform Your Life.</span>
            </h1>

            <p class="hero-description">
                Unlock your hidden potential, understand your emotions and discover a meaningful approach to health, wealth, career and relationships through conscious living.
                Begin your life transformation journey with Dr. Anubha Patel.
            </p>

            <div class="hero-actions">
                <a href="{{ route('programs') }}" class="btn btn-primary hero-primary-action">
                    Explore Our Programs
                    <span aria-hidden="true">↗</span>
                </a>

                <a href="{{ route('contact') }}" class="btn btn-outline hero-secondary-action" data-open-session-modal>
                    Book a Session
                </a>
            </div>

            <p class="hero-reassurance"><span aria-hidden="true">✳</span> Transform Your Life. Redefine Your Success.</p>
        </div>

        <div class="hero-image-wrapper">
            <img
                src="{{ asset('images/gallery-moment-meditation.png') }}"
                alt="Peaceful wellness setting representing mindful living and inner transformation"
                class="hero-image"
                fetchpriority="high"
                width="768"
                height="823"
            >
            <div class="hero-image-note">
                <span class="hero-image-note-icon" aria-hidden="true">✳</span>
                <span><strong>Conscious living</strong><small>Awareness · Wellness · Purpose</small></span>
            </div>
        </div>

    </div>
</section>
