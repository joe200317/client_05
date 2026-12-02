@extends('layouts.app')

@section('title', 'Dr. Anubha Patel Reviews | Real Experiences & Meaningful Transformations')

@section('meta_description', 'Discover experiences from individuals who have participated in consultations, mindfulness sessions and life transformation programs with Dr. Anubha Patel.')

@push('styles')
@vite('resources/css/pages/testimonials.css')
<style>
    .reflection-marquee {
        position: relative;
        width: 100vw;
        margin-left: calc(50% - 50vw);
        overflow: hidden;
    }

    .reflection-marquee__viewport {
        overflow: hidden;
        mask-image: linear-gradient(90deg, transparent, #000 6%, #000 94%, transparent);
        -webkit-mask-image: linear-gradient(90deg, transparent, #000 6%, #000 94%, transparent);
    }

    .reflection-marquee__track {
        display: flex;
        width: max-content;
        gap: 0;
        animation: reflection-marquee-scroll 42s linear infinite;
        will-change: transform;
    }

    .reflection-marquee:hover .reflection-marquee__track,
    .reflection-marquee:focus-within .reflection-marquee__track {
        animation-play-state: paused;
    }

    .reflection-marquee__group {
        display: flex;
        gap: 14px;
        padding-right: 14px;
    }

    .reflection-marquee .reflection-card {
        flex: 0 0 auto;
        width: min(280px, 78vw);
        min-height: 0;
        height: auto;
        padding: 18px 18px 16px;
        border-radius: 18px;
    }

    .reflection-marquee .reflection-card:hover {
        transform: translateY(-2px);
    }

    .reflection-marquee .reflection-card-mark {
        font-size: 42px;
    }

    .reflection-marquee .reflection-card-badge {
        padding: 4px 8px;
        font-size: 9px;
    }

    .reflection-marquee .reflection-card-quote {
        margin: 0 0 14px;
        font-size: 15px;
        line-height: 1.45;
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .reflection-marquee .reflection-card-footer {
        padding-top: 12px;
        gap: 10px;
    }

    .reflection-marquee .reflection-card-avatar {
        width: 36px;
        height: 36px;
        font-size: 11px;
    }

    @keyframes reflection-marquee-scroll {
        from { transform: translateX(0); }
        to { transform: translateX(-50%); }
    }

    @media (prefers-reduced-motion: reduce) {
        .reflection-marquee__track {
            animation: none;
            flex-wrap: nowrap;
            overflow-x: auto;
            width: 100%;
            padding: 0 4vw 8px;
            scroll-snap-type: x mandatory;
        }

        .reflection-marquee__group:last-child {
            display: none;
        }

        .reflection-marquee .reflection-card {
            scroll-snap-align: start;
        }

        .reflections-share {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 18px 18px 16px;
            background: rgba(255, 255, 255, .96);
            border: 1px dashed #d5e2cb;
            border-radius: 18px;
            box-shadow: 0 10px 28px rgba(46, 74, 38, .05);
        }

        .reflections-share__mark {
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border-radius: 50%;
            color: #fff;
            background: linear-gradient(135deg, #215731, #2d7542 55%, #80a947);
            font-size: 14px;
        }

        .reflections-share__copy p {
            margin: 0 0 8px;
            color: #425740;
            font-size: 13.5px;
            line-height: 1.55;
        }

        .reflections-share__copy strong {
            display: block;
            margin-bottom: 4px;
            color: #24392a;
            font-size: 14px;
        }

        @media (max-width: 900px) {
            .reflections-heading {
                grid-template-columns: 1fr !important;
            }
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const marquee = document.querySelector('[data-reflection-marquee]');
        const track = document.querySelector('[data-reflection-track]');
        if (! marquee || ! track) {
            return;
        }

        const groups = track.querySelectorAll('.reflection-marquee__group');
        if (groups.length < 2) {
            return;
        }

        // Keep speed readable even with few/many cards.
        const cardCount = groups[0].querySelectorAll('.reflection-card').length;
        const duration = Math.max(28, Math.min(70, cardCount * 8));
        track.style.animationDuration = `${duration}s`;
    });
</script>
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
                    <p class="reflections-heading__note">We only publish written and video testimonials with participant consent. We do not invent stories or guarantee transformation outcomes.</p>
                </div>

                <aside class="reflections-share">
                    <span class="reflections-share__mark" aria-hidden="true">✦</span>
                    <div class="reflections-share__copy">
                        <p>Have you attended a session? We would love to hear about your experience.</p>
                        <strong>Submit Your Testimonial</strong>
                        <a href="{{ route('contact') }}" class="text-link">
                            Connect with us <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </aside>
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
                    </article>
                </div>
            @else
                @php
                    $reflectionSlides = $testimonials->values();
                @endphp

                <div class="reflection-marquee" data-reflection-marquee>
                    <div class="reflection-marquee__viewport">
                        <div class="reflection-marquee__track" data-reflection-track>
                            @foreach ([1, 2] as $loopCopy)
                                <div class="reflection-marquee__group" @if ($loopCopy === 2) aria-hidden="true" @endif>
                                    @foreach ($reflectionSlides as $testimonial)
                                        @php
                                            $nameParts = preg_split('/\s+/', trim((string) $testimonial->learner_name)) ?: [];
                                            $initials = collect($nameParts)
                                                ->filter()
                                                ->take(2)
                                                ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                                ->implode('');
                                        @endphp
                                        <article class="reflection-card">
                                            <div class="reflection-card-top">
                                                <span class="reflection-card-mark" aria-hidden="true">“</span>
                                                <span class="reflection-card-badge">Participant story</span>
                                            </div>
                                            <p class="reflection-card-quote">{{ \Illuminate\Support\Str::limit($testimonial->quote, 160) }}</p>
                                            <div class="reflection-card-footer">
                                                @if ($testimonial->photo_url)
                                                    <img
                                                        class="reflection-card-avatar reflection-card-avatar--photo"
                                                        src="{{ $testimonial->photo_url }}"
                                                        alt="{{ $testimonial->learner_name }}"
                                                        width="36"
                                                        height="36"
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
                                </div>
                            @endforeach
                        </div>
                    </div>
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
