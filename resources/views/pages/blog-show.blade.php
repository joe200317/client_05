@extends('layouts.app')

@section('title', $post->title.' | The Conscious Living Journal')

@section('meta_description', $post->excerpt ?: 'Read practical wisdom from Dr. Anubha Patel on mindfulness, wellness and conscious living.')

@push('styles')
    @vite('resources/css/pages/blogs.css')
@endpush

@section('content')
    <x-layout.navbar />

    <main class="blogs-page blog-show-page">
        <section class="blog-show-hero">
            <div class="section-container blog-show-hero__inner">
                <a href="{{ route('blogs') }}" class="blog-show-back text-link">
                    <span aria-hidden="true">←</span> Back to journal
                </a>

                <p class="section-kicker">{{ $post->category ?: $theme['label'] }}</p>
                <h1>{{ $post->title }}</h1>

                <div class="blog-show-meta">
                    @if ($post->reading_time)
                        <span>{{ $post->reading_time }}</span>
                    @endif
                    @if ($post->published_at)
                        <span>{{ $post->published_at->format('d M Y') }}</span>
                    @endif
                </div>

                @if ($post->excerpt)
                    <p class="blog-show-excerpt">{{ $post->excerpt }}</p>
                @endif
            </div>
        </section>

        <section class="blog-show-body section-pad">
            <div class="section-container blog-show-layout">
                <article class="blog-show-article reveal">
                    <x-blog-cover
                        class="blog-show-cover"
                        :image-url="$post->cover_image_url ?: asset('images/home-blogs-reflection.webp')"
                        :title="$post->title"
                        :category="$post->category"
                        size="featured"
                    />

                    <div class="blog-show-content">
                        @foreach (preg_split('/\n\s*\n/', (string) $post->content) as $paragraph)
                            @if (filled(trim($paragraph)))
                                <p>{{ trim($paragraph) }}</p>
                            @endif
                        @endforeach
                    </div>

                    <div class="blog-show-actions">
                        <a href="{{ route('blogs') }}" class="btn btn-primary">
                            Explore more insights <span aria-hidden="true">→</span>
                        </a>
                        <a href="{{ route('contact') }}" class="text-link">
                            Stay connected <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </article>

                @if ($related->isNotEmpty())
                    <aside class="blog-show-related reveal" aria-label="Related insights">
                        <p class="section-kicker">Related insights</p>
                        <h2>Continue exploring</h2>

                        <div class="blog-show-related__list">
                            @foreach ($related as $relatedPost)
                                @php $relatedTheme = \App\Support\BlogCategoryTheme::resolve($relatedPost->category); @endphp
                                <a href="{{ route('blogs.show', $relatedPost) }}" class="blog-show-related__item">
                                    <span class="blog-card__theme blog-card__theme--{{ $relatedTheme['key'] }}">
                                        {{ $relatedPost->category ?: $relatedTheme['label'] }}
                                    </span>
                                    <strong>{{ $relatedPost->title }}</strong>
                                    <span class="blog-card__cue">Read insight <span aria-hidden="true">→</span></span>
                                </a>
                            @endforeach
                        </div>
                    </aside>
                @endif
            </div>
        </section>
    </main>

    <x-layout.mind-training-cta
        eyebrow="Keep Learning. Keep Growing."
        title="Stay connected with meaningful insights for your personal growth."
        description="Receive practical wellness tips, program updates and articles from The Conscious Living Journal."
        button-text="Subscribe Now"
        :button-url="route('contact')"
    />

    <x-layout.footer />
@endsection
