@extends('layouts.app')

@section('title', 'Holistic Wellness Consultation | Contact Dr. Anubha Patel')

@section('meta_description', 'Connect with Dr. Anubha Patel for personal consultations, mindfulness programs, wellness workshops and professional collaborations.')

@push('styles')
    @vite('resources/css/pages/contact.css')
@endpush

@section('content')
    <x-layout.navbar />

    <main>
        <section class="contact-hero">
            <x-home.leaf class="contact-botanical-leaf contact-botanical-leaf--hero" />
            <div class="contact-hero-ring contact-hero-ring--one" aria-hidden="true"></div>
            <div class="contact-hero-ring contact-hero-ring--two" aria-hidden="true"></div>

            <div class="section-container contact-hero-grid">
                <div class="contact-hero-copy reveal">
                    <p class="section-kicker">Contact Us</p>
                    <h1>Your Journey Towards Transformation <span>Begins Here</span></h1>
                    <p>
                        Whether you are seeking personal guidance, exploring mindfulness programs or planning a wellness workshop for your organisation, we would be happy to connect with you.
                    </p>
                    <div class="contact-hero-actions">
                        <a href="#contact-form" class="btn btn-primary">Send Us Your Enquiry <span aria-hidden="true">↓</span></a>
                        <a href="{{ route('programs') }}" class="text-link">Explore programs <span aria-hidden="true">→</span></a>
                    </div>
                </div>

                <div class="contact-hero-visual reveal" aria-label="Dr. Anubha Patel contact illustration">
                    <div class="contact-orbit contact-orbit--outer" aria-hidden="true"></div>
                    <div class="contact-orbit contact-orbit--inner" aria-hidden="true"></div>
                    <span class="contact-satellite contact-satellite--one" aria-hidden="true"></span>
                    <span class="contact-satellite contact-satellite--two" aria-hidden="true"></span>

                    <div class="contact-lotus-card">
                        <span class="contact-lotus-icon">
                            <img src="{{ asset('images/mind-training-lotus-mark.png') }}" alt="">
                        </span>
                        <strong>Dr. Anubha Patel</strong>
                        <small>We look forward to connecting with you</small>
                        <div class="contact-lotus-lines" aria-hidden="true">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="contact-main section-pad">
            <div class="section-container contact-main-grid">
                <aside class="contact-details reveal">
                    <p class="section-kicker">Connect With Us For</p>
                    <h2>How we can support your journey</h2>
                    <p>
                        Share your requirements with us and discover how Dr. Anubha Patel’s consultations and training programs may support your journey.
                    </p>

                    <div class="contact-detail-list">
                        @foreach ([
                            'Personal consultations',
                            'Mindfulness and meditation programs',
                            'Mind and memory training',
                            'Holistic wellness sessions',
                            'Occult and spiritual guidance',
                            'Corporate training programs',
                            'Educational workshops',
                            'Speaking engagements',
                            'Book enquiries',
                            'Professional collaborations',
                        ] as $item)
                            <div class="contact-detail">
                                <span class="contact-detail-icon" aria-hidden="true">
                                    <svg viewBox="0 0 48 48" fill="none">
                                        <path d="M24 40c-8-4-13-10-13-18 0-5 3-9 8-11 0 7 2 11 5 14 3-3 5-7 5-14 5 2 8 6 8 11 0 8-5 14-13 18Z"/>
                                        <path d="M24 25v15"/>
                                    </svg>
                                </span>
                                <span><small>Enquiry area</small><strong>{{ $item }}</strong></span>
                            </div>
                        @endforeach
                    </div>
                </aside>

                @php
                    $interestOptions = [
                        'Personal consultations',
                        'Mindfulness and meditation programs',
                        'Mind and memory training',
                        'Holistic wellness sessions',
                        'Occult and spiritual guidance',
                        'Corporate training programs',
                        'Educational workshops',
                        'Speaking engagements',
                        'Book enquiries',
                        'Professional collaborations',
                    ];
                    $modeOptions = [
                        'Online consultation',
                        'In-person consultation',
                        'Either / flexible',
                    ];
                @endphp

                <form class="contact-form reveal" id="contact-form" action="{{ route('contact.store') }}" method="post">
                    @csrf
                    <div class="contact-form-heading">
                        <p class="section-kicker">Send Us Your Enquiry</p>
                        <h2>Share your requirements with us</h2>
                    </div>

                    @if (session('status'))
                        <div class="contact-form-status" role="status">{{ session('status') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="contact-form-error" role="alert">{{ $errors->first() }}</div>
                    @endif

                    <div class="contact-form-grid">
                        <label>
                            <span>Full Name</span>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="Your full name" required>
                        </label>
                        <label>
                            <span>Email Address</span>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required>
                        </label>
                        <label>
                            <span>Mobile Number</span>
                            <input type="tel" name="phone" value="{{ old('phone') }}" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" placeholder="10-digit mobile number" required>
                        </label>
                        <label>
                            <span>City</span>
                            <input type="text" name="city" value="{{ old('city') }}" placeholder="Your city" required>
                        </label>
                        <label>
                            <span>Select Your Area of Interest</span>
                            <select class="contact-native-select" name="interest" required aria-hidden="true" tabindex="-1">
                                <option value="">Choose an area</option>
                                @foreach ($interestOptions as $interest)
                                    <option value="{{ $interest }}" @selected(old('interest') === $interest)>{{ $interest }}</option>
                                @endforeach
                            </select>
                            <button class="contact-dropdown" type="button" aria-haspopup="listbox" aria-expanded="false">
                                <span class="contact-dropdown-value">{{ old('interest') ?: 'Choose an area' }}</span>
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="m7 10 5 5 5-5"/>
                                </svg>
                            </button>
                            <div class="contact-dropdown-menu" role="listbox" aria-label="Select Your Area of Interest">
                                <button type="button" role="option" data-value="">Choose an area</button>
                                @foreach ($interestOptions as $interest)
                                    <button type="button" role="option" data-value="{{ $interest }}">{{ $interest }}</button>
                                @endforeach
                            </div>
                        </label>
                        <label>
                            <span>Preferred Mode of Consultation</span>
                            <select class="contact-native-select" name="preferred_mode" required aria-hidden="true" tabindex="-1">
                                <option value="">Choose a mode</option>
                                @foreach ($modeOptions as $mode)
                                    <option value="{{ $mode }}" @selected(old('preferred_mode') === $mode)>{{ $mode }}</option>
                                @endforeach
                            </select>
                            <button class="contact-dropdown" type="button" aria-haspopup="listbox" aria-expanded="false">
                                <span class="contact-dropdown-value">{{ old('preferred_mode') ?: 'Choose a mode' }}</span>
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="m7 10 5 5 5-5"/>
                                </svg>
                            </button>
                            <div class="contact-dropdown-menu" role="listbox" aria-label="Preferred Mode of Consultation">
                                <button type="button" role="option" data-value="">Choose a mode</button>
                                @foreach ($modeOptions as $mode)
                                    <button type="button" role="option" data-value="{{ $mode }}">{{ $mode }}</button>
                                @endforeach
                            </div>
                        </label>
                    </div>

                    <label class="contact-form-message">
                        <span>Your Message</span>
                        <textarea name="message" rows="5" placeholder="Share your requirements or questions" required>{{ old('message') }}</textarea>
                    </label>

                    <button type="submit" class="btn btn-primary">
                        Submit Enquiry <span aria-hidden="true">→</span>
                    </button>
                </form>
            </div>
        </section>

        <section class="contact-paths">
            <x-home.leaf class="contact-botanical-leaf contact-botanical-leaf--paths" />
            <x-home.leaf class="contact-botanical-leaf contact-botanical-leaf--paths-right" />
            <div class="section-container">
                <header class="section-heading contact-paths-heading reveal">
                    <p class="section-kicker">Connect With Dr. Anubha Patel</p>
                    <h2 class="text-theme-gradient">Your willingness to understand yourself can become the beginning of a meaningful change.</h2>
                </header>

                <div class="contact-path-grid">
                    <article class="contact-path-card reveal">
                        <span>01</span>
                        <h3>Personal guidance</h3>
                        <p>Explore consultations for life transformation, mindfulness, wellness and relationships.</p>
                        <a href="{{ route('contact') }}" class="text-link" data-open-session-modal>Book a Session <span aria-hidden="true">→</span></a>
                    </article>
                    <article class="contact-path-card reveal">
                        <span>02</span>
                        <h3>Programs &amp; workshops</h3>
                        <p>Ask about mindfulness programs, memory training, educational workshops and corporate sessions.</p>
                        <a href="{{ route('programs') }}" class="text-link">Explore Programs <span aria-hidden="true">→</span></a>
                    </article>
                    <article class="contact-path-card reveal">
                        <span>03</span>
                        <h3>Collaborations</h3>
                        <p>Connect for speaking engagements, book enquiries and professional collaborations.</p>
                        <a href="#contact-form" class="text-link">Send an enquiry <span aria-hidden="true">→</span></a>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <x-layout.mind-training-cta
        eyebrow="Begin with awareness"
        title="We look forward to connecting with you."
        description="Share your requirements and discover how consultations and training programs may support your journey."
        button-text="Explore programs"
        :button-url="route('programs')"
    />

    <x-layout.footer />
@endsection
