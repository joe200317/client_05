
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dr. Anubha Patel | Life Transformation Mentor')</title>

    <meta name="description" content="@yield('meta_description', 'Discover mindfulness, holistic wellness and life transformation guidance with Dr. Anubha Patel.')">
    <meta name="keywords" content="Dr. Anubha Patel, life transformation mentor, mindfulness trainer, holistic wellness, conscious living, personal development">

    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#244c20">

    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/mind-training-lotus-mark.png') }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'Dr. Anubha Patel | Life Transformation Mentor')">
    <meta property="og:description" content="@yield('meta_description', 'Transform your life through mindfulness, holistic wellness and conscious living.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/gallery-moment-meditation.png') }}">
    <meta name="twitter:card" content="summary_large_image">

    <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@type": "Person",
            "name": "Dr. Anubha Patel",
            "jobTitle": "Holistic Life Wellness Consultant & Life Transformation Mentor",
            "description": "Author, mindfulness trainer and life transformation mentor helping individuals discover inner potential through conscious living.",
            "url": "{{ url('/') }}",
            "knowsAbout": [
                "Mindfulness",
                "Holistic Wellness",
                "Life Transformation",
                "Emotional Wellness",
                "Conscious Living"
            ]
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/components/mind-training-cta.css', 'resources/css/components/mind-skill-callout.css', 'resources/css/components/theme-dropdown.css', 'resources/css/components/media-upload.css', 'resources/js/app.js'])
    

    @stack('styles')
</head>

<body>
    @yield('content')
    @stack('scripts')
    <x-modals.book-session />
</body>
</html>
