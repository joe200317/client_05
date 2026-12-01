@extends('layouts.app')

@section('title', $pageTitle . ' | Dr. Anubha Patel')

@section('content')
    <x-layout.navbar />

    <main class="coming-soon-page">
        <section class="section-container coming-soon-card">
            <p class="section-kicker">Coming soon</p>
            <h1>{{ $pageTitle }}</h1>
            <p class="placeholder-note">We’re preparing this section. In the meantime, explore the homepage and programs for mindfulness, wellness and life transformation guidance.</p>
            <a href="{{ route('home') }}" class="btn btn-primary">Back to home</a>
        </section>
    </main>

    <x-layout.footer />
@endsection
