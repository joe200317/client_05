@extends('layouts.app')

@section('title', 'Dr. Anubha Patel | Life Transformation Mentor')

@section('meta_description', 'Transform your life with Dr. Anubha Patel through mindfulness, holistic wellness, mindset training and conscious living.')

@push('styles')
    @vite(['resources/css/pages/home.css', 'resources/css/pages/programs.css'])
@endpush

@section('content')
    <x-layout.navbar />

    <main>
        <x-home.hero />

        <section class="home-pillars" aria-label="Life transformation areas">
            <div class="section-container pillars-grid">
                <article class="pillar-item">
                    <span class="pillar-icon" aria-hidden="true">
                        <svg viewBox="0 0 32 32" fill="none"><circle cx="16" cy="16" r="11"/><circle cx="16" cy="16" r="5"/><path d="M16 2v3m0 22v3M2 16h3m22 0h3"/></svg>
                    </span>
                    <span>Mind &amp; emotions</span>
                </article>
                <article class="pillar-item">
                    <span class="pillar-icon" aria-hidden="true">
                        <svg viewBox="0 0 32 32" fill="none"><path d="M16 6c-3-3-8-1-8 4-4 1-5 6-2 9-2 4 1 8 5 7 1 3 4 4 5 2V6Zm0 0c3-3 8-1 8 4 4 1 5 6 2 9 2 4-1 8-5 7-1 3-4 4-5 2V6Z"/><path d="M16 8v17m-6-12c3 0 4 2 4 4m8-4c-3 0-4 2-4 4"/></svg>
                    </span>
                    <span>Holistic wellness</span>
                </article>
                <article class="pillar-item">
                    <span class="pillar-icon" aria-hidden="true">
                        <svg viewBox="0 0 32 32" fill="none"><path d="M6 25V15m7 10V9m7 16v-7m7 7V5"/><path d="m5 11 8-5 7 5 8-8"/></svg>
                    </span>
                    <span>Career &amp; growth</span>
                </article>
                <article class="pillar-item">
                    <span class="pillar-icon" aria-hidden="true">
                        <svg viewBox="0 0 32 32" fill="none"><path d="M16 27C8 23 6 17 10 11c3 2 5 6 6 12 1-6 3-10 6-12 4 6 2 12-6 16Z"/><path d="M16 26V5"/></svg>
                    </span>
                    <span>Relationships</span>
                </article>
            </div>
        </section>

        <section class="mind-intro section-pad" id="new-way-of-living">
            <div class="section-container intro-grid">
                <div class="mind-visual reveal" role="img" aria-label="Illustration representing conscious living and inner awareness">
                    <div class="mind-visual-orbit orbit-outer"></div>
                    <div class="mind-visual-orbit orbit-inner"></div>
                    <div class="mind-visual-center">
                        <svg viewBox="0 0 64 64" fill="none" aria-hidden="true">
                            <path d="M32 13c-5-7-16-3-16 5-8 1-11 12-5 17-3 8 4 16 12 14 2 6 8 7 9 2V13Z"/>
                            <path d="M32 13c5-7 16-3 16 5 8 1 11 12 5 17 3 8-4 16-12 14-2 6-8 7-9 2V13Z"/>
                            <path d="M22 22c5 0 7 4 7 8m-15 3c5-2 10 0 11 5m17-16c-5 0-7 4-7 8m15 3c-5-2-10 0-11 5M32 19v31"/>
                        </svg>
                        <span>Conscious living</span>
                    </div>
                    <x-home.mind-skill-callout skill="focus" number="01" label="Awareness" caption="Know yourself" class="mind-visual-callout--focus mind-skill-callout--image-left" />
                    <x-home.mind-skill-callout skill="memory" number="02" label="Balance" caption="Find clarity" class="mind-visual-callout--memory" />
                    <x-home.mind-skill-callout skill="growth" number="03" label="Purpose" caption="Live with meaning" class="mind-visual-callout--growth" />
                    <p class="mind-visual-caption">Understand yourself. Create change.</p>
                </div>

                <div class="intro-copy reveal">
                    <p class="section-kicker">Welcome</p>
                    <h2>Welcome to a New Way of Living</h2>
                    <p>Life is not only about achieving success. It is also about understanding yourself, discovering your purpose and experiencing happiness in everything you do.</p>
                    <p>Dr. Anubha Patel brings mindfulness, holistic wellness, mindset training and traditional wisdom together to help individuals understand their inner world and make conscious choices.</p>
                    <ul class="intro-points">
                        <li><span aria-hidden="true">✓</span> Guidance for personal challenges and inner peace</li>
                        <li><span aria-hidden="true">✓</span> Support for professional growth and clarity</li>
                        <li><span aria-hidden="true">✓</span> A journey that begins with understanding yourself</li>
                    </ul>
                    <a href="{{ route('about') }}" class="text-link">Know more about Dr. Anubha Patel <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>

        <section class="skills-section section-pad">
            <div class="section-container">
                <header class="section-heading reveal">
                    <p class="section-kicker">Life areas</p>
                    <h2>Transform Every Area of Your Life</h2>
                    <p>Explore a meaningful approach to the areas that shape your everyday experience.</p>
                </header>

                <div class="skills-grid">
                    <article class="skill-card reveal">
                        <span class="skill-number">01</span>
                        <span class="skill-card-icon" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none"><circle cx="24" cy="24" r="15"/><circle cx="24" cy="24" r="7"/><path d="M24 4v5m0 30v5M4 24h5m30 0h5"/></svg>
                        </span>
                        <h3>Mind and Emotional Wellness</h3>
                        <p>Understand your thoughts, manage emotional shifts and develop greater mental clarity.</p>
                    </article>
                    <article class="skill-card reveal">
                        <span class="skill-number">02</span>
                        <span class="skill-card-icon" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none"><path d="M24 41V19"/><path d="M24 28C14 28 9 22 10 14c8 0 14 5 14 14Z"/><path d="M24 22c0-9 5-14 14-14 1 8-4 14-14 14Z"/></svg>
                        </span>
                        <h3>Health and Holistic Wellness</h3>
                        <p>Develop healthy daily practices that support your physical, mental and emotional well-being.</p>
                    </article>
                    <article class="skill-card reveal">
                        <span class="skill-number">03</span>
                        <span class="skill-card-icon" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none"><path d="M9 38V24m10 14V14m10 24V20m10 18V8"/><path d="m7 19 12-9 10 6L41 6"/></svg>
                        </span>
                        <h3>Wealth Consciousness</h3>
                        <p>Understand your relationship with money and develop a responsible approach towards financial growth.</p>
                    </article>
                    <article class="skill-card reveal">
                        <span class="skill-number">04</span>
                        <span class="skill-card-icon" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none"><path d="M6 11c8-3 14-1 18 4 4-5 10-7 18-4v27c-8-3-14-1-18 4-4-5-10-7-18-4V11Z"/><path d="M24 15v27"/></svg>
                        </span>
                        <h3>Career and Professional Growth</h3>
                        <p>Discover your strengths, improve your decision-making abilities and create meaningful professional opportunities.</p>
                    </article>
                    <article class="skill-card reveal">
                        <span class="skill-number">05</span>
                        <span class="skill-card-icon" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none"><path d="M24 40S8 31 8 19a9 9 0 0 1 16-6 9 9 0 0 1 16 6c0 12-16 21-16 21Z"/><path d="M16 24h5l3-6 4 12 3-6h3"/></svg>
                        </span>
                        <h3>Relationship Wellness</h3>
                        <p>Build stronger relationships through understanding, trust, compassion and effective communication.</p>
                    </article>
                    <article class="skill-card reveal">
                        <span class="skill-number">06</span>
                        <span class="skill-card-icon" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none"><path d="M24 40c-8-4-13-10-13-18 0-5 3-9 8-11 0 7 2 11 5 14 3-3 5-7 5-14 5 2 8 6 8 11 0 8-5 14-13 18Z"/><path d="M24 25v15"/></svg>
                        </span>
                        <h3>Spiritual Awareness</h3>
                        <p>Explore your inner world and develop a deeper understanding of your purpose and life experiences.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="coach-section section-pad">
            <x-home.leaf class="botanical-leaf--coach reveal" />
            <div class="section-container coach-grid">
                <div class="coach-visual reveal" role="img" aria-label="Illustration representing personal guidance with Dr. Anubha Patel">
                    <div class="coach-visual-orbit orbit-large"></div>
                    <div class="coach-visual-orbit orbit-small"></div>
                    <div class="coach-session-card">
                        <div class="coach-card-top">
                            <span class="coach-status-dot"></span>
                            <span>Personal guidance</span>
                            <span class="coach-card-index">01 / 01</span>
                        </div>
                        <div class="coach-people-icon" aria-hidden="true">
                            <svg viewBox="0 0 80 80" fill="none">
                                <circle cx="40" cy="27" r="13"/>
                                <path d="M17 68c1-13 9-21 23-21s22 8 23 21"/>
                                <path d="M15 20a8 8 0 1 0 0 16m50-16a8 8 0 1 1 0 16M5 57c1-7 5-11 12-12m46 0c7 1 11 5 12 12"/>
                            </svg>
                        </div>
                        <p class="coach-card-label">Conscious living</p>
                        <h3>Your guide towards<br>life transformation.</h3>
                        <div class="coach-card-tags"><span>Mindfulness</span><span>Wellness</span><span>Growth</span></div>
                    </div>
                    <div class="coach-floating-note"><span class="coach-note-check">✓</span><span><strong>Inner potential</strong><small>Answers already within you</small></span></div>
                </div>

                <div class="coach-copy reveal">
                    <p class="section-kicker">Meet Dr. Anubha Patel</p>
                    <h2>Your Guide Towards Conscious Living and Life Transformation</h2>
                    <p>Dr. Anubha Patel is an author, holistic life wellness consultant, mindfulness trainer and life transformation mentor who believes that many of the answers we search for are already hidden within us.</p>
                    <p>Through her consultations, training programs and personal guidance, she aims to help individuals understand themselves, recognise their potential and create important changes in their lives.</p>
                    <a href="{{ route('about') }}" class="text-link">Know More About Dr. Anubha Patel <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>

        <section class="audience-section section-pad">
            <div class="section-container audience-layout">
                <header class="audience-heading reveal">
                    <p class="section-kicker">The book</p>
                    <h2>Discover The Secret Code of Life Transformation</h2>
                    <p>Redefine Your Success through 20 powerful chapters on karma, destiny, emotional balance, habit patterns, health, wealth, career, relationships and self-realisation.</p>
                    <a href="{{ route('blogs') }}" class="btn btn-outline-green">Explore the Book <span aria-hidden="true">↗</span></a>
                </header>

                <div class="audience-list">
                    <article class="audience-card reveal">
                        <span class="audience-card-number">01</span>
                        <div><h3>Practical life codes</h3><p>Discover practical life transformation codes that encourage you to turn knowledge into everyday action.</p></div>
                        <span class="audience-arrow" aria-hidden="true">↗</span>
                    </article>
                    <article class="audience-card reveal">
                        <span class="audience-card-number">02</span>
                        <div><h3>Inner and outer growth</h3><p>Explore emotional balance, habit patterns and a meaningful approach to health, wealth and relationships.</p></div>
                        <span class="audience-arrow" aria-hidden="true">↗</span>
                    </article>
                    <article class="audience-card reveal">
                        <span class="audience-card-number">03</span>
                        <div><h3>Redefine success</h3><p>Understand what success truly means for you and create a life that reflects that understanding.</p></div>
                        <span class="audience-arrow" aria-hidden="true">↗</span>
                    </article>
                </div>
            </div>
        </section>

        <section class="services-section section-pad">
            <x-home.leaf class="botanical-leaf--services reveal" />
            <div class="section-container">
                <header class="section-heading reveal">
                    <p class="section-kicker">Explore our programs</p>
                    <h2>Find the learning path that fits your journey</h2>
                    <p>Programs designed to develop self-awareness, emotional balance, mental clarity and practical life skills.</p>
                </header>

                <div class="program-offers-grid home-programs-grid">
                    @foreach ($programs as $program)
                        <x-program-card
                            :program="$program"
                            :index="str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)"
                        />
                    @endforeach

                    @if ($programs->count() < 6)
                        <article class="program-offer-card program-offer-card--coming program-offer-card--rich reveal">
                            <div class="program-offer-media">
                                <div class="program-offer-media__fallback" aria-hidden="true"><span>✦</span></div>
                                <span class="program-offer-index">{{ str_pad((string) ($programs->count() + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="program-offer-body">
                                <div class="program-offer-badges"><span>Programs</span></div>
                                <h3>Explore all programs</h3>
                                <p>Discover mindfulness, wellness and life transformation programs for every stage of your journey.</p>
                                <a href="{{ route('programs') }}" class="btn btn-primary program-card-cta">View all programs <span aria-hidden="true">→</span></a>
                            </div>
                        </article>
                    @endif
                </div>
                <div class="services-action reveal"><a href="{{ route('programs') }}" class="btn btn-outline-green">View all programs <span aria-hidden="true">→</span></a></div>
            </div>
        </section>

        <section class="insights-section section-pad">
            <x-home.leaf class="botanical-leaf--insights reveal" />
            <div class="section-container">
                <div class="insights-heading reveal">
                    <div>
                        <p class="section-kicker">The Conscious Living Journal</p>
                        <h2>Discover. Understand. Learn. Transform.</h2>
                        <p>Explore practical wisdom and meaningful insights on mindfulness, emotional wellness and conscious living.</p>
                    </div>
                    <a href="{{ route('blogs') }}" class="text-link">Visit the journal <span aria-hidden="true">→</span></a>
                </div>

                <div class="insights-grid">
                    <article class="insight-card reveal">
                        <div class="insight-art insight-art-focus" aria-hidden="true">
                            <svg viewBox="0 0 64 64" fill="none"><circle cx="32" cy="32" r="21"/><circle cx="32" cy="32" r="11"/><circle cx="32" cy="32" r="3"/><path d="M32 4v7m0 42v7M4 32h7m42 0h7"/></svg>
                            <span>MIND</span>
                        </div>
                        <div class="insight-copy"><p class="insight-category">Mindfulness</p><h3>How to Discover the Answers Hidden Within You</h3><p>Begin with awareness and learn to recognise the wisdom already present in your inner world.</p><a href="{{ route('blogs') }}" aria-label="Read mindfulness insights">Read insight <span aria-hidden="true">→</span></a></div>
                    </article>
                    <article class="insight-card reveal">
                        <div class="insight-art insight-art-memory" aria-hidden="true">
                            <svg viewBox="0 0 64 64" fill="none"><path d="M32 10c-5-5-14-2-14 5-7 1-9 10-4 15-3 7 3 14 10 12 2 5 7 6 8 2V10Zm0 0c5-5 14-2 14 5 7 1 9 10 4 15 3 7-3 14-10 12-2 5-7 6-8 2V10Z"/><path d="M32 14v27m-9-19c4 0 6 3 6 6m12-6c-4 0-6 3-6 6"/></svg>
                            <span>HEART</span>
                        </div>
                        <div class="insight-copy"><p class="insight-category">Emotional Wellness</p><h3>Understanding the Root Cause of Emotional Suffering</h3><p>Explore how thought patterns and emotional shifts shape your everyday responses.</p><a href="{{ route('blogs') }}" aria-label="Read emotional wellness insights">Read insight <span aria-hidden="true">→</span></a></div>
                    </article>
                    <article class="insight-card reveal">
                        <div class="insight-art insight-art-learning" aria-hidden="true">
                            <svg viewBox="0 0 64 64" fill="none"><path d="M10 15c9-3 16-1 22 4 6-5 13-7 22-4v34c-9-3-16-1-22 4-6-5-13-7-22-4V15Z"/><path d="M32 19v34m-14-27c4-1 7 0 10 1m18-1c-4-1-7 0-10 1m-18 7c4-1 7 0 10 1m18-1c-4-1-7 0-10 1"/></svg>
                            <span>GROWTH</span>
                        </div>
                        <div class="insight-copy"><p class="insight-category">Life Transformation</p><h3>How Self-Realisation Can Redefine Your Success</h3><p>Discover practical lessons inspired by The Secret Code of Life Transformation.</p><a href="{{ route('blogs') }}" aria-label="Read life transformation insights">Read insight <span aria-hidden="true">→</span></a></div>
                    </article>
                </div>
            </div>
        </section>

        <section class="stories-section section-pad">
            <x-home.leaf class="botanical-leaf--stories reveal" />
            <div class="section-container stories-layout">
                <div class="stories-heading reveal">
                    <p class="section-kicker">Real experiences</p>
                    <h2>Meaningful Transformations</h2>
                    <p>Every individual has a different journey. Discover experiences shared by people who have participated in consultations, mindfulness sessions and life transformation programs.</p>
                    <a href="{{ route('testimonials') }}" class="text-link">Visit testimonials <span aria-hidden="true">→</span></a>
                </div>
                <div class="stories-note reveal">
                    @php $featuredStory = ($homeTestimonials ?? collect())->first(); @endphp
                    @if ($featuredStory)
                        @if ($featuredStory->photo_url)
                            <img
                                class="stories-note-avatar"
                                src="{{ $featuredStory->photo_url }}"
                                alt="{{ $featuredStory->learner_name }}"
                                width="56"
                                height="56"
                                loading="lazy"
                            >
                        @else
                            <svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><path d="M8 12h14v14H12c0 5 3 8 8 9v5C10 38 6 32 6 23V14c0-1 1-2 2-2Zm22 0h12v14h-9c0 5 3 8 8 9v5c-10-2-14-8-14-17v-9c0-1 1-2 3-2Z"/></svg>
                        @endif
                        <p>{{ \Illuminate\Support\Str::limit($featuredStory->quote, 120) }}</p>
                        <span>{{ $featuredStory->learner_name }}@if($featuredStory->program_or_role) · {{ $featuredStory->program_or_role }}@endif</span>
                    @else
                        <svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><path d="M8 12h14v14H12c0 5 3 8 8 9v5C10 38 6 32 6 23V14c0-1 1-2 2-2Zm22 0h12v14h-9c0 5 3 8 8 9v5c-10-2-14-8-14-17v-9c0-1 1-2 3-2Z"/></svg>
                        <p>Genuine participant reflections will appear here with consent.</p>
                        <span>We share real voices — never invented stories.</span>
                    @endif
                </div>
            </div>
        </section>

        <x-layout.mind-training-cta
            eyebrow="Your transformation begins with you"
            title="Take your first step towards greater awareness, confidence and conscious living."
            description="You do not need to have all the answers before beginning your journey. Sometimes, understanding the right question can open the door to a completely new direction in life."
            button-text="Book Your Personal Session"
            :button-url="route('contact')"
        />
    </main>

    <x-layout.footer />
@endsection
