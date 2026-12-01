@extends('layouts.app')

@section('title', 'Mindfulness Training & Personal Development Programs | Dr. Anubha Patel')

@section('meta_description', 'Explore mindfulness, wellness and life transformation programs designed to develop self-awareness, emotional balance and practical life skills.')

@push('styles')
    @vite('resources/css/pages/programs.css')
@endpush

@section('content')
    <x-layout.navbar />

    <main>
        <section class="programs-hero">
            <x-home.leaf class="programs-botanical-leaf programs-botanical-leaf--hero" />
            <div class="section-container programs-hero-grid">
                <div class="programs-hero-copy reveal">
                    <p class="section-kicker">Programs for mindfulness, wellness and life transformation</p>
                    <h1>Understand Yourself. Unlock Your Potential. <span>Create Meaningful Change.</span></h1>
                    <p>
                        Our programs are developed to help individuals develop self-awareness, emotional balance, mental clarity and practical life skills.
                        Explore a learning experience that connects your inner growth with the different areas of your everyday life.
                    </p>
                    <div class="programs-hero-actions">
                        <a href="#available-programs" class="btn btn-primary">
                            Explore programs <span aria-hidden="true">↓</span>
                        </a>
                        <a href="{{ route('contact') }}" class="text-link">
                            Speak to Our Team <span aria-hidden="true">→</span>
                        </a>
                    </div>
                    <div class="programs-hero-note">
                        <span aria-hidden="true">✳</span>
                        Inner growth connected to everyday life.
                    </div>
                </div>

                <div class="programs-hero-visual reveal" role="img" aria-label="Program paths for mindfulness, wellness and life transformation">
                    <div class="programs-hero-sun"></div>
                    <div class="programs-hero-orbit programs-hero-orbit--outer"></div>
                    <div class="programs-hero-orbit programs-hero-orbit--inner"></div>

                    <div class="programs-hero-center">
                        <svg viewBox="0 0 80 80" fill="none" aria-hidden="true">
                            <path d="M40 17C33 8 19 13 20 24C10 27 9 40 17 46C13 57 23 68 34 64C37 73 45 73 40 63V17Z"/>
                            <path d="M40 17C47 8 61 13 60 24C70 27 71 40 63 46C67 57 57 68 46 64C43 73 35 73 40 63V17Z"/>
                            <path d="M40 20V62M25 30C32 30 35 35 35 41M55 30C48 30 45 35 45 41"/>
                        </svg>
                        <strong>Your path begins here</strong>
                        <span>Choose a place to begin</span>
                    </div>

                    <x-home.mind-skill-callout skill="focus" number="01" label="Mind" caption="Awareness" class="programs-hero-callout--focus mind-skill-callout--image-left" />
                    <x-home.mind-skill-callout skill="memory" number="02" label="Life" caption="Balance" class="programs-hero-callout--memory" />
                    <x-home.mind-skill-callout skill="learning" number="03" label="Growth" caption="Change" class="programs-hero-callout--learning mind-skill-callout--image-left" />
                    <p class="programs-hero-caption">Understand. Unlock. Transform.</p>
                </div>
            </div>
        </section>

        <section class="program-approach-section section-pad">
            <div class="section-container">
                <article class="program-approach-card reveal">
                    <div class="program-approach-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48" fill="none"><path d="M24 40V19"/><path d="M24 28C14 28 9 22 10 14c8 0 14 5 14 14Z"/><path d="M24 22c0-9 5-14 14-14 1 8-4 14-14 14Z"/></svg>
                    </div>
                    <div>
                        <p class="section-kicker">Learning experience</p>
                        <h2>Every program connects inner growth with the areas that shape your everyday life — mind, health, wealth, career, relationships and spiritual awareness.</h2>
                    </div>
                </article>
            </div>
        </section>

        <section class="program-offers-section section-pad" id="available-programs">
            <div class="section-container">
                <header class="section-heading reveal">
                    <p class="section-kicker">Available programs</p>
                    <h2>Choose a program that supports your journey.</h2>
                    <p>Explore mindfulness, wellness and life transformation programs designed for individuals, professionals, families and organisations.</p>
                </header>

                <div class="program-offers-grid">
                    @foreach ($programs as $program)
                        <x-program-card
                            :program="$program"
                            :index="str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)"
                        />
                    @endforeach

                    @if ($programs->isEmpty())
                        <article class="program-offer-card program-offer-card--coming program-offer-card--rich reveal">
                            <div class="program-offer-media">
                                <div class="program-offer-media__fallback" aria-hidden="true">
                                    <span class="program-offer-media__glow"></span>
                                    <span class="program-offer-media__ring"></span>
                                    <span class="program-offer-media__leaf"></span>
                                    <span class="program-offer-media__mark">◎</span>
                                </div>
                                <span class="program-offer-index">01</span>
                            </div>
                            <div class="program-offer-body">
                                <div class="program-offer-badges"><span>Coming soon</span></div>
                                <h3>Programs loading soon</h3>
                                <p>Mindfulness, wellness and life transformation programs will appear here shortly.</p>
                                <a href="{{ route('contact') }}" class="btn btn-primary program-card-cta">Speak to Our Team <span aria-hidden="true">→</span></a>
                            </div>
                        </article>
                    @endif
                </div>
            </div>
        </section>

        <x-layout.mind-training-cta
            eyebrow="Find the right program for yourself"
            title="Every individual’s journey is different."
            description="Connect with us to understand which program may be suitable for your personal or professional goals."
            button-text="Speak to Our Team"
            :button-url="route('contact')"
        />
    </main>

    <x-layout.footer />
@endsection
