<div {{ $attributes->class([
    'blog-cover',
    'blog-cover--'.$size,
    'blog-cover--'.$themeKey => blank($imageUrl),
    'blog-cover--photo' => filled($imageUrl),
]) }}>
    @if (filled($imageUrl))
        <img src="{{ $imageUrl }}" alt="{{ $title ?: 'Journal article cover' }}">
    @else
        <div class="blog-cover__art" aria-hidden="true">
            @switch($themeKey)
                @case('mind')
                    <svg viewBox="0 0 64 64" fill="none">
                        <circle cx="32" cy="32" r="21"/>
                        <circle cx="32" cy="32" r="11"/>
                        <circle cx="32" cy="32" r="3" fill="currentColor" stroke="none"/>
                        <path d="M32 4v7m0 42v7M4 32h7m42 0h7"/>
                    </svg>
                    @break
                @case('heart')
                    <svg viewBox="0 0 64 64" fill="none">
                        <path d="M32 10c-5-5-14-2-14 5-7 1-9 10-4 15-3 7 3 14 10 12 2 5 7 6 8 2V10Zm0 0c5-5 14-2 14 5 7 1 9 10 4 15 3 7-3 14-10 12-2 5-7 6-8 2V10Z"/>
                        <path d="M32 14v27"/>
                    </svg>
                    @break
                @case('vitality')
                    <svg viewBox="0 0 64 64" fill="none">
                        <path d="M32 52V22"/>
                        <path d="M32 34c-10 0-15-6-14-14 8 0 14 5 14 14Z"/>
                        <path d="M32 28c0-9 5-14 14-14 1 8-4 14-14 14Z"/>
                        <path d="M20 48h24"/>
                    </svg>
                    @break
                @case('abundance')
                    <svg viewBox="0 0 64 64" fill="none">
                        <circle cx="32" cy="28" r="14"/>
                        <path d="M22 50h20M26 42h12M32 14v28"/>
                    </svg>
                    @break
                @case('path')
                    <svg viewBox="0 0 64 64" fill="none">
                        <path d="M18 48c8-10 10-18 10-28 8 4 14 12 18 28"/>
                        <path d="M28 20l4-8 4 8"/>
                    </svg>
                    @break
                @case('connect')
                    <svg viewBox="0 0 64 64" fill="none">
                        <circle cx="22" cy="24" r="8"/>
                        <circle cx="42" cy="24" r="8"/>
                        <path d="M10 50c2-10 8-15 14-15s12 5 14 15M34 50c2-10 8-15 14-15s12 5 14 15"/>
                    </svg>
                    @break
                @case('spirit')
                    <svg viewBox="0 0 64 64" fill="none">
                        <path d="M32 10l4 12h12l-10 8 4 12-10-7-10 7 4-12-10-8h12z"/>
                    </svg>
                    @break
                @case('growth')
                    <svg viewBox="0 0 64 64" fill="none">
                        <path d="M10 15c9-3 16-1 22 4 6-5 13-7 22-4v34c-9-3-16-1-22 4-6-5-13-7-22-4V15Z"/>
                        <path d="M32 19v34"/>
                    </svg>
                    @break
                @default
                    <svg viewBox="0 0 64 64" fill="none">
                        <rect x="14" y="12" width="36" height="40" rx="4"/>
                        <path d="M22 24h20M22 34h16M22 44h12"/>
                    </svg>
            @endswitch
            <span>{{ strtoupper($themeLabel) }}</span>
        </div>
    @endif
</div>
