@extends('layouts.app')

@section('title', 'About Dr. Anubha Patel | Holistic Life Wellness Consultant')

@section('meta_description', 'Meet Dr. Anubha Patel — author, holistic life wellness consultant, mindfulness trainer and life transformation mentor.')

@push('styles')
    @vite('resources/css/pages/about.css')
@endpush

@section('content')
    <x-layout.navbar />

    <main>
        <section class="about-hero">
            <div class="about-hero-decoration about-hero-decoration--one"></div>
            <div class="about-hero-decoration about-hero-decoration--two"></div>

            <div class="section-container about-hero-grid">
                <div class="about-hero-copy reveal">
                    <p class="section-kicker">About Dr. Anubha Patel</p>
                    <h1>Author | Holistic Life Wellness Consultant | <span>Mindfulness Trainer | Life Transformation Mentor</span></h1>
                    <p>
                        Discovering the connection between the inner and outer world —
                        and helping individuals recognise the power that already exists within them.
                    </p>
                    <div class="about-hero-actions">
                        <a href="{{ route('programs') }}" class="btn btn-primary">
                            Explore our programs <span aria-hidden="true">↗</span>
                        </a>
                        <a href="#personal-philosophy" class="text-link">
                            Read my philosophy <span aria-hidden="true">↓</span>
                        </a>
                    </div>
                    <div class="about-hero-note">
                        <span aria-hidden="true">✳</span>
                        <p>Transform Your Life. Redefine Your Success.</p>
                    </div>
                </div>

                <div class="about-hero-visual reveal" role="img" aria-label="Decorative illustration representing conscious living and inner growth">
                    <div class="about-hero-sun"></div>
                    <div class="about-hero-orbit about-hero-orbit--outer"></div>
                    <div class="about-hero-orbit about-hero-orbit--inner"></div>

                    <div class="about-hero-plant about-hero-plant--left">
                        <svg viewBox="0 0 130 230" fill="none" aria-hidden="true">
                            <path d="M65 220C64 160 66 105 65 18" stroke="currentColor" stroke-width="2"/>
                            <path d="M65 170C34 158 19 137 22 111C49 116 65 137 65 170Z" fill="#8DAE72" stroke="currentColor" stroke-width="1.5"/>
                            <path d="M65 135C91 121 103 99 98 77C75 83 64 103 65 135Z" fill="#A6BD83" stroke="currentColor" stroke-width="1.5"/>
                            <path d="M65 101C39 88 31 67 39 47C60 56 68 76 65 101Z" fill="#73975D" stroke="currentColor" stroke-width="1.5"/>
                            <path d="M65 67C82 55 87 38 79 22C64 31 59 48 65 67Z" fill="#B8C995" stroke="currentColor" stroke-width="1.5"/>
                        </svg>
                    </div>

                    <div class="about-hero-center">
                        <span class="about-center-symbol" aria-hidden="true">
                            <svg viewBox="0 0 80 80" fill="none">
                                <path d="M40 17C33 8 19 13 20 24C10 27 9 40 17 46C13 57 23 68 34 64C37 73 45 73 40 63V17Z"/>
                                <path d="M40 17C47 8 61 13 60 24C70 27 71 40 63 46C67 57 57 68 46 64C43 73 35 73 40 63V17Z"/>
                                <path d="M40 20V62M25 30C32 30 35 35 35 41M55 30C48 30 45 35 45 41"/>
                            </svg>
                        </span>
                        <span class="about-center-title">Dr. Anubha Patel</span>
                        <span class="about-center-subtitle">Conscious living</span>
                    </div>

                    <x-home.mind-skill-callout skill="focus" number="01" label="Awareness" caption="Inner world" class="about-floating-card--top mind-skill-callout--image-left" />
                    <x-home.mind-skill-callout skill="growth" number="02" label="Growth" caption="Outer change" class="about-floating-card--bottom" />

                    <p class="about-visual-caption">Inner power. Outer transformation.</p>
                </div>
            </div>
        </section>

        <section class="about-purpose section-pad">
            <x-home.leaf class="about-botanical-leaf about-botanical-leaf--purpose reveal" />

            <div class="section-container about-purpose-grid">
                <div class="about-purpose-label reveal">
                    <p class="section-kicker">Her journey</p>
                    <span class="about-big-number">01</span>
                    <span class="about-number-caption">Inner &amp; outer world</span>
                </div>

                <div class="about-purpose-copy reveal">
                    <h2>Discovering the Connection Between the Inner and Outer World</h2>
                    <p>
                        Dr. Anubha Patel believes that every individual carries unique abilities, experiences and possibilities within themselves.
                        However, many people spend their lives searching for answers outside without understanding the power that exists within them.
                    </p>
                    <p>
                        Her journey brings together professional experience, personal learning, mindfulness, holistic wellness and an interest in traditional wisdom.
                        Through years of observation and learning, she has developed an approach that encourages individuals to understand their thoughts, emotions, beliefs and actions before attempting to change their external circumstances.
                    </p>
                    <div class="about-purpose-quote">
                        <span aria-hidden="true">“</span>
                        <p>Many of the answers we search for are already hidden within us.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="about-philosophy section-pad" id="personal-philosophy">
            <x-home.leaf class="about-botanical-leaf about-botanical-leaf--philosophy reveal" />

            <div class="section-container">
                <header class="section-heading reveal">
                    <p class="section-kicker">My Personal Philosophy</p>
                    <h2>Life is a continuous journey of learning and self-discovery.</h2>
                    <p>
                        Every experience teaches us something about ourselves, whether it brings happiness, success, disappointment or pain.
                    </p>
                </header>

                <div class="philosophy-grid">
                    <article class="philosophy-card reveal">
                        <span class="philosophy-number">01</span>
                        <span class="philosophy-icon philosophy-icon--focus" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none">
                                <circle cx="24" cy="24" r="16"/>
                                <circle cx="24" cy="24" r="7"/>
                                <path d="M24 3v6m0 30v6M3 24h6m30 0h6"/>
                            </svg>
                        </span>
                        <h3>Recognise your potential</h3>
                        <p>
                            My purpose is to help individuals recognise their inner potential and understand how their thoughts, emotions and decisions influence different areas of their lives.
                        </p>
                    </article>

                    <article class="philosophy-card reveal">
                        <span class="philosophy-number">02</span>
                        <span class="philosophy-icon philosophy-icon--practice" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none">
                                <path d="M24 7C17 1 7 7 10 16C3 21 8 33 17 32C18 41 29 44 32 35C42 36 46 24 38 18C42 9 31 3 24 7Z"/>
                                <path d="M24 9v27m-9-17c4 0 7 3 7 7m11-7c-4 0-7 3-7 7"/>
                            </svg>
                        </span>
                        <h3>Success is personal</h3>
                        <p>
                            I do not believe that success has the same meaning for everyone. For some, it means financial growth. For others, good health, peaceful relationships or the freedom to live according to their values.
                        </p>
                    </article>

                    <article class="philosophy-card reveal">
                        <span class="philosophy-number">03</span>
                        <span class="philosophy-icon philosophy-icon--growth" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none">
                                <path d="M24 41V20"/>
                                <path d="M24 29C11 29 7 20 9 10C19 10 25 17 24 29Z"/>
                                <path d="M24 22C24 11 31 5 41 6C42 17 35 24 24 22Z"/>
                            </svg>
                        </span>
                        <h3>Create a life that fits</h3>
                        <p>
                            I want to help you discover what success truly means to you and support you in creating a life that reflects that understanding.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <section class="about-beliefs section-pad">
            <div class="section-container about-beliefs-grid">
                <div class="about-beliefs-visual reveal">
                    <div class="beliefs-visual-ring beliefs-visual-ring--one"></div>
                    <div class="beliefs-visual-ring beliefs-visual-ring--two"></div>
                    <div class="beliefs-visual-leaf">
                        <svg viewBox="0 0 180 220" fill="none" aria-hidden="true">
                            <path d="M88 202C83 143 88 78 91 17" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                            <path d="M88 159C46 158 22 130 28 91C66 95 88 119 88 159Z" fill="#86A96B" stroke="currentColor" stroke-width="1.8"/>
                            <path d="M89 126C127 116 148 89 139 53C105 61 87 88 89 126Z" fill="#B0C58D" stroke="currentColor" stroke-width="1.8"/>
                            <path d="M90 85C58 74 48 49 61 23C87 37 96 58 90 85Z" fill="#6F965D" stroke="currentColor" stroke-width="1.8"/>
                        </svg>
                    </div>
                    <div class="beliefs-stamp">
                        <span>VISION</span>
                        <strong>&amp; mission</strong>
                        <span>PURPOSEFUL LIVING</span>
                    </div>
                </div>

                <div class="about-beliefs-copy reveal">
                    <p class="section-kicker">Vision &amp; Mission</p>
                    <h2>Creating a society rooted in self-awareness and purpose.</h2>
                    <div class="belief-list">
                        <div>
                            <span>01</span>
                            <p><strong>Our Vision</strong><small>To create a society where individuals live with greater self-awareness, emotional balance, compassion and a meaningful understanding of their purpose.</small></p>
                        </div>
                        <div>
                            <span>02</span>
                            <p><strong>Our Mission</strong><small>To make mindfulness, conscious living and holistic life wellness accessible through practical training, personal consultations, educational programs and community initiatives.</small></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="about-audience section-pad">
            <x-home.leaf class="about-botanical-leaf about-botanical-leaf--audience reveal" />

            <div class="section-container">
                <div class="about-audience-heading reveal">
                    <div>
                        <p class="section-kicker">Our Core Values</p>
                        <h2>Principles that guide every conversation and program.</h2>
                    </div>
                    <p>
                        Values that support self-awareness, compassion and responsible living.
                    </p>
                </div>

                <div class="about-audience-grid">
                    @foreach ([
                        ['01 / AWARE', 'Self-awareness', 'Understand your thoughts, emotions and choices with greater clarity.'],
                        ['02 / CARE', 'Compassion', 'Meet yourself and others with kindness and understanding.'],
                        ['03 / THANKS', 'Gratitude', 'Recognise what supports your growth and everyday well-being.'],
                        ['04 / TRUTH', 'Integrity', 'Align your actions with your values and intentions.'],
                        ['05 / LEARN', 'Continuous learning', 'Stay open to growth through every life experience.'],
                        ['06 / LIVE', 'Responsible living', 'Make conscious choices that support yourself and society.'],
                        ['07 / LIFT', 'Social empowerment', 'Share learning that uplifts communities and relationships.'],
                    ] as [$index, $title, $copy])
                        <article class="about-audience-card reveal">
                            <span class="audience-card-index">{{ $index }}</span>
                            <h3>{{ $title }}</h3>
                            <p>{{ $copy }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="about-purpose section-pad">
            <div class="section-container about-purpose-grid">
                <div class="about-purpose-label reveal">
                    <p class="section-kicker">BLEISS</p>
                    <span class="about-big-number">02</span>
                    <span class="about-number-caption">Philosophy</span>
                </div>
                <div class="about-purpose-copy reveal">
                    <h2>The BLEISS Philosophy</h2>
                    <p>
                        BLEISS represents an approach towards understanding yourself, improving your quality of life and becoming a positive influence on the people around you.
                    </p>
                    <p>
                        It begins with recognising your own needs, developing your inner power and sharing your learning with others.
                    </p>
                    <div class="about-purpose-quote">
                        <span aria-hidden="true">“</span>
                        <p>Bless yourself first and allow your growth to become a blessing for others.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="about-beliefs section-pad">
            <div class="section-container about-beliefs-grid">
                <div class="about-beliefs-copy reveal" style="order:0;">
                    <p class="section-kicker">Author</p>
                    <h2>The Secret Code of Life Transformation</h2>
                    <p>
                        Through her book, <em>The Secret Code of Life Transformation: Redefine Your Success</em>, Dr. Anubha Patel shares practical wisdom that encourages individuals to explore their inner world and improve different areas of their lives.
                    </p>
                    <p>
                        The book brings together 20 meaningful life lessons that support self-discovery, emotional awareness, personal growth and conscious decision-making.
                    </p>
                    <a href="{{ route('blogs') }}" class="text-link">Explore related insights <span aria-hidden="true">→</span></a>
                </div>
                <div class="about-beliefs-visual reveal">
                    <div class="beliefs-visual-ring beliefs-visual-ring--one"></div>
                    <div class="beliefs-visual-ring beliefs-visual-ring--two"></div>
                    <div class="beliefs-stamp">
                        <span>REDEFINE</span>
                        <strong>your success</strong>
                        <span>20 LIFE LESSONS</span>
                    </div>
                </div>
            </div>
        </section>

        <x-layout.mind-training-cta
            eyebrow="A message from Dr. Anubha Patel"
            title="You are not required to become someone else to experience a better life."
            description="Your journey begins when you understand who you are, recognise what needs to change and give yourself the opportunity to grow."
            button-text="Book a Session"
            :button-url="route('contact')"
        />
    </main>

    <x-layout.footer />
@endsection
