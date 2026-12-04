@extends('layouts.app')

@section('title', 'Dr. Anubha Patel Reviews | Real Experiences & Meaningful Transformations')

@section('meta_description', 'Discover experiences from individuals who have participated in consultations, mindfulness sessions and life transformation programs with Dr. Anubha Patel.')

@push('styles')
@vite('resources/css/pages/testimonials.css')
<style>
    .reflection-marquee {
        position: relative;
        width: 100%;
        overflow: hidden;
    }

    .reflection-marquee.is-sliding {
        width: 100vw;
        margin-left: calc(50% - 50vw);
    }

    .reflection-marquee__viewport {
        overflow: hidden;
    }

    .reflection-marquee.is-sliding .reflection-marquee__viewport {
        mask-image: linear-gradient(90deg, transparent, #000 5%, #000 95%, transparent);
        -webkit-mask-image: linear-gradient(90deg, transparent, #000 5%, #000 95%, transparent);
    }

    .reflection-marquee__track {
        display: flex;
        width: max-content;
        gap: 14px;
        will-change: transform;
    }

    .reflection-marquee.is-static .reflection-marquee__track {
        width: 100%;
        justify-content: center;
        flex-wrap: wrap;
        transform: none !important;
    }

    .reflection-marquee .reflection-card {
        flex: 0 0 auto;
        min-height: 0;
        height: auto;
        padding: 18px 18px 16px;
        border-radius: 18px;
    }

    .reflection-marquee.is-static .reflection-card {
        width: min(280px, 78vw);
    }

    .reflection-marquee.is-sliding .reflection-card {
        /* JS sets an explicit width so (n-1) cards always fill the viewport. */
        width: min(320px, 72vw);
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

    @media (prefers-reduced-motion: reduce) {
        .reflection-marquee.is-sliding .reflection-marquee__viewport {
            overflow-x: auto;
            padding: 0 4vw 8px;
            scroll-snap-type: x mandatory;
            mask-image: none;
            -webkit-mask-image: none;
        }

        .reflection-marquee.is-sliding .reflection-card {
            scroll-snap-align: start;
        }
    }

    @media (max-width: 900px) {
        .reflections-heading {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const marquee = document.querySelector('[data-reflection-marquee]');
        const viewport = marquee?.querySelector('.reflection-marquee__viewport');
        const track = document.querySelector('[data-reflection-track]');
        if (! marquee || ! viewport || ! track) {
            return;
        }

        const cards = () => Array.from(track.querySelectorAll(':scope > .reflection-card'));
        const cardCount = cards().length;
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const speedPxPerSec = 42;

        let offset = 0;
        let paused = false;
        let rafId = 0;
        let lastTs = 0;

        const gap = () => {
            const styles = window.getComputedStyle(track);
            return Number.parseFloat(styles.columnGap || styles.gap || '0') || 0;
        };

        const setStatic = () => {
            if (rafId) {
                cancelAnimationFrame(rafId);
                rafId = 0;
            }
            marquee.classList.remove('is-sliding');
            marquee.classList.add('is-static');
            track.style.removeProperty('transform');
            cards().forEach((card) => card.style.removeProperty('width'));
        };

        const sizeCardsToFill = () => {
            const n = cards().length;
            if (n < 2) {
                return;
            }

            const g = gap();
            const viewportWidth = viewport.clientWidth;
            // While 1 card exits left, the remaining (n-1) cards must still cover the viewport
            // so the next card is already entering from the right — no empty strip.
            const width = Math.max(
                240,
                Math.ceil((viewportWidth - (g * Math.max(0, n - 2))) / (n - 1))
            );

            cards().forEach((card) => {
                card.style.width = `${width}px`;
            });
        };

        const recycleOffscreenCards = () => {
            const g = gap();
            let guard = cards().length + 2;

            while (guard-- > 0) {
                const first = track.firstElementChild;
                if (! first || ! first.classList.contains('reflection-card')) {
                    break;
                }

                const width = first.offsetWidth;
                // Fully past the left edge — move to the right end (already entering as others leave).
                if (offset > -width) {
                    break;
                }

                track.appendChild(first);
                offset += width + g;
            }
        };

        const tick = (ts) => {
            if (! lastTs) {
                lastTs = ts;
            }

            const dt = Math.min(0.064, (ts - lastTs) / 1000);
            lastTs = ts;

            if (! paused) {
                offset -= speedPxPerSec * dt;
                recycleOffscreenCards();
                track.style.transform = `translate3d(${offset}px, 0, 0)`;
            }

            rafId = window.requestAnimationFrame(tick);
        };

        const startSliding = () => {
            marquee.classList.remove('is-static');
            marquee.classList.add('is-sliding');
            sizeCardsToFill();
            offset = 0;
            lastTs = 0;
            track.style.transform = 'translate3d(0, 0, 0)';

            if (reduceMotion) {
                return;
            }

            if (rafId) {
                cancelAnimationFrame(rafId);
            }
            rafId = window.requestAnimationFrame(tick);
        };

        if (cardCount < 3) {
            setStatic();
            return;
        }

        startSliding();

        marquee.addEventListener('mouseenter', () => { paused = true; });
        marquee.addEventListener('mouseleave', () => { paused = false; });
        marquee.addEventListener('focusin', () => { paused = true; });
        marquee.addEventListener('focusout', () => {
            if (! marquee.contains(document.activeElement)) {
                paused = false;
            }
        });

        window.addEventListener('resize', () => {
            if (cardCount < 3) {
                return;
            }
            sizeCardsToFill();
            offset = 0;
            track.style.transform = 'translate3d(0, 0, 0)';
        }, { passive: true });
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
                    $reflectionSlides = $testimonials->unique('id')->values();
                    $canSlideReflections = $reflectionSlides->count() >= 3;
                @endphp

                <div
                    class="reflection-marquee {{ $canSlideReflections ? 'is-sliding' : 'is-static' }}"
                    data-reflection-marquee
                    data-card-count="{{ $reflectionSlides->count() }}"
                >
                    <div class="reflection-marquee__viewport">
                        <div class="reflection-marquee__track" data-reflection-track>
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
