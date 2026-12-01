@extends('layouts.app')

@section('title', 'The Conscious Living Journal | Mindfulness & Self-Realisation')

@section('meta_description', 'Explore practical wisdom and insights from Dr. Anubha Patel on mindfulness, emotional wellness, personal growth and conscious living.')

@push('styles')
    @vite('resources/css/pages/blogs.css')
    <style>
        /* overflow-x:hidden on body breaks position:sticky for the themes rail */
        html, body {
            overflow-x: visible;
        }
    </style>
@endpush

@section('content')
    <x-layout.navbar />

    <main class="blogs-page">
        <section class="blogs-hero">
            <div class="blogs-hero-glow" aria-hidden="true"></div>
            <div class="blogs-hero-arc" aria-hidden="true"></div>
            <x-home.leaf class="blogs-botanical-leaf blogs-botanical-leaf--hero" />

            <div class="section-container blogs-hero-shell">
                <div class="blogs-hero-copy reveal">
                    <p class="section-kicker">The Conscious Living Journal</p>
                    <h1>Read slowly. Reflect deeply. <span>Live consciously.</span></h1>
                    <p>
                        Practical wisdom on mindfulness, emotional wellness, relationships and personal growth —
                        written to help you understand yourself and create meaningful change.
                    </p>
                    <div class="blogs-hero-actions">
                        <a href="#articles" class="btn btn-primary">
                            Explore articles <span aria-hidden="true">↓</span>
                        </a>
                        <a href="{{ route('contact') }}" class="text-link">
                            Stay connected <span aria-hidden="true">→</span>
                        </a>
                    </div>
                    <div class="blogs-hero-note">
                        <span aria-hidden="true">✳</span>
                        <p>Quiet insights for everyday living.</p>
                    </div>
                </div>

                <div class="blogs-hero-visual reveal" aria-label="Featured journal insight">
                    <div class="blogs-hero-visual__orbit" aria-hidden="true"></div>
                    <div class="blogs-hero-visual__orbit blogs-hero-visual__orbit--inner" aria-hidden="true"></div>

                    @if ($featuredPost)
                        @php
                            $featuredTheme = \App\Support\BlogCategoryTheme::resolve($featuredPost->category);
                            $featuredCoverUrl = $featuredPost->cover_image_url ?: asset('images/home-blogs-reflection.webp');
                        @endphp
                        <article class="blogs-hero-feature">
                            <div class="blogs-hero-feature__media">
                                <x-blog-cover
                                    class="blogs-hero-feature__cover"
                                    :image-url="$featuredCoverUrl"
                                    :title="$featuredPost->title"
                                    :category="$featuredPost->category"
                                    size="featured"
                                />
                                <div class="blogs-hero-chip blogs-hero-chip--top" aria-hidden="true">
                                    <span>01</span>
                                    <p>Mindfulness</p>
                                </div>
                                <div class="blogs-hero-chip blogs-hero-chip--bottom" aria-hidden="true">
                                    <span>02</span>
                                    <p>Growth</p>
                                </div>
                            </div>
                            <div class="blogs-hero-feature__body">
                                <p class="blogs-hero-feature__meta">
                                    Featured · {{ $featuredPost->category ?: $featuredTheme['label'] }}
                                    @if ($featuredPost->reading_time)
                                        · {{ $featuredPost->reading_time }}
                                    @endif
                                </p>
                                <h2>{{ $featuredPost->title }}</h2>
                                <p>{{ $featuredPost->excerpt }}</p>
                                <a href="{{ route('blogs.show', $featuredPost) }}" class="text-link">
                                    Read this insight <span aria-hidden="true">→</span>
                                </a>
                            </div>
                        </article>
                    @else
                        <div class="blogs-hero-feature blogs-hero-feature--empty">
                            <span aria-hidden="true">✦</span>
                            <strong>Journal opening soon</strong>
                            <p>New insights will appear here shortly.</p>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <section class="blogs-insights section-pad" id="articles">
            <x-home.leaf class="blogs-botanical-leaf blogs-botanical-leaf--insights" />

            <div class="section-container">
                <header class="blogs-insights-intro reveal">
                    <div class="blogs-insights-intro__mark" aria-hidden="true">
                        <span></span>
                        <span></span>
                    </div>
                    <p class="section-kicker">Latest insights</p>
                    <h2>All insights, organised by theme.</h2>
                    <p>
                        Browse the journal in a clean card grid — filter by theme and explore ideas
                        you can practise in everyday life.
                    </p>
                </header>

                <div class="blogs-insights-layout">
                    <aside class="blogs-themes-rail" aria-label="Filter by theme">
                        <div class="blogs-themes-rail__sticky">
                            <div class="blogs-themes-rail__head">
                                <p>Themes</p>
                                <span id="blogs-filter-status">All {{ $posts->count() }}</span>
                            </div>

                            <div class="blogs-themes-list" role="toolbar" aria-label="Article themes">
                                <button type="button" class="blogs-theme-item is-active" data-filter="all">
                                    <span class="blogs-theme-item__dot blogs-theme-item__dot--all" aria-hidden="true"></span>
                                    <span class="blogs-theme-item__label">All insights</span>
                                </button>

                                @foreach ($categories as $category)
                                    @php $theme = \App\Support\BlogCategoryTheme::resolve($category); @endphp
                                    <button
                                        type="button"
                                        class="blogs-theme-item"
                                        data-filter="{{ $category }}"
                                    >
                                        <span class="blogs-theme-item__dot blogs-theme-item__dot--{{ $theme['key'] }}" aria-hidden="true"></span>
                                        <span class="blogs-theme-item__label">{{ $category }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </aside>

                    <div class="blogs-insights-main">
                        <div class="blogs-card-grid" id="blogs-grid">
                            @foreach ($posts as $post)
                                @php $theme = \App\Support\BlogCategoryTheme::resolve($post->category); @endphp
                                <a
                                    href="{{ route('blogs.show', $post) }}"
                                    class="blog-card blog-card--compact reveal"
                                    id="article-{{ $post->id }}"
                                    data-category="{{ $post->category }}"
                                >
                                    <x-blog-cover
                                        class="blog-card__cover"
                                        :image-url="$post->cover_image_url"
                                        :title="$post->title"
                                        :category="$post->category"
                                        size="card"
                                    />

                                    <div class="blog-card__body">
                                        <div class="blog-card__meta">
                                            <span class="blog-card__theme blog-card__theme--{{ $theme['key'] }}">
                                                {{ $post->category ?: $theme['label'] }}
                                            </span>
                                            @if ($post->reading_time)
                                                <span class="blog-card__time">{{ $post->reading_time }}</span>
                                            @endif
                                        </div>
                                        <h3>{{ $post->title }}</h3>
                                        <p>{{ $post->excerpt }}</p>
                                        <span class="blog-card__cue">Continue reading <span aria-hidden="true">→</span></span>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        @if ($posts->isEmpty())
                            <div class="blogs-empty reveal">
                                <span aria-hidden="true">✦</span>
                                <p class="section-kicker">Coming soon</p>
                                <h3>Journal articles are on the way</h3>
                                <p>Meaningful articles on mindfulness, conscious living and life transformation will appear here soon.</p>
                            </div>
                        @else
                            <div class="blogs-empty blogs-empty--filter" id="blogs-empty-filter" hidden>
                                <span aria-hidden="true">✦</span>
                                <h3>No articles in this theme yet</h3>
                                <p>Try another category or return to all insights to keep exploring.</p>
                            </div>
                        @endif
                    </div>
                </div>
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

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const filters = Array.from(document.querySelectorAll('.blogs-theme-item'));
            const cards = Array.from(document.querySelectorAll('#blogs-grid .blog-card'));
            const status = document.getElementById('blogs-filter-status');
            const emptyFilter = document.getElementById('blogs-empty-filter');
            const rail = document.querySelector('.blogs-themes-rail');
            const stickyPanel = document.querySelector('.blogs-themes-rail__sticky');

            if (filters.length && cards.length) {
                const applyFilter = (filter) => {
                    let visibleCount = 0;

                    cards.forEach((card) => {
                        const matches = filter === 'all' || card.dataset.category === filter;
                        card.hidden = ! matches;
                        if (matches) {
                            visibleCount += 1;
                        }
                    });

                    filters.forEach((item) => {
                        item.classList.toggle('is-active', item.dataset.filter === filter);
                    });

                    if (status) {
                        status.textContent = filter === 'all'
                            ? `All ${cards.length}`
                            : `${visibleCount} shown`;
                    }

                    if (emptyFilter) {
                        emptyFilter.hidden = visibleCount > 0;
                    }
                };

                filters.forEach((item) => {
                    item.addEventListener('click', () => applyFilter(item.dataset.filter || 'all'));
                });
            }

            // Reliable sticky for themes rail on desktop only
            if (rail && stickyPanel) {
                const desktopQuery = window.matchMedia('(min-width: 981px)');

                const clearThemesRail = () => {
                    stickyPanel.classList.remove('is-fixed', 'is-pinned-bottom');
                    stickyPanel.style.width = '';
                    stickyPanel.style.left = '';
                    stickyPanel.style.top = '';
                };

                const syncThemesRail = () => {
                    if (! desktopQuery.matches) {
                        clearThemesRail();
                        return;
                    }

                    const railRect = rail.getBoundingClientRect();
                    const panelHeight = stickyPanel.offsetHeight;
                    const offset = 20;

                    clearThemesRail();

                    if (railRect.top <= offset && railRect.bottom > panelHeight + offset) {
                        stickyPanel.classList.add('is-fixed');
                        stickyPanel.style.width = `${rail.offsetWidth}px`;
                        stickyPanel.style.left = `${railRect.left}px`;
                    } else if (railRect.bottom <= panelHeight + offset && railRect.bottom > 0) {
                        stickyPanel.classList.add('is-pinned-bottom');
                    }
                };

                syncThemesRail();
                window.addEventListener('scroll', syncThemesRail, { passive: true });
                window.addEventListener('resize', syncThemesRail);
                desktopQuery.addEventListener('change', syncThemesRail);
            }
        });
    </script>
@endpush
