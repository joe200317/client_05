@extends('layouts.app')

@section('title', 'Dr. Anubha Patel Reviews | Real Experiences & Meaningful Transformations')

@section('meta_description', 'Discover experiences from individuals who have participated in consultations, mindfulness sessions and life transformation programs with Dr. Anubha Patel.')

@push('styles')
@vite('resources/css/pages/testimonials.css')
@endpush

@section('content')
<x-layout.navbar />

<main>
    <section class="testimonials-hero">
        <x-home.leaf class="testimonials-botanical-leaf testimonials-botanical-leaf--hero" />
        <div class="testimonials-hero-warmth" aria-hidden="true"></div>

        <div class="section-container testimonials-hero-grid">
            <div class="testimonials-hero-copy reveal">
                <p class="section-kicker">Real Experiences. Meaningful Transformations.</p>
                <h1>Every individual has a <span>different journey.</span></h1>
                <p>
                    Some seek clarity during difficult times, while others wish to improve their confidence, relationships or professional life.
                    Discover the experiences of individuals who have participated in our consultations, mindfulness sessions and life transformation programs.
                </p>
                <a href="#participant-reflections" class="btn btn-primary">
                    Explore reflections <span aria-hidden="true">↓</span>
                </a>
            </div>

            <div class="testimonials-hero-visual reveal">
                <div class="testimonials-hero-photo">
                    <img
                        src="{{ asset('images/testimonials-hero.webp') }}"
                        alt="A calm setting representing personal growth and reflection">
                    <div class="testimonials-photo-caption">
                        <span aria-hidden="true">✦</span>
                        <span><strong>Shared with consent</strong><small>Genuine voices only</small></span>
                    </div>
                </div>

                <div class="testimonials-orbit testimonials-orbit--outer" aria-hidden="true"></div>
                <div class="testimonials-orbit testimonials-orbit--inner" aria-hidden="true"></div>
                <span class="testimonials-satellite testimonials-satellite--one" aria-hidden="true"></span>
                <span class="testimonials-satellite testimonials-satellite--two" aria-hidden="true"></span>
            </div>
        </div>
    </section>

    <section class="journey-section section-pad">
        <div class="section-container journey-grid">
            <div class="journey-mosaic reveal">
                <div class="journey-image journey-image--large">
                    <img src="{{ asset('images/gallery-moment-focus.jpg') }}" alt="Moments of mindful learning and personal growth">
                </div>
                <div class="journey-image journey-image--small">
                    <img src="{{ asset('images/home-learning-steps.jpg') }}" alt="Taking confident steps forward in life">
                </div>
                <div class="journey-quote-card">
                    <span aria-hidden="true">“</span>
                    <p>Every meaningful transformation begins with a willingness to understand yourself.</p>
                </div>
            </div>

            <div class="journey-copy reveal">
                <p class="section-kicker">Stories of Personal Growth</p>
                <h2>Explore how individuals develop greater self-awareness and emotional understanding.</h2>
                <p>
                    Discover experiences across mindfulness, emotional wellness, professional growth and training programs —
                    always shared with participant consent.
                </p>

                <ol class="journey-steps">
                    <li>
                        <span>01</span>
                        <div><strong>Mindfulness and Emotional Wellness</strong>
                            <p>Experiences from mindfulness and emotional wellness programs.</p>
                        </div>
                    </li>
                    <li>
                        <span>02</span>
                        <div><strong>Professional and Career Growth</strong>
                            <p>Feedback from career development and personal growth sessions.</p>
                        </div>
                    </li>
                    <li>
                        <span>03</span>
                        <div><strong>Workshops and Training Programs</strong>
                            <p>Experiences from students, educators, professionals and organisations.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </div>
    </section>

    <section class="reflections-section section-pad" id="participant-reflections">
        <x-home.leaf class="testimonials-botanical-leaf testimonials-botanical-leaf--reflections" />
        <x-home.leaf class="testimonials-botanical-leaf testimonials-botanical-leaf--reflections-top" />
        <x-home.leaf class="testimonials-botanical-leaf testimonials-botanical-leaf--reflections-right" />
        <div class="section-container">
            <header class="reflections-heading reveal">
                <div>
                    <p class="section-kicker">Participant reflections</p>
                    <h2>Genuine stories, shared with care</h2>
                </div>
                <p>We only publish written and video testimonials with participant consent. We do not invent stories or guarantee transformation outcomes.</p>
            </header>

            @if ($testimonials->isEmpty())
                <div class="reflection-layout">
                    <article class="reflection-feature reveal">
                        <span class="reflection-status">Coming soon</span>

                        <div class="reflection-feature-mark" aria-hidden="true">“</div>

                        <p>
                            Genuine participant experiences will appear here once shared with consent.
                            Your journey may encourage someone else to take their first step towards personal growth.
                        </p>

                        <div class="reflection-feature-footer">
                            <span></span>
                            <small>
                                Have you attended a session?<br>
                                We would love to hear about your experience.
                            </small>
                        </div>
                    </article>

                    <div class="reflection-aside reveal">
                        <div class="reflection-seal">
                            <span aria-hidden="true">✦</span>
                            <strong>Consent-first<br>storytelling</strong>
                        </div>

                        <p>
                            Share Your Experience — submit a reflection after a session, workshop or consultation with Dr. Anubha Patel.
                        </p>

                        <a href="{{ route('contact') }}" class="text-link">
                            Submit Your Testimonial
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>
            @else
                <div class="reflection-cards">
                    @foreach ($testimonials as $testimonial)
                        @php
                            $nameParts = preg_split('/\s+/', trim((string) $testimonial->learner_name)) ?: [];
                            $initials = collect($nameParts)
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                ->implode('');
                        @endphp
                        <article class="reflection-card reveal">
                            <div class="reflection-card-top">
                                <span class="reflection-card-mark" aria-hidden="true">“</span>
                                <span class="reflection-card-badge">Participant story</span>
                            </div>
                            <p class="reflection-card-quote">{{ $testimonial->quote }}</p>
                            <div class="reflection-card-footer">
                                @if ($testimonial->photo_url)
                                    <img
                                        class="reflection-card-avatar reflection-card-avatar--photo"
                                        src="{{ $testimonial->photo_url }}"
                                        alt="{{ $testimonial->learner_name }}"
                                        width="44"
                                        height="44"
                                        loading="lazy"
                                    >
                                @else
                                    <span class="reflection-card-avatar" aria-hidden="true">{{ $initials !== '' ? $initials : 'AP' }}</span>
                                @endif
                                <div class="reflection-card-identity">
                                    <strong>{{ $testimonial->learner_name }}</strong>
                                    @if ($testimonial->program_or_role)
                                        <span>{{ $testimonial->program_or_role }}</span>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach

                    @if ($testimonials->count() < 6)
                        <article class="reflection-card reflection-card--coming reveal">
                            <div class="reflection-card-top">
                                <span class="reflection-card-mark" aria-hidden="true">“</span>
                                <span class="reflection-card-badge">Share yours</span>
                            </div>
                            <p class="reflection-card-quote">Have you attended a session, workshop or consultation? We would love to hear about your experience.</p>
                            <div class="reflection-card-footer">
                                <span class="reflection-card-avatar" aria-hidden="true">✦</span>
                                <div class="reflection-card-identity">
                                    <strong>Submit Your Testimonial</strong>
                                    <span><a href="{{ route('contact') }}">Connect with us</a></span>
                                </div>
                            </div>
                        </article>
                    @endif
                </div>
            @endif

        </div>
    </section>
</main>

<x-layout.mind-training-cta
    eyebrow="Begin your own journey"
    title="Every meaningful transformation begins with a willingness to understand yourself."
    description="Take the first step towards greater awareness, confidence and conscious living."
    button-text="Book a Session"
    :button-url="route('contact')" />

<x-layout.footer />
@endsection
