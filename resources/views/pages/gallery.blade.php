@extends('layouts.app')

@section('title', 'Mindfulness Workshops & Wellness Events Gallery | Dr. Anubha Patel')

@section('meta_description', 'Explore moments from mindfulness workshops, corporate training, educational programs and community initiatives with Dr. Anubha Patel.')

@push('styles')
    @vite('resources/css/pages/gallery.css')
@endpush

@section('content')
    @php
        $heroFrames = [
            [
                'src' => optional($photos->get(0))->image_url ?: asset('images/gallery-moment-growth.jpg'),
                'title' => optional($photos->get(0))->title ?: 'Shared growth',
                'caption' => optional($photos->get(0))->description ?: 'Community & change',
                'position' => 'back',
            ],
            [
                'src' => optional($photos->get(1))->image_url ?: asset('images/gallery-moment-focus.jpg'),
                'title' => optional($photos->get(1))->title ?: 'Focused learning',
                'caption' => optional($photos->get(1))->description ?: 'Training moments',
                'position' => 'mid',
            ],
            [
                'src' => optional($photos->get(2))->image_url ?: asset('images/gallery-moment-meditation.png'),
                'title' => optional($photos->get(2))->title ?: 'Mindful gatherings',
                'caption' => optional($photos->get(2))->description ?: 'Workshops & reflection',
                'position' => 'front',
            ],
        ];
    @endphp

    <x-layout.navbar />

    <main class="gallery-page">
        <section class="gallery-hero">
            <div class="gallery-hero-wash" aria-hidden="true"></div>
            <div class="gallery-hero-arc gallery-hero-arc--left" aria-hidden="true"></div>
            <div class="gallery-hero-arc gallery-hero-arc--right" aria-hidden="true"></div>
            <x-home.leaf class="gallery-botanical-leaf gallery-botanical-leaf--hero" />

            <div class="section-container gallery-hero-shell">
                <div class="gallery-hero-copy reveal">
                    <p class="section-kicker">Gallery of lived experiences</p>
                    <h1>Moments that capture <span>learning, connection and growth.</span></h1>
                    <p>
                        A visual journey through workshops, training sessions, community initiatives and milestones
                        from Dr. Anubha Patel’s work in mindfulness and conscious living.
                    </p>

                    <div class="gallery-hero-actions">
                        <a href="#gallery-photos" class="btn btn-primary">
                            View moments <span aria-hidden="true">↓</span>
                        </a>
                        <a href="#gallery-themes" class="text-link">
                            Explore themes <span aria-hidden="true">→</span>
                        </a>
                    </div>

                    <ul class="gallery-hero-pills" aria-label="Gallery highlights">
                        <li>Workshops</li>
                        <li>Corporate training</li>
                        <li>Community work</li>
                        <li>Recognitions</li>
                    </ul>
                </div>

                <div class="gallery-hero-stage reveal" id="gallery-hero-stage" aria-label="Preview of gallery moments">
                    <div class="gallery-hero-stage__glow" aria-hidden="true"></div>

                    @foreach ($heroFrames as $frame)
                        <article
                            class="gallery-frame gallery-frame--{{ $frame['position'] }}"
                            tabindex="0"
                            data-gallery-frame
                        >
                            <div class="gallery-frame__media">
                                <img src="{{ $frame['src'] }}" alt="{{ $frame['title'] }}">
                                @if ($frame['position'] === 'front')
                                    <span>MOMENTS</span>
                                @endif
                            </div>
                            <div class="gallery-frame__meta">
                                <strong>{{ $frame['title'] }}</strong>
                                <span>{{ $frame['caption'] }}</span>
                            </div>
                        </article>
                    @endforeach

                    <div class="gallery-hero-float gallery-hero-float--top">
                        <span>01</span>
                        <p>Workshops</p>
                    </div>
                    <div class="gallery-hero-float gallery-hero-float--bottom">
                        <span>02</span>
                        <p>Growth stories</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="gallery-themes section-pad" id="gallery-themes">
            <div class="section-container">
                <header class="gallery-section-heading reveal">
                    <p class="section-kicker">Gallery themes</p>
                    <h2>Experiences across workshops, training and community work</h2>
                    <p>
                        Each theme reflects a different space where learning, awareness and transformation
                        are shared with individuals, teams and communities.
                    </p>
                </header>

                <div class="gallery-theme-grid">
                    @foreach ($themes as $theme)
                        <article class="gallery-theme-card reveal">
                            <span class="gallery-theme-card__index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <div class="gallery-theme-card__icon" aria-hidden="true">
                                @switch($theme['slug'])
                                    @case('mindfulness-workshops')
                                        <svg viewBox="0 0 48 48" fill="none">
                                            <circle cx="24" cy="24" r="10"/>
                                            <path d="M24 8v4M24 36v4M8 24h4M36 24h4M12.5 12.5l2.8 2.8M32.7 32.7l2.8 2.8M35.5 12.5l-2.8 2.8M15.3 32.7l-2.8 2.8"/>
                                        </svg>
                                        @break
                                    @case('corporate-training')
                                        <svg viewBox="0 0 48 48" fill="none">
                                            <rect x="8" y="14" width="32" height="22" rx="3"/>
                                            <path d="M16 14V10h16v4M18 24h12M18 30h8"/>
                                        </svg>
                                        @break
                                    @case('educational-programs')
                                        <svg viewBox="0 0 48 48" fill="none">
                                            <path d="M8 20l16-8 16 8-16 8L8 20Z"/>
                                            <path d="M14 23v8c0 2 5 5 10 5s10-3 10-5v-8"/>
                                        </svg>
                                        @break
                                    @case('social-empowerment')
                                        <svg viewBox="0 0 48 48" fill="none">
                                            <circle cx="18" cy="16" r="5"/>
                                            <circle cx="32" cy="16" r="5"/>
                                            <path d="M8 36c1.5-6 5.5-9 10-9s8.5 3 10 9M22 36c1.5-6 5.5-9 10-9s8.5 3 10 9"/>
                                        </svg>
                                        @break
                                    @case('awards-recognitions')
                                        <svg viewBox="0 0 48 48" fill="none">
                                            <circle cx="24" cy="18" r="9"/>
                                            <path d="M18 26l-3 12 9-5 9 5-3-12"/>
                                        </svg>
                                        @break
                                    @case('media-appearances')
                                        <svg viewBox="0 0 48 48" fill="none">
                                            <rect x="8" y="12" width="32" height="22" rx="3"/>
                                            <path d="M16 40h16M24 34v6"/>
                                        </svg>
                                        @break
                                    @default
                                        <svg viewBox="0 0 48 48" fill="none">
                                            <path d="M14 34V14l10 6 10-6v20l-10-6-10 6Z"/>
                                        </svg>
                                @endswitch
                            </div>
                            <h3>{{ $theme['title'] }}</h3>
                            <p>{{ $theme['description'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="gallery-photos section-pad" id="gallery-photos">
            <x-home.leaf class="gallery-botanical-leaf gallery-botanical-leaf--section" />

            <div class="section-container">
                @if ($photos->isNotEmpty())
                    <header class="gallery-section-heading gallery-section-heading--split reveal">
                        <div>
                            <p class="section-kicker">Photo gallery</p>
                            <h2>Shared moments from recent experiences</h2>
                        </div>
                        <p class="gallery-photo-count">{{ $photos->count() }} {{ Str::plural('moment', $photos->count()) }}</p>
                    </header>

                    <div class="gallery-masonry">
                        @foreach ($photos as $photo)
                            @php
                                $spanClass = match ($loop->iteration % 5) {
                                    1 => 'gallery-card--tall',
                                    3 => 'gallery-card--wide',
                                    default => '',
                                };
                            @endphp
                            <article class="gallery-card reveal {{ $spanClass }}">
                                <div class="gallery-card-image">
                                    <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}">
                                    <span class="gallery-card-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <div class="gallery-card-overlay">
                                        <p>Gallery moment</p>
                                        <h3>{{ $photo->title }}</h3>
                                        @if ($photo->description)
                                            <span>{{ $photo->description }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="gallery-card-copy">
                                    <p>Gallery moment</p>
                                    <h2>{{ $photo->title }}</h2>
                                    @if ($photo->description)
                                        <span>{{ $photo->description }}</span>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="gallery-empty reveal">
                        <div class="gallery-empty__visual" aria-hidden="true">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <p class="section-kicker">A growing collection</p>
                        <h2>Photo moments will appear here soon.</h2>
                        <p>
                            New images from workshops, training programs and community interactions
                            will be shared as they become available.
                        </p>
                        <a href="{{ route('programs') }}" class="btn btn-primary">
                            Explore upcoming programs <span aria-hidden="true">→</span>
                        </a>
                    </div>
                @endif
            </div>
        </section>
    </main>

    <x-layout.mind-training-cta
        eyebrow="Be a part of our next experience"
        title="Join upcoming programs and discover new opportunities for learning and personal growth."
        description="Explore mindfulness, wellness and life transformation experiences with Dr. Anubha Patel."
        button-text="Explore Upcoming Programs"
        :button-url="route('programs')"
    />

    <x-layout.footer />
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const stage = document.getElementById('gallery-hero-stage');
            const frames = Array.from(document.querySelectorAll('[data-gallery-frame]'));

            if (! stage || ! frames.length) {
                return;
            }

            const clearActive = () => {
                stage.classList.remove('is-focused');
                frames.forEach((frame) => frame.classList.remove('is-active'));
            };

            const activate = (frame) => {
                frames.forEach((item) => item.classList.toggle('is-active', item === frame));
                stage.classList.add('is-focused');
            };

            frames.forEach((frame) => {
                frame.addEventListener('mouseenter', () => activate(frame));
                frame.addEventListener('focus', () => activate(frame));
                frame.addEventListener('click', () => activate(frame));
            });

            stage.addEventListener('mouseleave', clearActive);
            stage.addEventListener('focusout', (event) => {
                if (! stage.contains(event.relatedTarget)) {
                    clearActive();
                }
            });
        });
    </script>
@endpush
